<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
        $this->call(FundSeeder::class);
        $this->call(DuesTypeSeeder::class);
        $this->call(CashCategorySeeder::class);
        $this->call(UnitSeeder::class);
        $this->call(RolesSeeder::class);
        $this->call(PermissionSeeder::class);
        $this->call(UserSeeder::class);
        $this->call(InvoiceSeeder::class);
        $this->call(CashTransactionSeeder::class);
        $this->call(ComplaintSeeder::class);
        $this->call(NewsSeeder::class);
    }
}
