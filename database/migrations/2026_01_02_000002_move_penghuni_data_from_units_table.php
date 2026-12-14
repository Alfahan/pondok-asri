<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Pindahkan data penghuni dari units ke users, lalu hapus kolomnya.
     *
     * @return void
     */
    public function up()
    {
        // Salin no_hp unit ke akun yang terhubung dengan unit tersebut.
        if (Schema::hasColumn('units', 'no_hp') && Schema::hasColumn('users', 'no_hp')) {
            DB::table('units')
                ->whereNotNull('no_hp')
                ->orderBy('id')
                ->chunkById(100, function ($units) {
                    foreach ($units as $unit) {
                        DB::table('users')
                            ->where('unit_id', $unit->id)
                            ->update(['no_hp' => $unit->no_hp]);
                    }
                });
        }

        $columns = array_values(array_filter(
            ['nama_penghuni', 'no_hp'],
            fn ($column) => Schema::hasColumn('units', $column)
        ));

        if (! empty($columns)) {
            Schema::table('units', function (Blueprint $table) use ($columns) {
                $table->dropColumn($columns);
            });
        }
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('units', function (Blueprint $table) {
            if (! Schema::hasColumn('units', 'nama_penghuni')) {
                $table->string('nama_penghuni')->nullable();
            }

            if (! Schema::hasColumn('units', 'no_hp')) {
                $table->string('no_hp')->nullable();
            }
        });
    }
};
