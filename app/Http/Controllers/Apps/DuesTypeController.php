<?php

namespace App\Http\Controllers\Apps;

use App\Http\Controllers\Controller;
use App\Models\DuesType;
use App\Models\Fund;
use Illuminate\Http\Request;
use Inertia\Inertia;

class DuesTypeController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $duesTypes = DuesType::query()
            ->with('fund')
            ->when(request()->q, fn ($query, $q) => $query->where('name', 'like', "%{$q}%"))
            ->orderBy('name')
            ->paginate(10)
            ->withQueryString();

        return Inertia::render('Apps/DuesTypes/Index', [
            'duesTypes' => $duesTypes,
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
        return Inertia::render('Apps/DuesTypes/Create', [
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
            'default_amount' => 'required|numeric|min:0',
            'is_active' => 'boolean',
        ]);

        DuesType::create([
            'fund_id' => $request->fund_id,
            'name' => $request->name,
            'default_amount' => (int) $request->default_amount,
            'is_active' => $request->boolean('is_active', true),
        ]);

        return redirect()->route('apps.dues_types.index')->with('success', 'Jenis iuran berhasil ditambahkan.');
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\DuesType  $duesType
     * @return \Illuminate\Http\Response
     */
    public function edit(DuesType $duesType)
    {
        return Inertia::render('Apps/DuesTypes/Edit', [
            'duesType' => $duesType,
            'funds' => $this->funds(),
        ]);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\DuesType  $duesType
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, DuesType $duesType)
    {
        $this->validate($request, [
            'fund_id' => 'required|exists:funds,id',
            'name' => 'required|string|max:255',
            'default_amount' => 'required|numeric|min:0',
            'is_active' => 'boolean',
        ]);

        $duesType->update([
            'fund_id' => $request->fund_id,
            'name' => $request->name,
            'default_amount' => (int) $request->default_amount,
            'is_active' => $request->boolean('is_active'),
        ]);

        return redirect()->route('apps.dues_types.index')->with('success', 'Jenis iuran berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\DuesType  $duesType
     * @return \Illuminate\Http\Response
     */
    public function destroy(DuesType $duesType)
    {
        $duesType->delete();

        return redirect()->route('apps.dues_types.index')->with('success', 'Jenis iuran berhasil dihapus.');
    }

    /**
     * Daftar dana untuk pilihan form.
     */
    private function funds()
    {
        return Fund::orderBy('name')->get(['id', 'code', 'name']);
    }
}
