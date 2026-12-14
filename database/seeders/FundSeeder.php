<?php

namespace Database\Seeders;

use App\Models\Fund;
use Illuminate\Database\Seeder;

class FundSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        Fund::updateOrCreate(
            ['code' => 'LINGKUNGAN'],
            [
                'name' => 'Kas Lingkungan',
                'opening_balance' => 2500000,
            ]
        );

        Fund::updateOrCreate(
            ['code' => 'DKM'],
            [
                'name' => 'Kas DKM',
                'opening_balance' => 1500000,
            ]
        );
    }
}
