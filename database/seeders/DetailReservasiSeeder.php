<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DetailReservasiSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('detail_reservasi')->insert([
            [
                'id_detail' => 1,
                'id_reservasi' => 1,
                'id_kursi' => 1,
            ],
            [
                'id_detail' => 2,
                'id_reservasi' => 1,
                'id_kursi' => 2,
            ],
            [
                'id_detail' => 3,
                'id_reservasi' => 2,
                'id_kursi' => 4,
            ],
        ]);
    }
}
