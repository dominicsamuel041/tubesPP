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
        Schema::create('jadwal', function (Blueprint $table) {
            $table->integer('id_jadwal')->autoIncrement();
            $table->integer('id_bus')->nullable()->index();
            $table->string('asal', 50)->nullable();
            $table->string('tujuan', 50)->nullable();
            $table->date('tanggal')->nullable();
            $table->time('jam_berangkat')->nullable();
            $table->decimal('harga', 10, 2)->nullable();

            $table->foreign('id_bus')->references('id_bus')->on('bus')->onDelete('cascade')->onUpdate('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('jadwal');
    }
};
