<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class KursiSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('kursi')->insert([
            [
                'id_kursi' => 1,
                'id_bus' => 1,
                'nomor_kursi' => 'A1',
                'status' => 'tersedia',
            ],
            [
                'id_kursi' => 2,
                'id_bus' => 1,
                'nomor_kursi' => 'A2',
                'status' => 'tersedia',
            ],
            [
                'id_kursi' => 3,
                'id_bus' => 1,
                'nomor_kursi' => 'A3',
                'status' => 'tersedia',
            ],
            [
                'id_kursi' => 4,
                'id_bus' => 2,
                'nomor_kursi' => 'B1',
                'status' => 'tersedia',
            ],
            [
                'id_kursi' => 5,
                'id_bus' => 2,
                'nomor_kursi' => 'B2',
                'status' => 'tersedia',
            ],
        ]);
    }
}
