<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('reservasi', function (Blueprint $table) {
            $table->unsignedBigInteger('id_titik_berangkat')->nullable()->after('id_jadwal');
            $table->unsignedBigInteger('id_titik_tiba')->nullable()->after('id_titik_berangkat');

            $table->foreign('id_titik_berangkat')->references('id_titik')->on('titik_jemput')->onDelete('set null');
            $table->foreign('id_titik_tiba')->references('id_titik')->on('titik_jemput')->onDelete('set null');
        });
    }

    public function down(): void
    {
        Schema::table('reservasi', function (Blueprint $table) {
            $table->dropForeign(['id_titik_berangkat']);
            $table->dropForeign(['id_titik_tiba']);
            $table->dropColumn(['id_titik_berangkat', 'id_titik_tiba']);
        });
    }
};
