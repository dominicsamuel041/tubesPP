<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('titik_jemput', function (Blueprint $table) {
            $table->id('id_titik');
            $table->unsignedBigInteger('id_jadwal');
            $table->string('nama_titik', 100);
            $table->text('alamat')->nullable();
            $table->enum('tipe', ['berangkat', 'tiba']);
            $table->time('jam')->nullable();
            $table->integer('urutan')->default(1);
            $table->boolean('aktif')->default(true);

            $table->foreign('id_jadwal')->references('id_jadwal')->on('jadwal')->onDelete('cascade');
            $table->index(['id_jadwal', 'tipe']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('titik_jemput');
    }
};
