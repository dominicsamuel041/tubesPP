<?php
require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

// Show pembayaran table structure
$columns = DB::select('DESCRIBE pembayaran');
echo "Struktur Tabel pembayaran:\n";
echo str_repeat("-", 80) . "\n";
foreach ($columns as $col) {
    printf("%-20s | %-30s | %-10s\n", $col->Field, $col->Type, $col->Null);
}
