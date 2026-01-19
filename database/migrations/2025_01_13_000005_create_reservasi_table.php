<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('reservasi', function (Blueprint $table) {
            $table->integer('id_reservasi')->autoIncrement();
            $table->integer('id_pelanggan')->nullable()->index();
            $table->integer('id_jadwal')->nullable()->index();
            $table->dateTime('tanggal_reservasi')->nullable();
            $table->decimal('total_harga', 10, 2)->nullable();
            $table->enum('status', ['pending', 'lunas', 'batal'])->default('pending');

            $table->foreign('id_pelanggan')->references('id_pelanggan')->on('pelanggan')->onDelete('cascade')->onUpdate('cascade');
            $table->foreign('id_jadwal')->references('id_jadwal')->on('jadwal')->onDelete('cascade')->onUpdate('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('reservasi');
    }
};
