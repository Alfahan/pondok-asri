<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('units', function (Blueprint $table) {
            $table->id();
            $table->string('blok');
            $table->string('nomor');
            $table->string('nama_penghuni')->nullable();
            $table->string('no_hp')->nullable();
            $table->string('status_huni')->default('kosong');
            $table->timestamps();

            $table->unique(['blok', 'nomor']);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('units');
    }
};
