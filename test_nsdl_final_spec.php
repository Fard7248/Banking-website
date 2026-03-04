<?php
require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Support\Facades\Http;

$hosts = [
    'https://api.imbpayment.in',
    'https://merchant.imbpayment.in',
];
$path = '/api/v1/nsdl-payment-bank/onboarding';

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
    $url = $host . $path;
    try {
        $response = Http::withHeaders($headers)->asJson()->post($url, $data);
        echo "URL: $url | Status: " . $response->status() . " | Body: " . $response->body() . "\n";
    } catch (\Exception $e) {
        echo "URL: $url | Error: " . $e->getMessage() . "\n";
    }
}
