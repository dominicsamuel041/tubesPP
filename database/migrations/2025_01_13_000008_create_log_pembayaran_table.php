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
        Schema::create('log_pembayaran', function (Blueprint $table) {
            $table->integer('id_log')->autoIncrement();
            $table->integer('id_pembayaran')->nullable()->index();
            $table->dateTime('waktu_log')->useCurrent();
            $table->text('keterangan')->nullable();

            $table->foreign('id_pembayaran')->references('id_pembayaran')->on('pembayaran')->onDelete('cascade')->onUpdate('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('log_pembayaran');
    }
};
