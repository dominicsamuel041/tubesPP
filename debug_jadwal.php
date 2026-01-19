<?php
require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\Jadwal;

$jadwals = Jadwal::with('bus')->get();
echo "Total Jadwal: " . $jadwals->count() . "\n";
echo str_repeat("-", 80) . "\n";
printf("%-5s | %-15s | %-15s | %-15s | %-10s | %-10s\n", "ID", "Bus", "Asal", "Tujuan", "Tanggal", "Status");
echo str_repeat("-", 80) . "\n";
foreach ($jadwals as $j) {
    printf(
        "%-5d | %-15s | %-15s | %-15s | %-10s | %-10s\n",
        $j->id_jadwal,
        $j->bus->nama_bus ?? 'MISSING',
        $j->asal ?: 'EMPTY',
        $j->tujuan ?: 'EMPTY',
        $j->tanggal,
        $j->status
    );
}
