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
        Schema::create('pembayaran', function (Blueprint $table) {
            $table->integer('id_pembayaran')->autoIncrement();
            $table->integer('id_reservasi')->nullable()->index();
            $table->string('metode_pembayaran', 30)->nullable();
            $table->dateTime('tanggal_bayar')->nullable();
            $table->decimal('jumlah_bayar', 10, 2)->nullable();
            $table->enum('status', ['menunggu', 'berhasil', 'gagal'])->default('menunggu');

            $table->foreign('id_reservasi')->references('id_reservasi')->on('reservasi')->onDelete('cascade')->onUpdate('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pembayaran');
    }
};
