<?php

namespace App\Http\Controllers\Apps;

use App\Http\Controllers\Controller;
use App\Models\DuesType;
use App\Models\Fund;
use App\Models\Invoice;
use App\Models\Unit;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Inertia\Inertia;

class InvoiceController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $invoices = Invoice::query()
            ->with(['unit', 'duesType'])
            ->when(request()->q, function ($query, $q) {
                $query->whereHas('unit', function ($sub) use ($q) {
                    $sub->where('blok', 'like', "%{$q}%")->orWhere('nomor', 'like', "%{$q}%");
                });
            })
            ->when(request()->unit_id, fn ($query, $unitId) => $query->where('unit_id', $unitId))
            ->when(request()->dues_type_id, fn ($query, $duesTypeId) => $query->where('dues_type_id', $duesTypeId))
            ->when(request()->status, fn ($query, $status) => $query->where('status', $status))
            ->when(request()->period, function ($query, $period) {
                $date = Carbon::createFromFormat('Y-m', $period);
                $query->whereYear('period', $date->year)->whereMonth('period', $date->month);
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return Inertia::render('Apps/Invoices/Index', [
            'invoices' => $invoices,
            'units' => $this->units(),
            'duesTypes' => $this->duesTypes(),
            'statuses' => config('perumahan.invoice_status'),
            'filters' => [
                'q' => request()->q,
                'unit_id' => request()->unit_id,
                'dues_type_id' => request()->dues_type_id,
                'status' => request()->status,
                'period' => request()->period,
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
        return Inertia::render('Apps/Invoices/Create', [
            'units' => $this->units(),
            'duesTypes' => $this->duesTypes(),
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
            'dues_type_id' => 'required|exists:dues_types,id',
            'unit_id' => 'nullable|exists:units,id',
            'period' => 'nullable|date_format:Y-m',
            'amount' => 'nullable|numeric|min:0',
            'note' => 'nullable|string|max:255',
        ]);

        $duesType = DuesType::findOrFail($request->dues_type_id);
        $periodDate = $request->period
            ? Carbon::createFromFormat('Y-m', $request->period)->startOfMonth()->toDateString()
            : null;

        if ($periodDate === null && ! $request->unit_id) {
            return back()->with('error', 'Tagihan insidental wajib memilih unit.');
        }

        $amount = $request->filled('amount') ? (int) $request->amount : (int) $duesType->default_amount;

        // Tagihan untuk satu unit saja
        if ($request->unit_id) {
            $exists = Invoice::where('unit_id', $request->unit_id)
                ->where('dues_type_id', $duesType->id)
                ->where('period', $periodDate)
                ->exists();

            if ($exists) {
                return back()->with('error', 'Tagihan untuk unit dan periode tersebut sudah ada.');
            }

            Invoice::create([
                'unit_id' => $request->unit_id,
                'dues_type_id' => $duesType->id,
                'period' => $periodDate,
                'amount' => $amount,
                'status' => 'unpaid',
                'note' => $request->note,
                'created_by' => auth()->id(),
            ]);

            return redirect()->route('apps.invoices.index')->with('success', 'Tagihan berhasil dibuat.');
        }

        // Generate untuk semua unit yang dihuni / disewa
        $created = 0;
        $skipped = 0;

        Unit::whereIn('status_huni', ['dihuni', 'sewa'])->get()->each(function (Unit $unit) use ($duesType, $periodDate, $amount, $request, &$created, &$skipped) {
            $exists = Invoice::where('unit_id', $unit->id)
                ->where('dues_type_id', $duesType->id)
                ->where('period', $periodDate)
                ->exists();

            if ($exists) {
                $skipped++;

                return;
            }

            Invoice::create([
                'unit_id' => $unit->id,
                'dues_type_id' => $duesType->id,
                'period' => $periodDate,
                'amount' => $amount,
                'status' => 'unpaid',
                'note' => $request->note,
                'created_by' => auth()->id(),
            ]);

            $created++;
        });

        return redirect()->route('apps.invoices.index')
            ->with('success', "{$created} tagihan dibuat, {$skipped} dilewati (sudah ada).");
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Invoice  $invoice
     * @return \Illuminate\Http\Response
     */
    public function edit(Invoice $invoice)
    {
        $invoice->load(['unit', 'duesType']);

        return Inertia::render('Apps/Invoices/Edit', [
            'invoice' => $invoice,
            'units' => $this->units(),
            'duesTypes' => $this->duesTypes(),
            'statuses' => config('perumahan.invoice_status'),
        ]);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Invoice  $invoice
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Invoice $invoice)
    {
        $this->validate($request, [
            'amount' => 'required|numeric|min:0',
            'status' => ['required', Rule::in(array_keys(config('perumahan.invoice_status')))],
            'note' => 'nullable|string|max:255',
        ]);

        $invoice->update([
            'amount' => (int) $request->amount,
            'status' => $request->status,
            'note' => $request->note,
        ]);

        return redirect()->route('apps.invoices.index')->with('success', 'Tagihan berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Invoice  $invoice
     * @return \Illuminate\Http\Response
     */
    public function destroy(Invoice $invoice)
    {
        $invoice->delete();

        return redirect()->route('apps.invoices.index')->with('success', 'Tagihan berhasil dihapus.');
    }

    /**
     * Daftar unit untuk pilihan form.
     */
    private function units()
    {
        return Unit::orderBy('blok')->orderBy('nomor')->get(['id', 'blok', 'nomor'])
            ->map(fn (Unit $unit) => [
                'id' => $unit->id,
                'label' => $unit->label,
            ]);
    }

    /**
     * Daftar jenis iuran untuk pilihan form.
     */
    private function duesTypes()
    {
        return DuesType::with('fund:id,name,code')
            ->orderBy('name')
            ->get(['id', 'fund_id', 'name', 'default_amount', 'is_active']);
    }
}
