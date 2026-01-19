<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PelangganSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('pelanggan')->insert([
            [
                'id_pelanggan' => 1,
                'id_user' => 3,
                'nama_pelanggan' => 'Andi Saputra',
                'email' => 'andi@gmail.com',
                'no_hp' => '081234567890',
                'alamat' => 'Bandung',
            ],
            [
                'id_pelanggan' => 2,
                'id_user' => 3,
                'nama_pelanggan' => 'Budi Santoso',
                'email' => 'budi@gmail.com',
                'no_hp' => '082345678901',
                'alamat' => 'Jakarta',
            ],
        ]);
    }
}
