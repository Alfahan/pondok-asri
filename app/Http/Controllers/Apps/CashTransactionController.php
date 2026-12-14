<?php

namespace App\Http\Controllers\Apps;

use App\Http\Controllers\Controller;
use App\Models\CashCategory;
use App\Models\CashTransaction;
use App\Models\Fund;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Inertia\Inertia;

class CashTransactionController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $transactions = CashTransaction::query()
            ->with(['fund', 'category', 'creator:id,name'])
            ->when(request()->fund_id, fn ($query, $fundId) => $query->where('fund_id', $fundId))
            ->when(request()->type, fn ($query, $type) => $query->where('type', $type))
            ->when(request()->month, function ($query, $month) {
                $date = Carbon::createFromFormat('Y-m', $month);
                $query->whereYear('transaction_date', $date->year)
                    ->whereMonth('transaction_date', $date->month);
            })
            ->orderByDesc('transaction_date')
            ->orderByDesc('id')
            ->paginate(10)
            ->withQueryString();

        return Inertia::render('Apps/CashTransactions/Index', [
            'transactions' => $transactions,
            'funds' => Fund::orderBy('name')->get(['id', 'code', 'name']),
            'filters' => [
                'fund_id' => request()->fund_id,
                'type' => request()->type,
                'month' => request()->month,
            ],
        ]);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return Inertia::render('Apps/CashTransactions/Create', [
            'funds' => Fund::orderBy('name')->get(['id', 'code', 'name']),
            'categories' => CashCategory::orderBy('name')->get(['id', 'fund_id', 'name']),
        ]);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $this->validate($request, [
            'fund_id' => 'required|exists:funds,id',
            'category_id' => 'nullable|exists:cash_categories,id',
            'type' => ['required', Rule::in(['in', 'out'])],
            'amount' => 'required|numeric|min:1',
            'transaction_date' => 'required|date',
            'description' => 'nullable|string|max:255',
            'proof' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:2048',
        ]);

        $proofPath = $request->file('proof') ? $request->file('proof')->store('cash', 'public') : null;

        CashTransaction::create([
            'fund_id' => $request->fund_id,
            'category_id' => $request->category_id,
            'payment_id' => null,
            'reversal_of_id' => null,
            'type' => $request->type,
            'amount' => (int) $request->amount,
            'transaction_date' => $request->transaction_date,
            'description' => $request->description,
            'proof_path' => $proofPath,
            'created_by' => $request->user()->id,
        ]);

        return redirect()->route('apps.cash_transactions.index')->with('success', 'Transaksi kas berhasil dicatat.');
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\CashTransaction  $cashTransaction
     * @return \Illuminate\Http\Response
     */
    public function edit(CashTransaction $cashTransaction)
    {
        if ($cashTransaction->payment_id || $cashTransaction->reversal_of_id) {
            return redirect()->route('apps.cash_transactions.index')
                ->with('error', 'Transaksi dari pembayaran atau pembalik tidak dapat diedit.');
        }

        return Inertia::render('Apps/CashTransactions/Edit', [
            'transaction' => $cashTransaction,
            'funds' => Fund::orderBy('name')->get(['id', 'code', 'name']),
            'categories' => CashCategory::orderBy('name')->get(['id', 'fund_id', 'name']),
        ]);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\CashTransaction  $cashTransaction
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, CashTransaction $cashTransaction)
    {
        if ($cashTransaction->payment_id || $cashTransaction->reversal_of_id) {
            return redirect()->route('apps.cash_transactions.index')
                ->with('error', 'Transaksi dari pembayaran atau pembalik tidak dapat diedit.');
        }

        $this->validate($request, [
            'fund_id' => 'required|exists:funds,id',
            'category_id' => 'nullable|exists:cash_categories,id',
            'type' => ['required', Rule::in(['in', 'out'])],
            'amount' => 'required|numeric|min:1',
            'transaction_date' => 'required|date',
            'description' => 'nullable|string|max:255',
        ]);

        $cashTransaction->update([
            'fund_id' => $request->fund_id,
            'category_id' => $request->category_id,
            'type' => $request->type,
            'amount' => (int) $request->amount,
            'transaction_date' => $request->transaction_date,
            'description' => $request->description,
        ]);

        return redirect()->route('apps.cash_transactions.index')->with('success', 'Transaksi kas berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\CashTransaction  $cashTransaction
     * @return \Illuminate\Http\Response
     */
    public function destroy(CashTransaction $cashTransaction)
    {
        if ($cashTransaction->payment_id) {
            return back()->with('error', 'Transaksi dari pembayaran tidak dapat dihapus. Gunakan pembalik.');
        }

        $cashTransaction->delete();

        return redirect()->route('apps.cash_transactions.index')->with('success', 'Transaksi kas berhasil dihapus.');
    }

    /**
     * Buat transaksi pembalik.
     *
     * @param  \App\Models\CashTransaction  $cashTransaction
     * @return \Illuminate\Http\Response
     */
    public function reverse(CashTransaction $cashTransaction)
    {
        if ($cashTransaction->reversal_of_id) {
            return back()->with('error', 'Transaksi ini adalah transaksi pembalik dan tidak dapat dibalik lagi.');
        }

        if ($cashTransaction->reversedBy) {
            return back()->with('error', 'Transaksi ini sudah memiliki transaksi pembalik.');
        }

        CashTransaction::create([
            'fund_id' => $cashTransaction->fund_id,
            'category_id' => $cashTransaction->category_id,
            'payment_id' => null,
            'reversal_of_id' => $cashTransaction->id,
            'type' => $cashTransaction->type === 'in' ? 'out' : 'in',
            'amount' => (int) $cashTransaction->amount,
            'transaction_date' => now()->toDateString(),
            'description' => 'Pembatalan: ' . ($cashTransaction->description ?: 'transaksi #' . $cashTransaction->id),
            'created_by' => auth()->id(),
        ]);

        return redirect()->route('apps.cash_transactions.index')->with('success', 'Transaksi pembalik berhasil dibuat.');
    }
}
