<?php

namespace App\Http\Controllers\Apps;

use App\Http\Controllers\Controller;
use App\Models\Fund;
use Illuminate\Http\Request;
use Inertia\Inertia;

class FundController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $funds = Fund::query()
            ->withCount(['duesTypes', 'cashCategories', 'cashTransactions'])
            ->orderBy('name')
            ->get()
            ->map(fn (Fund $fund) => [
                'id' => $fund->id,
                'code' => $fund->code,
                'name' => $fund->name,
                'opening_balance' => (int) $fund->opening_balance,
                'balance' => $fund->balance,
                'dues_types_count' => $fund->dues_types_count,
                'cash_categories_count' => $fund->cash_categories_count,
                'cash_transactions_count' => $fund->cash_transactions_count,
            ]);

        return Inertia::render('Apps/Funds/Index', [
            'funds' => $funds,
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Fund  $fund
     * @return \Illuminate\Http\Response
     */
    public function edit(Fund $fund)
    {
        return Inertia::render('Apps/Funds/Edit', [
            'fund' => $fund,
        ]);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Fund  $fund
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Fund $fund)
    {
        $this->validate($request, [
            'name' => 'required|string|max:255',
            'opening_balance' => 'required|numeric|min:0',
        ]);

        $fund->update([
            'name' => $request->name,
            'opening_balance' => (int) $request->opening_balance,
        ]);

        return redirect()->route('apps.funds.index')->with('success', 'Data kas berhasil diperbarui.');
    }
}
