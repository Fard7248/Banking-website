<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\CommissionSlab;

class CommissionSlabSeeder extends Seeder
{
    public function run()
    {
        $slabs = [
            // AEPS Cash Withdrawal
            ['service_name' => 'AEPS Cash Withdrawal', 'min_range' => 100, 'max_range' => 500, 'retailer_comm' => 1.00, 'distributor_comm' => 0.50, 'comm_type' => 'flat'],
            ['service_name' => 'AEPS Cash Withdrawal', 'min_range' => 501, 'max_range' => 1000, 'retailer_comm' => 2.00, 'distributor_comm' => 1.00, 'comm_type' => 'flat'],
            ['service_name' => 'AEPS Cash Withdrawal', 'min_range' => 1001, 'max_range' => 3000, 'retailer_comm' => 5.00, 'distributor_comm' => 2.00, 'comm_type' => 'flat'],
            ['service_name' => 'AEPS Cash Withdrawal', 'min_range' => 3001, 'max_range' => 10000, 'retailer_comm' => 10.00, 'distributor_comm' => 3.00, 'comm_type' => 'flat'],
            
            // Domestic Money Transfer (DMT)
            ['service_name' => 'DMT Transfer', 'min_range' => 1, 'max_range' => 5000, 'retailer_comm' => 0.50, 'distributor_comm' => 0.10, 'comm_type' => 'percentage'],
            
            // Mobile Recharge
            ['service_name' => 'Mobile Recharge (Prepaid)', 'min_range' => 10, 'max_range' => 5000, 'retailer_comm' => 2.50, 'distributor_comm' => 0.50, 'comm_type' => 'percentage'],
            ['service_name' => 'Mobile Recharge (Postpaid)', 'min_range' => 10, 'max_range' => 5000, 'retailer_comm' => 0.50, 'distributor_comm' => 0.10, 'comm_type' => 'flat'],

            // BBPS (Utility Bills)
            ['service_name' => 'BBPS Utility Bill', 'min_range' => 100, 'max_range' => 10000, 'retailer_comm' => 1.00, 'distributor_comm' => 0.25, 'comm_type' => 'flat'],
            
            // Micro ATM
            ['service_name' => 'Micro ATM Withdrawal', 'min_range' => 100, 'max_range' => 10000, 'retailer_comm' => 8.00, 'distributor_comm' => 2.00, 'comm_type' => 'flat'],
        ];

        foreach ($slabs as $slab) {
            CommissionSlab::create($slab);
        }
    }
}
