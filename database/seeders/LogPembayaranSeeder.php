<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class LogPembayaranSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('log_pembayaran')->insert([
            [
                'id_log' => 1,
                'id_pembayaran' => 1,
                'waktu_log' => '2026-01-10 14:51:55',
                'keterangan' => 'Pembayaran berhasil diverifikasi oleh sistem',
            ],
            [
                'id_log' => 2,
                'id_pembayaran' => 2,
                'waktu_log' => '2026-01-10 14:51:55',
                'keterangan' => 'Menunggu konfirmasi pembayaran dari pelanggan',
            ],
        ]);
    }
}
