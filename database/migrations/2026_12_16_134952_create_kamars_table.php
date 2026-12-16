<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('kamars', function (Blueprint $table) {
            $table->string('id_kamar', 20)->primary();
            $table->string('gambar');
            $table->string('tipe_kamar', 100);
            $table->bigInteger('harga_per_malam');
            $table->text('fasilitas');
            $table->enum('status', ['Tersedia', 'Terisi', 'Maintenance'])->default('Tersedia');
            $table->integer('kapasitas_orang');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('kamars');
    }
};