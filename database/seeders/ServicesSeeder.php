<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Service;
use Illuminate\Support\Str;

class ServicesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $services = [
            // Account Openings
            ['name' => 'Kotak Bank', 'category' => 'Account Opening', 'icon' => 'building-2'],
            ['name' => 'IndusInd Bank', 'category' => 'Account Opening', 'icon' => 'building-2'],
            ['name' => 'Tide', 'category' => 'Account Opening', 'icon' => 'landmark'],
            ['name' => 'NSDL Payment Bank', 'category' => 'Account Opening', 'icon' => 'banknote'],
            ['name' => 'Axis Bank', 'category' => 'Account Opening', 'icon' => 'building-2'],
            ['name' => 'Fi Bank', 'category' => 'Account Opening', 'icon' => 'landmark'],
            ['name' => 'Federal Bank', 'category' => 'Account Opening', 'icon' => 'building-2'],
            ['name' => 'Airtel Payment Bank', 'category' => 'Account Opening', 'icon' => 'smartphone'],

            // Core Banking
            ['name' => 'AEPS', 'category' => 'Banking', 'icon' => 'fingerprint'],
            ['name' => 'MATM (M-POS)', 'category' => 'Banking', 'icon' => 'credit-card'],
            ['name' => 'Aadhaar Pay', 'category' => 'Banking', 'icon' => 'biometric'],
            ['name' => 'AEPS Cash Deposit', 'category' => 'Banking', 'icon' => 'arrow-down-to-line'],
            ['name' => 'DMT', 'category' => 'Banking', 'icon' => 'send'],
            ['name' => 'Micro FD', 'category' => 'Banking', 'icon' => 'piggy-bank'],
            ['name' => 'Wallet Topup', 'category' => 'Banking', 'icon' => 'wallet'],
            ['name' => 'Payout', 'category' => 'Banking', 'icon' => 'external-link'],

            // Utilities & Bills
            ['name' => 'Bill Payment', 'category' => 'Utility', 'icon' => 'file-text'],
            ['name' => 'Recharge', 'category' => 'Utility', 'icon' => 'zap'],
            ['name' => 'Electricity', 'category' => 'Utility', 'icon' => 'lightbulb'],
            ['name' => 'Cable TV', 'category' => 'Utility', 'icon' => 'tv'],
            ['name' => 'DTH', 'category' => 'Utility', 'icon' => 'satellite-dish'],
            ['name' => 'Gas', 'category' => 'Utility', 'icon' => 'flame'],
            ['name' => 'LPG Gas', 'category' => 'Utility', 'icon' => 'container'],
            ['name' => 'Water Bill', 'category' => 'Utility', 'icon' => 'droplets'],
            ['name' => 'Broadband Postpaid', 'category' => 'Utility', 'icon' => 'wifi'],
            ['name' => 'Landline Postpaid', 'category' => 'Utility', 'icon' => 'phone-forwarded'],
            ['name' => 'Education Fees', 'category' => 'Utility', 'icon' => 'graduation-cap'],
            ['name' => 'Municipal Taxes', 'category' => 'Utility', 'icon' => 'government'],
            ['name' => 'Fastag', 'category' => 'Utility', 'icon' => 'car'],

            // Insurance & Financial
            ['name' => 'Health Insurance', 'category' => 'Insurance', 'icon' => 'heart-pulse'],
            ['name' => 'Life Insurance', 'category' => 'Insurance', 'icon' => 'shield-half'],
            ['name' => 'Insurance', 'category' => 'Insurance', 'icon' => 'shield'],
            ['name' => 'LIC Premium', 'category' => 'Insurance', 'icon' => 'file-check-2'],
            ['name' => 'Loan Repayment', 'category' => 'Financial', 'icon' => 'hand-coins'],
            ['name' => 'Credit Card', 'category' => 'Financial', 'icon' => 'credit-card'],

            // Travel & Digital
            ['name' => 'IRCTC', 'category' => 'Travel', 'icon' => 'train'],
            ['name' => 'Bus', 'category' => 'Travel', 'icon' => 'bus'],
            ['name' => 'Flight Book', 'category' => 'Travel', 'icon' => 'plane'],
            ['name' => 'OTT Subscription', 'category' => 'Digital', 'icon' => 'play-circle'],
            ['name' => 'Ayushmaan Bharat', 'category' => 'Govt Services', 'icon' => 'hospital'],
            ['name' => 'Courier', 'category' => 'Services', 'icon' => 'package'],
            ['name' => 'Cash Collection', 'category' => 'Services', 'icon' => 'coins'],
            ['name' => 'Payment Acceptance', 'category' => 'Services', 'icon' => 'qr-code'],
        ];

        foreach ($services as $srv) {
            Service::updateOrCreate(
                ['slug' => Str::slug($srv['name'])],
                [
                    'name' => $srv['name'],
                    'category' => $srv['category'],
                    'icon' => $srv['icon'],
                    'is_enabled' => true,
                    'retailer_charge' => 0.00,
                    'distributor_charge' => 0.00,
                    'description' => 'Premium ' . $srv['name'] . ' service.'
                ]
            );
        }
    }
}
