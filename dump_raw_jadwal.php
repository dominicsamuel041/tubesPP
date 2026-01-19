<?php
require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

$raw = DB::table('jadwal')->get();
foreach ($raw as $j) {
    echo json_encode($j) . PHP_EOL;
}
