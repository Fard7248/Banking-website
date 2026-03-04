<?php
require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$settings = App\Models\ApiSetting::all();
foreach ($settings as $s) {
    echo "Type: {$s->type}\n";
    echo "Is Active: " . ($s->is_active ? 'Yes' : 'No') . "\n";
    echo "Credentials: " . json_encode($s->credentials, JSON_PRETTY_PRINT) . "\n";
    echo "-------------------\n";
}
