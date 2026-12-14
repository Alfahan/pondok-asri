<?php

namespace Database\Seeders;

use App\Models\Unit;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Data penghuni & nomor HP untuk akun warga.
     *
     * @var array<string, array{0: string, 1: string}>
     */
    private array $penghuni = [
        'A-01' => ['Budi Santoso', '081234567801'],
        'A-02' => ['Siti Aminah', '081234567802'],
        'A-03' => ['Agus Salim', '081234567803'],
        'A-05' => ['Rina Wati', '081234567805'],
        'A-06' => ['Dedi Kurniawan', '081234567806'],
        'A-08' => ['Fajar Nugroho', '081234567808'],
        'B-01' => ['Hendra Gunawan', '081234567811'],
        'B-02' => ['Maya Sari', '081234567812'],
        'B-03' => ['Toni Wijaya', '081234567813'],
        'B-04' => ['Lestari Ningsih', '081234567814'],
        'B-06' => ['Rahmat Hidayat', '081234567816'],
        'B-07' => ['Yuni Astuti', '081234567817'],
        'B-08' => ['Bayu Pratama', '081234567818'],
        'C-01' => ['Wawan Setiawan', '081234567821'],
        'C-02' => ['Nur Aisyah', '081234567822'],
        'C-04' => ['Iwan Kurniawan', '081234567824'],
        'C-05' => ['Dewi Anggraini', '081234567825'],
        'C-06' => ['Slamet Riyadi', '081234567826'],
    ];

    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $password = Hash::make('password');

        // Pengurus (juga penghuni perumahan)
        $pengurus = [
            ['name' => 'Administrator', 'username' => 'admin', 'role' => 'admin', 'no_hp' => '081200000001', 'unit' => 'A-01'],
            ['name' => 'Bendahara Lingkungan', 'username' => 'bendahara-lingkungan', 'role' => 'bendahara_lingkungan', 'no_hp' => '081200000002', 'unit' => 'A-02'],
            ['name' => 'Bendahara DKM', 'username' => 'bendahara-dkm', 'role' => 'bendahara_dkm', 'no_hp' => '081200000003', 'unit' => 'B-01'],
        ];

        foreach ($pengurus as $data) {
            [$blok, $nomor] = explode('-', $data['unit']);
            $unit = Unit::where('blok', $blok)->where('nomor', $nomor)->first();

            $user = User::updateOrCreate(
                ['username' => $data['username']],
                [
                    'unit_id' => $unit ? $unit->id : null,
                    'name' => $data['name'],
                    'no_hp' => $data['no_hp'],
                    'password' => $password,
                    'is_active' => true,
                ]
            );

            $user->syncRoles([$data['role']]);
        }

        // Akun warga untuk setiap unit yang dihuni / disewa
        $units = Unit::whereIn('status_huni', ['dihuni', 'sewa'])->get();

        foreach ($units as $unit) {
            [$name, $phone] = $this->penghuni[$unit->label] ?? [$unit->label, null];

            $user = User::updateOrCreate(
                ['username' => $unit->label],
                [
                    'unit_id' => $unit->id,
                    'name' => $name,
                    'no_hp' => $phone,
                    'password' => $password,
                    'is_active' => true,
                ]
            );

            $user->syncRoles(['warga']);
        }
    }
}
