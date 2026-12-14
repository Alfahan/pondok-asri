<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Satu unit boleh memiliki lebih dari satu akun
     * (mis. pengurus yang juga penghuni, atau anggota keluarga).
     *
     * @return void
     */
    public function up()
    {
        // Unique index saat ini dipakai oleh foreign key, jadi lepas FK dulu.
        Schema::table('users', function (Blueprint $table) {
            $table->dropForeign(['unit_id']);
            $table->dropUnique('users_unit_id_unique');
        });

        // Pasang kembali foreign key dengan index biasa (boleh duplikat).
        Schema::table('users', function (Blueprint $table) {
            $table->index('unit_id');
            $table->foreign('unit_id')->references('id')->on('units')->nullOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropForeign(['unit_id']);
            $table->dropIndex(['unit_id']);
            $table->unique('unit_id');
            $table->foreign('unit_id')->references('id')->on('units')->nullOnDelete();
        });
    }
};
