<?php
require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$settings = App\Models\ApiSetting::all();
foreach ($settings as $s) {
    echo "Type: {$s->type} | Provider: {$s->provider} | Base URL: " . ($s->credentials['base_url'] ?? 'N/A') . "\n";
}
