<?php

namespace Database\Seeders;

use App\Models\Unit;
use Illuminate\Database\Seeder;

class UnitSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $penghuni = [
            ['A', '01', 'Budi Santoso', '081234567801', 'dihuni'],
            ['A', '02', 'Siti Aminah', '081234567802', 'dihuni'],
            ['A', '03', 'Agus Salim', '081234567803', 'dihuni'],
            ['A', '04', null, null, 'kosong'],
            ['A', '05', 'Rina Wati', '081234567805', 'dihuni'],
            ['A', '06', 'Dedi Kurniawan', '081234567806', 'dihuni'],
            ['A', '07', null, null, 'kosong'],
            ['A', '08', 'Fajar Nugroho', '081234567808', 'dihuni'],
            ['B', '01', 'Hendra Gunawan', '081234567811', 'dihuni'],
            ['B', '02', 'Maya Sari', '081234567812', 'dihuni'],
            ['B', '03', 'Toni Wijaya', '081234567813', 'sewa'],
            ['B', '04', 'Lestari Ningsih', '081234567814', 'dihuni'],
            ['B', '05', null, null, 'kosong'],
            ['B', '06', 'Rahmat Hidayat', '081234567816', 'dihuni'],
            ['B', '07', 'Yuni Astuti', '081234567817', 'dihuni'],
            ['B', '08', 'Bayu Pratama', '081234567818', 'dihuni'],
            ['C', '01', 'Wawan Setiawan', '081234567821', 'dihuni'],
            ['C', '02', 'Nur Aisyah', '081234567822', 'dihuni'],
            ['C', '03', null, null, 'kosong'],
            ['C', '04', 'Iwan Kurniawan', '081234567824', 'dihuni'],
            ['C', '05', 'Dewi Anggraini', '081234567825', 'dihuni'],
            ['C', '06', 'Slamet Riyadi', '081234567826', 'dihuni'],
        ];

        foreach ($penghuni as [$blok, $nomor, $nama, $hp, $status]) {
            Unit::updateOrCreate(
                ['blok' => $blok, 'nomor' => $nomor],
                [
                    'nama_penghuni' => $nama,
                    'no_hp' => $hp,
                    'status_huni' => $status,
                ]
            );
        }
    }
}
