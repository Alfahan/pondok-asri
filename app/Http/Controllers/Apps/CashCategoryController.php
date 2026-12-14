<?php

namespace App\Http\Controllers\Apps;

use App\Http\Controllers\Controller;
use App\Models\CashCategory;
use App\Models\Fund;
use Illuminate\Http\Request;
use Inertia\Inertia;

class CashCategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $categories = CashCategory::query()
            ->with('fund')
            ->when(request()->q, fn ($query, $q) => $query->where('name', 'like', "%{$q}%"))
            ->orderBy('name')
            ->paginate(10)
            ->withQueryString();

        return Inertia::render('Apps/CashCategories/Index', [
            'categories' => $categories,
            'filters' => [
                'q' => request()->q,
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
        return Inertia::render('Apps/CashCategories/Create', [
            'funds' => $this->funds(),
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
            'name' => 'required|string|max:255',
        ]);

        CashCategory::create([
            'fund_id' => $request->fund_id,
            'name' => $request->name,
        ]);

        return redirect()->route('apps.cash_categories.index')->with('success', 'Kategori kas berhasil ditambahkan.');
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\CashCategory  $cashCategory
     * @return \Illuminate\Http\Response
     */
    public function edit(CashCategory $cashCategory)
    {
        return Inertia::render('Apps/CashCategories/Edit', [
            'category' => $cashCategory,
            'funds' => $this->funds(),
        ]);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\CashCategory  $cashCategory
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, CashCategory $cashCategory)
    {
        $this->validate($request, [
            'fund_id' => 'required|exists:funds,id',
            'name' => 'required|string|max:255',
        ]);

        $cashCategory->update([
            'fund_id' => $request->fund_id,
            'name' => $request->name,
        ]);

        return redirect()->route('apps.cash_categories.index')->with('success', 'Kategori kas berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\CashCategory  $cashCategory
     * @return \Illuminate\Http\Response
     */
    public function destroy(CashCategory $cashCategory)
    {
        $cashCategory->delete();

        return redirect()->route('apps.cash_categories.index')->with('success', 'Kategori kas berhasil dihapus.');
    }

    /**
     * Daftar dana untuk pilihan form.
     */
    private function funds()
    {
        return Fund::orderBy('name')->get(['id', 'code', 'name']);
    }
}
