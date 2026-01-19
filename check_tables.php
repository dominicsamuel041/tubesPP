<?php
require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

echo "Struktur Tabel reservasi:\n";
foreach (DB::select('DESCRIBE reservasi') as $col) {
    printf("%-20s | %-30s\n", $col->Field, $col->Type);
}

echo "\nStruktur Tabel pembayaran:\n";
foreach (DB::select('DESCRIBE pembayaran') as $col) {
    printf("%-20s | %-30s\n", $col->Field, $col->Type);
}
