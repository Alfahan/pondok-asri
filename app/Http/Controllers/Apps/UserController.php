<?php

namespace App\Http\Controllers\Apps;

use App\Http\Controllers\Controller;
use App\Models\Unit;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Inertia\Inertia;

class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $users = User::query()
            ->with(['unit', 'roles'])
            ->when(request()->q, function ($query, $q) {
                $query->where(function ($sub) use ($q) {
                    $sub->where('name', 'like', "%{$q}%")
                        ->orWhere('username', 'like', "%{$q}%");
                });
            })
            ->when(request()->role, function ($query, $role) {
                $query->whereHas('roles', fn ($sub) => $sub->where('name', $role));
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return Inertia::render('Apps/Users/Index', [
            'users' => $users,
            'roles' => config('perumahan.roles'),
            'filters' => [
                'q' => request()->q,
                'role' => request()->role,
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
        return Inertia::render('Apps/Users/Create', [
            'roles' => config('perumahan.roles'),
            'units' => $this->units(),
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
            'name' => 'required|string|max:255',
            'username' => 'required|string|max:50|unique:users,username',
            'password' => 'required|confirmed|min:6',
            'no_hp' => 'nullable|string|max:20',
            'roles' => 'required|array|min:1',
            'roles.*' => ['string', Rule::in(array_keys(config('perumahan.roles')))],
            'is_active' => 'boolean',
            'unit_id' => [
                'nullable',
                'exists:units,id',
            ],
        ]);

        $user = User::create([
            'unit_id' => $request->unit_id,
            'name' => $request->name,
            'no_hp' => $request->no_hp,
            'username' => $request->username,
            'password' => Hash::make($request->password),
            'is_active' => $request->boolean('is_active', true),
        ]);

        $user->assignRole($request->roles);

        return redirect()->route('apps.users.index')->with('success', 'Akun berhasil ditambahkan.');
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\User  $user
     * @return \Illuminate\Http\Response
     */
    public function edit(User $user)
    {
        $user->load(['unit', 'roles']);

        return Inertia::render('Apps/Users/Edit', [
            'user' => $user,
            'roles' => config('perumahan.roles'),
            'units' => $this->units(),
        ]);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\User  $user
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, User $user)
    {
        $this->validate($request, [
            'name' => 'required|string|max:255',
            'username' => ['required', 'string', 'max:50', Rule::unique('users', 'username')->ignore($user->id)],
            'password' => 'nullable|confirmed|min:6',
            'no_hp' => 'nullable|string|max:20',
            'roles' => 'required|array|min:1',
            'roles.*' => ['string', Rule::in(array_keys(config('perumahan.roles')))],
            'is_active' => 'boolean',
            'unit_id' => [
                'nullable',
                'exists:units,id',
            ],
        ]);

        $data = [
            'unit_id' => $request->unit_id,
            'name' => $request->name,
            'no_hp' => $request->no_hp,
            'username' => $request->username,
            'is_active' => $request->boolean('is_active'),
        ];

        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }

        $user->update($data);
        $user->syncRoles($request->roles);

        return redirect()->route('apps.users.index')->with('success', 'Akun berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\User  $user
     * @return \Illuminate\Http\Response
     */
    public function destroy(User $user)
    {
        if ($user->id === auth()->id()) {
            return back()->with('error', 'Anda tidak dapat menghapus akun sendiri.');
        }

        $user->delete();

        return redirect()->route('apps.users.index')->with('success', 'Akun berhasil dihapus.');
    }

    /**
     * Daftar unit untuk pilihan form.
     */
    private function units()
    {
        return Unit::orderBy('blok')
            ->orderBy('nomor')
            ->get(['id', 'blok', 'nomor'])
            ->map(fn (Unit $unit) => [
                'id' => $unit->id,
                'label' => $unit->label,
            ]);
    }
}
