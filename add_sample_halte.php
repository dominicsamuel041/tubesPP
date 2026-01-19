<?php
// Script untuk menambahkan sample data titik jemput
// File: add_sample_halte.php

require __DIR__ . '/vendor/autoload.php';

$app = require_once __DIR__ . '/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\TitikJemput;
use App\Models\Jadwal;

echo "=== Menambahkan Sample Data Titik Jemput ===\n\n";

// Get first 3 jadwal
$jadwals = Jadwal::with('bus')->take(3)->get();

if ($jadwals->isEmpty()) {
    echo "Tidak ada jadwal yang tersedia. Silakan tambahkan jadwal terlebih dahulu.\n";
    exit;
}

$sampleData = [];

foreach ($jadwals as $index => $jadwal) {
    echo "Jadwal #{$jadwal->id_jadwal}: {$jadwal->asal} → {$jadwal->tujuan}\n";

    // Titik Berangkat
    $sampleData[] = [
        'id_jadwal' => $jadwal->id_jadwal,
        'nama_titik' => 'Terminal ' . $jadwal->asal,
        'alamat' => 'Jl. Terminal ' . $jadwal->asal . ' No. 1',
        'tipe' => 'berangkat',
        'jam' => '06:00:00',
        'urutan' => 1,
        'aktif' => true,
    ];

    $sampleData[] = [
        'id_jadwal' => $jadwal->id_jadwal,
        'nama_titik' => 'Pool Bus ' . ($jadwal->bus->nama_bus ?? 'Central'),
        'alamat' => 'Jl. Raya ' . $jadwal->asal . ' KM 5',
        'tipe' => 'berangkat',
        'jam' => '06:15:00',
        'urutan' => 2,
        'aktif' => true,
    ];

    $sampleData[] = [
        'id_jadwal' => $jadwal->id_jadwal,
        'nama_titik' => 'Halte Pusat Kota ' . $jadwal->asal,
        'alamat' => 'Jl. Sudirman ' . $jadwal->asal,
        'tipe' => 'berangkat',
        'jam' => '06:30:00',
        'urutan' => 3,
        'aktif' => true,
    ];

    // Titik Tiba
    $sampleData[] = [
        'id_jadwal' => $jadwal->id_jadwal,
        'nama_titik' => 'Terminal ' . $jadwal->tujuan,
        'alamat' => 'Jl. Terminal ' . $jadwal->tujuan . ' No. 1',
        'tipe' => 'tiba',
        'jam' => '12:00:00',
        'urutan' => 1,
        'aktif' => true,
    ];

    $sampleData[] = [
        'id_jadwal' => $jadwal->id_jadwal,
        'nama_titik' => 'Halte Pusat Kota ' . $jadwal->tujuan,
        'alamat' => 'Jl. Gatot Subroto ' . $jadwal->tujuan,
        'tipe' => 'tiba',
        'jam' => '11:45:00',
        'urutan' => 2,
        'aktif' => true,
    ];

    $sampleData[] = [
        'id_jadwal' => $jadwal->id_jadwal,
        'nama_titik' => 'Rest Area ' . $jadwal->tujuan,
        'alamat' => 'Jl. Tol KM 100 ' . $jadwal->tujuan,
        'tipe' => 'tiba',
        'jam' => '11:30:00',
        'urutan' => 3,
        'aktif' => true,
    ];
}

// Insert data
foreach ($sampleData as $data) {
    // Check if already exists
    $exists = TitikJemput::where('id_jadwal', $data['id_jadwal'])
        ->where('nama_titik', $data['nama_titik'])
        ->where('tipe', $data['tipe'])
        ->exists();

    if (!$exists) {
        TitikJemput::create($data);
        echo "  ✓ Ditambahkan: {$data['nama_titik']} ({$data['tipe']})\n";
    } else {
        echo "  - Sudah ada: {$data['nama_titik']} ({$data['tipe']})\n";
    }
}

echo "\n=== Selesai ===\n";
echo "Total titik jemput: " . TitikJemput::count() . "\n";
echo "\nSilakan cek halaman booking untuk melihat pilihan halte!\n";
