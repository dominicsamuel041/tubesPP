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
        Schema::create('kursi', function (Blueprint $table) {
            $table->integer('id_kursi')->autoIncrement();
            $table->integer('id_bus')->nullable()->index();
            $table->string('nomor_kursi', 5)->nullable();
            $table->enum('status', ['tersedia', 'dipesan'])->default('tersedia');

            $table->foreign('id_bus')->references('id_bus')->on('bus')->onDelete('cascade')->onUpdate('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('kursi');
    }
};
