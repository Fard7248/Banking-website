<?php
require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Services\NsdlService;

$service = new NsdlService();
$data = [
    'shop_name' => 'Demo Shop',
    'name' => 'Demo User',
    'email' => 'demo@example.com',
    'mobile' => '9876543210',
    'dob' => '1990-01-01',
    'address' => 'Delhi',
    'state' => 'Delhi',
    'city' => 'Delhi',
    'pincode' => '110001',
    'pancard' => 'ABCDE1234F',
];

$response = $service->onboardAgent($data);
echo json_encode($response, JSON_PRETTY_PRINT);
