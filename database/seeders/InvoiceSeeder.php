<?php

namespace Database\Seeders;

use App\Models\DuesType;
use App\Models\Invoice;
use App\Models\Unit;
use App\Models\User;
use Illuminate\Database\Seeder;

class InvoiceSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $admin = User::role('admin')->first();
        $period = now()->startOfMonth()->toDateString();

        $units = Unit::whereIn('status_huni', ['dihuni', 'sewa'])->get();
        $duesTypes = DuesType::where('is_active', true)->get();

        foreach ($units as $unit) {
            foreach ($duesTypes as $duesType) {
                Invoice::updateOrCreate(
                    [
                        'unit_id' => $unit->id,
                        'dues_type_id' => $duesType->id,
                        'period' => $period,
                    ],
                    [
                        'amount' => $duesType->default_amount,
                        'status' => 'unpaid',
                        'note' => null,
                        'created_by' => $admin->id,
                    ]
                );
            }
        }
    }
}
