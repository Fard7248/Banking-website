<?php
require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\SystemSetting;

echo "Token: " . SystemSetting::get('bharatpay_user_token', 'NOT_FOUND') . "\n";
echo "Create URL: " . SystemSetting::get('bharatpay_create_order_url', 'NOT_FOUND') . "\n";
