<?php

namespace App\Http\Controllers\Apps;

use App\Http\Controllers\Controller;
use App\Models\Unit;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Inertia\Inertia;

class UnitController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $units = Unit::query()
            ->with(['users:id,unit_id,name,username,no_hp'])
            ->when(request()->q, function ($query, $q) {
                $query->where(function ($sub) use ($q) {
                    $sub->where('blok', 'like', "%{$q}%")
                        ->orWhere('nomor', 'like', "%{$q}%")
                        ->orWhereHas('users', function ($userQuery) use ($q) {
                            $userQuery->where('name', 'like', "%{$q}%")
                                ->orWhere('username', 'like', "%{$q}%")
                                ->orWhere('no_hp', 'like', "%{$q}%");
                        });
                });
            })
            ->orderBy('blok')
            ->orderBy('nomor')
            ->paginate(10)
            ->withQueryString();

        return Inertia::render('Apps/Units/Index', [
            'units' => $units,
            'statuses' => config('perumahan.unit_status'),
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
        return Inertia::render('Apps/Units/Create', [
            'statuses' => config('perumahan.unit_status'),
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
            'blok' => 'required|string|max:10',
            'nomor' => [
                'required',
                'string',
                'max:10',
                Rule::unique('units')->where(fn ($query) => $query->where('blok', $request->blok)),
            ],
            'status_huni' => ['required', Rule::in(array_keys(config('perumahan.unit_status')))],
        ]);

        Unit::create([
            'blok' => $request->blok,
            'nomor' => $request->nomor,
            'status_huni' => $request->status_huni,
        ]);

        return redirect()->route('apps.units.index')->with('success', 'Unit berhasil ditambahkan.');
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Unit  $unit
     * @return \Illuminate\Http\Response
     */
    public function edit(Unit $unit)
    {
        return Inertia::render('Apps/Units/Edit', [
            'unit' => $unit,
            'statuses' => config('perumahan.unit_status'),
        ]);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Unit  $unit
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Unit $unit)
    {
        $this->validate($request, [
            'blok' => 'required|string|max:10',
            'nomor' => [
                'required',
                'string',
                'max:10',
                Rule::unique('units')
                    ->where(fn ($query) => $query->where('blok', $request->blok))
                    ->ignore($unit->id),
            ],
            'status_huni' => ['required', Rule::in(array_keys(config('perumahan.unit_status')))],
        ]);

        $unit->update([
            'blok' => $request->blok,
            'nomor' => $request->nomor,
            'status_huni' => $request->status_huni,
        ]);

        return redirect()->route('apps.units.index')->with('success', 'Unit berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Unit  $unit
     * @return \Illuminate\Http\Response
     */
    public function destroy(Unit $unit)
    {
        $unit->delete();

        return redirect()->route('apps.units.index')->with('success', 'Unit berhasil dihapus.');
    }
}
