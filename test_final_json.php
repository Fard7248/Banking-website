<?php
require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Support\Facades\Http;

$url = 'https://api.bharatpays.in/api/nsdl';

$creds = App\Models\ApiSetting::where('type', 'nsdl_payment_bank')->first()->credentials;

$headers = [
    'Accept' => 'application/json',
    'x-client-id' => $creds['client_id'] ?? '',
    'x-client-secret' => $creds['client_secret'] ?? '',
    'x-merchant-code' => $creds['merchant_code'] ?? '',
];

$data = [
    'shop_name' => 'Test Shop',
    'name' => 'Test User',
    'email' => 'test@example.com',
    'mobile' => '9876543210',
    'dob' => '1990-01-01',
    'address' => 'Test Address',
    'state' => 'Delhi',
    'city' => 'Delhi',
    'pincode' => '110001',
    'pancard' => 'ABCDE1234F',
];

try {
    $response = Http::withHeaders($headers)->asJson()->post($url, $data);
    echo "URL: $url | Status: " . $response->status() . " | Body: " . $response->body() . "\n";
} catch (\Exception $e) {
    echo "URL: $url | Error: " . $e->getMessage() . "\n";
}
