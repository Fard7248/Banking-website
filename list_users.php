<?php
require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$users = App\Models\User::select('name', 'email', 'phone', 'role', 'status')->get();
foreach ($users as $user) {
    echo "Name: {$user->name}, Email: {$user->email}, Phone: {$user->phone}, Role: {$user->role}, Status: {$user->status}\n";
}
