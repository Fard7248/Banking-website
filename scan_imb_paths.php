<?php
require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Support\Facades\Http;

$base = 'https://api.imbpayment.in';
$paths = [
    '/api/nsdl',
    '/api/v1/nsdl',
    '/api/v1/nsdl/onboarding',
    '/api/nsdl/onboarding',
    '/api/nsdl/create',
    '/api/v1/nsdl/create',
];

$creds = App\Models\ApiSetting::where('type', 'nsdl_payment_bank')->first()->credentials;
$headers = [
    'Accept' => 'application/json',
    'x-client-id' => $creds['client_id'] ?? '',
    'x-client-secret' => $creds['client_secret'] ?? '',
    'x-merchant-code' => $creds['merchant_code'] ?? '',
];

foreach ($paths as $path) {
    try {
        $url = $base . $path;
        $response = Http::withHeaders($headers)->post($url, []);
        echo "URL: $url | Status: " . $response->status() . " | Body: " . substr(strip_tags($response->body()), 0, 100) . "\n";
    } catch (\Exception $e) {
        echo "URL: $url | Error: " . $e->getMessage() . "\n";
    }
}
