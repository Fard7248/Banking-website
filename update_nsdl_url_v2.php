<?php
require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\ApiSetting;

$setting = ApiSetting::where('type', 'nsdl_payment_bank')->first();
if ($setting) {
    $creds = $setting->credentials;
    $creds['base_url'] = 'https://api.bharatpays.in';
    $setting->credentials = $creds;
    $setting->save();
    echo "Successfully updated NSDL base_url to https://api.bharatpays.in\n";
} else {
    echo "NSDL ApiSetting not found.\n";
}
