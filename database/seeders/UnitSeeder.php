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
        $units = [
            ['A', '01', 'dihuni'],
            ['A', '02', 'dihuni'],
            ['A', '03', 'dihuni'],
            ['A', '04', 'kosong'],
            ['A', '05', 'dihuni'],
            ['A', '06', 'dihuni'],
            ['A', '07', 'kosong'],
            ['A', '08', 'dihuni'],
            ['B', '01', 'dihuni'],
            ['B', '02', 'dihuni'],
            ['B', '03', 'sewa'],
            ['B', '04', 'dihuni'],
            ['B', '05', 'kosong'],
            ['B', '06', 'dihuni'],
            ['B', '07', 'dihuni'],
            ['B', '08', 'dihuni'],
            ['C', '01', 'dihuni'],
            ['C', '02', 'dihuni'],
            ['C', '03', 'kosong'],
            ['C', '04', 'dihuni'],
            ['C', '05', 'dihuni'],
            ['C', '06', 'dihuni'],
        ];

        foreach ($units as [$blok, $nomor, $status]) {
            Unit::updateOrCreate(
                ['blok' => $blok, 'nomor' => $nomor],
                ['status_huni' => $status]
            );
        }
    }
}
