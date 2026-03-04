<?php
require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Support\Facades\Http;

$hosts = [
    'https://api.bharatpays.in',
    'https://api.imbpayment.in',
];

$paths = [
    '/api/v1/nsdl-payment-bank/onboarding',
    '/api/nsdl-payment-bank/onboarding',
    '/api/v1/nsdl/onboarding',
    '/api/nsdl/onboarding',
    '/api/v1/nsdl-onboarding',
    '/api/nsdl-onboarding',
    '/api/v1/nsdl/onboard',
    '/api/nsdl/onboard',
    '/api/nsdl',
];

$creds = App\Models\ApiSetting::where('type', 'nsdl_payment_bank')->first()->credentials;

$headers = [
    'Accept' => 'application/json',
    'Content-Type' => 'application/json',
    'x-client-id' => $creds['client_id'] ?? '',
    'x-client-secret' => $creds['client_secret'] ?? '',
];

$data = [
    "shop_name" => "Shop name",
    "name" => "Test Name",
    "email" => "test@gmail.com",
    "mobile" => "9999999999",
    "dob" => "1999-01-01",
    "address" => "Test Address",
    "state" => "Kolkata",
    "city" => "Hoogly",
    "pincode" => "342001",
    "pancard" => "ABCPL9909L"
];

foreach ($hosts as $host) {
    foreach ($paths as $path) {
        $url = $host . $path;
        try {
            $response = Http::withHeaders($headers)->asJson()->post($url, $data);
            $body = $response->body();
            echo "URL: $url | Status: " . $response->status() . " | Body: " . substr(strip_tags($body), 0, 100) . "\n";
        } catch (\Exception $e) {
            echo "URL: $url | Error: " . $e->getMessage() . "\n";
        }
    }
}
