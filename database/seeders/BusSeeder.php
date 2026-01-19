<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class BusSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('bus')->insert([
            [
                'id_bus' => 1,
                'nama_bus' => 'Sinar Jaya',
                'kelas_bus' => 'Eksekutif',
                'kapasitas' => 40,
            ],
            [
                'id_bus' => 2,
                'nama_bus' => 'Agra Mas',
                'kelas_bus' => 'Bisnis',
                'kapasitas' => 35,
            ],
        ]);
    }
}
