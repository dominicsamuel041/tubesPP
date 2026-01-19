<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;

class UsersSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('users')->insert([
            [
                'id_user' => 1,
                'email' => 'admin@gmail.com',
                'password' => Hash::make('password'), // Original: 240be518fabd2724ddb6f04eeb1da5967448d7e831c08c8fa822809f74c720a9
                'role' => 'admin',
                'created_at' => '2026-01-10 14:51:55',
            ],
            [
                'id_user' => 2,
                'email' => 'petugas1@gmail.com',
                'password' => Hash::make('password'), // Original: 2dad904f71aa0dcf6ea1addaa084a5865ffe448e4d3f900668e1cc7e7b6153d7
                'role' => 'petugas',
                'created_at' => '2026-01-10 14:51:55',
            ],
            [
                'id_user' => 3,
                'email' => 'pelanggan1@gmail.com',
                'password' => Hash::make('password'), // Original: c72b07da279dcd31547fbce04ba65815266ae8689b0fe069ad9080502c57b264
                'role' => 'pelanggan',
                'created_at' => '2026-01-10 14:51:55',
            ],
        ]);
    }
}
