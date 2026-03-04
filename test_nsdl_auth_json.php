<?php
require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Support\Facades\Http;

$url = 'https://api.bharatpays.in/api/nsdl';
$token = '96071365c3206a6a5103ac506716982e';

$creds = App\Models\ApiSetting::where('type', 'nsdl_payment_bank')->first()->credentials;

$headers = [
    'Accept' => 'application/json',
    'Authorization' => 'Bearer ' . $token,
    'x-client-id' => $creds['client_id'] ?? '',
    'x-client-secret' => $creds['client_secret'] ?? '',
    'x-merchant-code' => $creds['merchant_code'] ?? '',
];

$data = [
    'shop_name' => 'Test',
];

try {
    $response = Http::withHeaders($headers)->asJson()->post($url, $data);
    echo "URL: $url | Status: " . $response->status() . " | Body: " . $response->body() . "\n";
} catch (\Exception $e) {
    echo "URL: $url | Error: " . $e->getMessage() . "\n";
}
