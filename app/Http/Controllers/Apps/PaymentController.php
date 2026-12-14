<?php

namespace App\Http\Controllers\Apps;

use App\Http\Controllers\Controller;
use App\Models\CashTransaction;
use App\Models\Invoice;
use App\Models\Payment;
use App\Models\PaymentItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Inertia\Inertia;

class PaymentController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $user = $request->user();
        $isWarga = $user->hasRole('warga');

        $payments = Payment::query()
            ->with(['unit', 'fund'])
            ->when($isWarga, fn ($query) => $query->where('unit_id', $user->unit_id))
            ->when($request->status, fn ($query, $status) => $query->where('status', $status))
            ->when($request->q, function ($query, $value) {
                $query->whereHas('unit', function ($sub) use ($value) {
                    $sub->where('blok', 'like', "%{$value}%")->orWhere('nomor', 'like', "%{$value}%");
                });
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return Inertia::render('Apps/Payments/Index', [
            'payments' => $payments,
            'statuses' => config('perumahan.payment_status'),
            'filters' => [
                'q' => $request->q,
                'status' => $request->status,
            ],
            'isWarga' => $isWarga,
        ]);
    }

    /**
     * Show the form for creating a new resource (khusus warga).
     *
     * @return \Illuminate\Http\Response
     */
    public function create(Request $request)
    {
        $user = $request->user();

        if (! $user->unit_id) {
            return redirect()->route('apps.payments.index')
                ->with('error', 'Akun Anda belum terhubung dengan unit mana pun.');
        }

        $invoices = Invoice::with('duesType.fund:id,name,code')
            ->where('unit_id', $user->unit_id)
            ->where('status', '!=', 'paid')
            ->orderBy('period')
            ->get()
            ->map(function (Invoice $invoice) {
                return [
                    'id' => $invoice->id,
                    'label' => $invoice->duesType->name,
                    'fund_id' => $invoice->duesType->fund_id,
                    'fund_name' => $invoice->duesType->fund ? $invoice->duesType->fund->name : '-',
                    'period' => $invoice->period ? $invoice->period->toDateString() : null,
                    'amount' => (int) $invoice->amount,
                    'remaining' => $invoice->remaining_amount,
                ];
            })
            ->filter(fn ($invoice) => $invoice['remaining'] > 0)
            ->values();

        $funds = $invoices->unique('fund_id')
            ->map(fn ($invoice) => [
                'id' => $invoice['fund_id'],
                'name' => $invoice['fund_name'],
            ])
            ->values();

        return Inertia::render('Apps/Payments/Create', [
            'invoices' => $invoices,
            'funds' => $funds,
            'methods' => config('perumahan.payment_methods'),
        ]);
    }

    /**
     * Store a newly created resource in storage (khusus warga).
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $user = $request->user();

        $this->validate($request, [
            'fund_id' => 'required|exists:funds,id',
            'method' => ['required', Rule::in(array_keys(config('perumahan.payment_methods')))],
            'proof' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:2048',
            'items' => 'required|array|min:1',
            'items.*.invoice_id' => 'required|exists:invoices,id',
            'items.*.amount' => 'required|numeric|min:1',
        ]);

        $proofPath = $request->file('proof') ? $request->file('proof')->store('payments', 'public') : null;

        DB::transaction(function () use ($request, $user, $proofPath) {
            $payment = Payment::create([
                'unit_id' => $user->unit_id,
                'fund_id' => $request->fund_id,
                'total' => 0,
                'method' => $request->method,
                'proof_path' => $proofPath,
                'status' => 'pending',
                'paid_at' => now(),
            ]);

            $total = 0;

            foreach ($request->items as $item) {
                $invoice = Invoice::with('duesType')
                    ->where('id', $item['invoice_id'])
                    ->where('unit_id', $user->unit_id)
                    ->first();

                if (! $invoice) {
                    throw ValidationException::withMessages(['items' => 'Terdapat tagihan yang bukan milik unit Anda.']);
                }

                if ((int) $invoice->duesType->fund_id !== (int) $request->fund_id) {
                    throw ValidationException::withMessages(['items' => 'Terdapat tagihan yang berasal dari dana berbeda.']);
                }

                $remaining = $invoice->remaining_amount;

                if ($remaining <= 0) {
                    continue;
                }

                $amount = min((int) $item['amount'], $remaining);

                PaymentItem::create([
                    'payment_id' => $payment->id,
                    'invoice_id' => $invoice->id,
                    'amount' => $amount,
                ]);

                $total += $amount;
            }

            if ($total <= 0) {
                throw ValidationException::withMessages(['items' => 'Tidak ada nominal pembayaran yang valid.']);
            }

            $payment->update(['total' => $total]);
        });

        return redirect()->route('apps.payments.index')->with('success', 'Pembayaran berhasil dikirim dan menunggu verifikasi.');
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Payment  $payment
     * @return \Illuminate\Http\Response
     */
    public function show(Request $request, Payment $payment)
    {
        $user = $request->user();

        if ($user->hasRole('warga') && $payment->unit_id !== $user->unit_id) {
            abort(403);
        }

        $payment->load(['unit', 'fund', 'verifier:id,name', 'items.invoice.duesType']);

        return Inertia::render('Apps/Payments/Show', [
            'payment' => $payment,
            'statuses' => config('perumahan.payment_status'),
        ]);
    }

    /**
     * Verifikasi pembayaran (bendahara).
     *
     * @param  \App\Models\Payment  $payment
     * @return \Illuminate\Http\Response
     */
    public function verify(Request $request, Payment $payment)
    {
        if ($payment->status !== 'pending') {
            return back()->with('error', 'Pembayaran ini tidak dalam status menunggu verifikasi.');
        }

        $user = $request->user();

        DB::transaction(function () use ($payment, $user) {
            $payment->load('items', 'unit');

            $payment->update([
                'status' => 'verified',
                'verified_by' => $user->id,
                'verified_at' => now(),
            ]);

            foreach ($payment->items as $item) {
                $invoice = $item->invoice;

                $paid = $invoice->paymentItems()
                    ->whereHas('payment', fn ($query) => $query->where('status', 'verified'))
                    ->sum('amount');

                $status = $paid >= $invoice->amount ? 'paid' : ($paid > 0 ? 'partial' : 'unpaid');

                $invoice->update(['status' => $status]);
            }

            CashTransaction::create([
                'fund_id' => $payment->fund_id,
                'category_id' => null,
                'payment_id' => $payment->id,
                'reversal_of_id' => null,
                'type' => 'in',
                'amount' => (int) $payment->total,
                'transaction_date' => now()->toDateString(),
                'description' => 'Pembayaran iuran unit ' . ($payment->unit ? $payment->unit->label : '-'),
                'proof_path' => $payment->proof_path,
                'created_by' => $user->id,
            ]);
        });

        return back()->with('success', 'Pembayaran berhasil diverifikasi.');
    }

    /**
     * Tolak pembayaran (bendahara).
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Payment  $payment
     * @return \Illuminate\Http\Response
     */
    public function reject(Request $request, Payment $payment)
    {
        $this->validate($request, [
            'rejection_note' => 'required|string|max:255',
        ]);

        if ($payment->status !== 'pending') {
            return back()->with('error', 'Pembayaran ini tidak dalam status menunggu verifikasi.');
        }

        $payment->update([
            'status' => 'rejected',
            'rejection_note' => $request->rejection_note,
            'verified_by' => $request->user()->id,
            'verified_at' => now(),
        ]);

        return back()->with('success', 'Pembayaran ditolak.');
    }
}
