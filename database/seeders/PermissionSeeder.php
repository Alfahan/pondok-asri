<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class PermissionSeeder extends Seeder
{
    /**
     * Daftar seluruh permission aplikasi.
     *
     * @var array<int, string>
     */
    private array $permissions = [
        'dashboard.view',

        'units.view', 'units.create', 'units.edit', 'units.delete',
        'users.view', 'users.create', 'users.edit', 'users.delete',
        'funds.view', 'funds.edit',

        'dues_types.view', 'dues_types.create', 'dues_types.edit', 'dues_types.delete',
        'invoices.view', 'invoices.create', 'invoices.edit', 'invoices.delete',
        'cash_categories.view', 'cash_categories.create', 'cash_categories.edit', 'cash_categories.delete',
        'cash_transactions.view', 'cash_transactions.create', 'cash_transactions.edit', 'cash_transactions.delete',

        'payments.view', 'payments.create', 'payments.verify',

        'complaints.view', 'complaints.create', 'complaints.manage',

        'news.view', 'news.manage',
        'news_comments.create', 'news_comments.delete',
    ];

    /**
     * Permission untuk bendahara (lingkungan & DKM).
     *
     * @var array<int, string>
     */
    private array $bendaharaPermissions = [
        'dashboard.view',
        'dues_types.view', 'dues_types.create', 'dues_types.edit', 'dues_types.delete',
        'invoices.view', 'invoices.create', 'invoices.edit', 'invoices.delete',
        'cash_categories.view', 'cash_categories.create', 'cash_categories.edit', 'cash_categories.delete',
        'cash_transactions.view', 'cash_transactions.create', 'cash_transactions.edit', 'cash_transactions.delete',
        'payments.view', 'payments.verify',
        'complaints.view', 'complaints.manage',
        'news.view', 'news.manage',
        'news_comments.create', 'news_comments.delete',
    ];

    /**
     * Permission untuk warga.
     *
     * @var array<int, string>
     */
    private array $wargaPermissions = [
        'dashboard.view',
        'payments.view', 'payments.create',
        'complaints.view', 'complaints.create',
        'news.view',
        'news_comments.create', 'news_comments.delete',
    ];

    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        app(PermissionRegistrar::class)->forgetCachedPermissions();

        foreach ($this->permissions as $permission) {
            Permission::findOrCreate($permission, 'web');
        }

        // Admin: seluruh permission
        Role::findByName('admin', 'web')->syncPermissions(Permission::all());

        // Bendahara
        Role::findByName('bendahara_lingkungan', 'web')->syncPermissions($this->bendaharaPermissions);
        Role::findByName('bendahara_dkm', 'web')->syncPermissions($this->bendaharaPermissions);

        // Warga
        Role::findByName('warga', 'web')->syncPermissions($this->wargaPermissions);

        app(PermissionRegistrar::class)->forgetCachedPermissions();
    }
}
