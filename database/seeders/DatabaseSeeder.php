<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
        $this->call(ServicesSeeder::class);

        // Admin
        $admin = \App\Models\User::updateOrCreate(
            ['email' => 'admin@bharatbanking.com'],
            [
                'name' => 'Bharat Admin',
                'phone' => '9999999999',
                'password' => bcrypt('admin123'),
                'role' => 'admin',
                'status' => 'active',
            ]
        );
        \App\Models\Wallet::updateOrCreate(['user_id' => $admin->id], ['balance' => 0]);

        // Distributor
        $dist = \App\Models\User::updateOrCreate(
            ['email' => 'distributor@bharatbanking.com'],
            [
                'name' => 'Bharat Distributor',
                'phone' => '8888888888',
                'password' => bcrypt('distributor123'),
                'role' => 'distributor',
                'status' => 'active',
            ]
        );
        \App\Models\Wallet::updateOrCreate(['user_id' => $dist->id], ['balance' => 10000]);

        // Retailer
        $ret = \App\Models\User::updateOrCreate(
            ['email' => 'retailer@bharatbanking.com'],
            [
                'name' => 'Bharat Retailer',
                'phone' => '7777777777',
                'password' => bcrypt('retailer123'),
                'role' => 'retailer',
                'status' => 'active',
                'parent_id' => $dist->id,
            ]
        );
        \App\Models\Wallet::updateOrCreate(['user_id' => $ret->id], ['balance' => 5000]);
    }
}
