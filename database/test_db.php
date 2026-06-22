<?php
require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use Illuminate\Support\Facades\Schema;

foreach(['provinsi', 'kabupaten', 'kecamatan', 'kelurahan', 'wilayah', 'registrasi'] as $t) {
    if (Schema::hasTable($t)) {
        echo "Table '$t' columns: " . implode(', ', Schema::getColumnListing($t)) . "\n";
    } else {
        echo "Table '$t' does NOT exist\n";
    }
}
