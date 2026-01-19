<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PembayaranSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('pembayaran')->insert([
            [
                'id_pembayaran' => 1,
                'id_reservasi' => 1,
                'metode_pembayaran' => 'Transfer Bank',
                'tanggal_bayar' => '2026-01-10 14:51:55',
                'jumlah_bayar' => 150000.00,
                'status' => 'berhasil',
            ],
            [
                'id_pembayaran' => 2,
                'id_reservasi' => 2,
                'metode_pembayaran' => 'E-Wallet',
                'tanggal_bayar' => null,
                'jumlah_bayar' => 250000.00,
                'status' => 'menunggu',
            ],
        ]);
    }
}
