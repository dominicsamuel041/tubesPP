<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            UsersSeeder::class,
            BusSeeder::class,
            PelangganSeeder::class,
            JadwalSeeder::class,
            KursiSeeder::class,
            ReservasiSeeder::class,
            DetailReservasiSeeder::class,
            PembayaranSeeder::class,
            LogPembayaranSeeder::class,
        ]);
    }
}
