<?php

namespace Database\Seeders;

use App\Models\CashTransaction;
use App\Models\Fund;
use App\Models\User;
use Illuminate\Database\Seeder;

class CashTransactionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $admin = User::role('admin')->first();

        $lingkungan = Fund::where('code', 'LINGKUNGAN')->first();
        $dkm = Fund::where('code', 'DKM')->first();

        $transactions = [
            [
                'fund_id' => $lingkungan->id,
                'type' => 'out',
                'amount' => 1800000,
                'transaction_date' => now()->startOfMonth()->addDays(2)->toDateString(),
                'description' => 'Gaji satpam bulan ini',
            ],
            [
                'fund_id' => $lingkungan->id,
                'type' => 'out',
                'amount' => 450000,
                'transaction_date' => now()->startOfMonth()->addDays(4)->toDateString(),
                'description' => 'Pembelian lampu penerangan jalan',
            ],
            [
                'fund_id' => $dkm->id,
                'type' => 'out',
                'amount' => 500000,
                'transaction_date' => now()->startOfMonth()->addDays(3)->toDateString(),
                'description' => 'Konsumsi pengajian rutin',
            ],
        ];

        foreach ($transactions as $transaction) {
            CashTransaction::updateOrCreate(
                [
                    'fund_id' => $transaction['fund_id'],
                    'transaction_date' => $transaction['transaction_date'],
                    'description' => $transaction['description'],
                ],
                [
                    'type' => $transaction['type'],
                    'amount' => $transaction['amount'],
                    'created_by' => $admin->id,
                ]
            );
        }
    }
}
