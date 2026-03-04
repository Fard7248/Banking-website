<?php
require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Support\Facades\Http;

$domains = [
    'https://api.bharatpays.in',
    'https://api.imbpayment.in',
    'https://api.imbx.in',
    'https://api.imbpay.in',
    'https://api.imbx.co.in',
    'https://api.bharatpays.co.in',
    'https://api.imbpayment.co.in',
];

$path = '/api/v1/nsdl-payment-bank/onboarding';

$creds = App\Models\ApiSetting::where('type', 'nsdl_payment_bank')->first()->credentials;
$token = \App\Models\SystemSetting::get('bharatpay_user_token');

foreach ($domains as $domain) {
    $url = $domain . $path;
    
    // Test without Bearer
    $headers1 = [
        'Accept' => 'application/json',
        'Content-Type' => 'application/json',
        'x-client-id' => $creds['client_id'] ?? '',
        'x-client-secret' => $creds['client_secret'] ?? '',
    ];
    
    // Test with Bearer
    $headers2 = $headers1;
    $headers2['Authorization'] = 'Bearer ' . $token;

    foreach (['No Bearer' => $headers1, 'With Bearer' => $headers2] as $label => $headers) {
        try {
            $response = Http::withHeaders($headers)->asJson()->post($url, []);
            echo "URL: $url | Auth: $label | Status: " . $response->status() . " | Body: " . substr(strip_tags($response->body()), 0, 80) . "\n";
        } catch (\Exception $e) {
            echo "URL: $url | Auth: $label | Error: " . $e->getMessage() . "\n";
        }
    }
}
