<?php
require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Support\Facades\Http;

$domains = [
    'https://api.bharatpays.in',
    'https://api.imbpayment.in',
    'https://imbx.in',
];

$paths = [
    '/api/v1/nsdl-payment-bank/onboarding',
    '/api/nsdl-payment-bank/onboarding',
    '/api/v1/nsdl/onboarding',
];

$creds = App\Models\ApiSetting::where('type', 'nsdl_payment_bank')->first()->credentials;

$headers = [
    'Accept' => 'application/json',
    'Content-Type' => 'application/json',
    'x-client-id' => $creds['client_id'] ?? '',
    'x-client-secret' => $creds['client_secret'] ?? '',
];

foreach ($domains as $domain) {
    foreach ($paths as $path) {
        $url = $domain . $path;
        try {
            $response = Http::withHeaders($headers)->asJson()->post($url, []);
            echo "URL: $url | Status: " . $response->status() . " | Body: " . substr(strip_tags($response->body()), 0, 100) . "\n";
        } catch (\Exception $e) {
            echo "URL: $url | Error: " . $e->getMessage() . "\n";
        }
    }
}
