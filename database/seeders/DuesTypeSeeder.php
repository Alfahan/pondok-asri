<?php

namespace Database\Seeders;

use App\Models\DuesType;
use App\Models\Fund;
use Illuminate\Database\Seeder;

class DuesTypeSeeder extends Seeder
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

        $dues = [
            ['fund_id' => $lingkungan->id, 'name' => 'Iuran Keamanan', 'default_amount' => 100000],
            ['fund_id' => $lingkungan->id, 'name' => 'Iuran Kebersihan', 'default_amount' => 50000],
            ['fund_id' => $dkm->id, 'name' => 'Infaq DKM', 'default_amount' => 25000],
            ['fund_id' => $dkm->id, 'name' => 'Infaq Shalat Jumat', 'default_amount' => 15000],
        ];

        foreach ($dues as $due) {
            DuesType::updateOrCreate(
                ['fund_id' => $due['fund_id'], 'name' => $due['name']],
                ['default_amount' => $due['default_amount'], 'is_active' => true]
            );
        }
    }
}
