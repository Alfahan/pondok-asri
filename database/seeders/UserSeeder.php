<?php

namespace Database\Seeders;

use App\Models\Unit;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $password = Hash::make('password');

        // Pengurus
        $pengurus = [
            ['name' => 'Administrator', 'username' => 'admin', 'role' => 'admin'],
            ['name' => 'Bendahara Lingkungan', 'username' => 'bendahara-lingkungan', 'role' => 'bendahara_lingkungan'],
            ['name' => 'Bendahara DKM', 'username' => 'bendahara-dkm', 'role' => 'bendahara_dkm'],
        ];

        foreach ($pengurus as $data) {
            $user = User::updateOrCreate(
                ['username' => $data['username']],
                [
                    'unit_id' => null,
                    'name' => $data['name'],
                    'password' => $password,
                    'is_active' => true,
                ]
            );

            $user->syncRoles([$data['role']]);
        }

        // Akun warga untuk setiap unit yang dihuni / disewa
        $units = Unit::whereIn('status_huni', ['dihuni', 'sewa'])->get();

        foreach ($units as $unit) {
            // lepaskan akun lama yang masih terhubung ke unit ini
            $unit->user()->where('username', '!=', $unit->label)->update(['unit_id' => null]);

            $user = User::updateOrCreate(
                ['username' => $unit->label],
                [
                    'unit_id' => $unit->id,
                    'name' => $unit->nama_penghuni ?? $unit->label,
                    'password' => $password,
                    'is_active' => true,
                ]
            );

            $user->syncRoles(['warga']);
        }
    }
}
