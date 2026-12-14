<?php

namespace Database\Seeders;

use App\Models\CashCategory;
use App\Models\Fund;
use Illuminate\Database\Seeder;

class CashCategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $lingkungan = Fund::where('code', 'LINGKUNGAN')->first();
        $dkm = Fund::where('code', 'DKM')->first();

        $categories = [
            ['fund_id' => $lingkungan->id, 'name' => 'Gaji Satpam'],
            ['fund_id' => $lingkungan->id, 'name' => 'Gaji Petugas Kebersihan'],
            ['fund_id' => $lingkungan->id, 'name' => 'Perbaikan Sarana'],
            ['fund_id' => $lingkungan->id, 'name' => 'Listrik Fasilitas Umum'],
            ['fund_id' => $lingkungan->id, 'name' => 'Konsumsi Rapat'],
            ['fund_id' => $dkm->id, 'name' => 'Kegiatan Keagamaan'],
            ['fund_id' => $dkm->id, 'name' => 'Perbaikan Masjid'],
            ['fund_id' => $dkm->id, 'name' => 'Santunan Yatim'],
        ];

        foreach ($categories as $category) {
            CashCategory::updateOrCreate(
                ['fund_id' => $category['fund_id'], 'name' => $category['name']],
                []
            );
        }
    }
}
