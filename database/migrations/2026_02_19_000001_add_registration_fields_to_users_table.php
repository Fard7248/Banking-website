<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('aadhaar_number', 12)->nullable()->after('phone');
            $table->string('pan_number', 10)->nullable()->after('aadhaar_number');
            $table->string('state', 100)->nullable()->after('pan_number');
            $table->string('city', 100)->nullable()->after('state');
            $table->string('pincode', 6)->nullable()->after('city');
            $table->boolean('registration_paid')->default(false)->after('pincode');
            $table->string('registration_order_id')->nullable()->after('registration_paid');
        });

        // Seed default registration charges into system_settings
        $settings = [
            [
                'key'         => 'reg_retailer_charge',
                'value'       => '500',
                'group'       => 'registration_charges',
                'type'        => 'integer',
                'label'       => 'Retailer ID Activation Charge (₹)',
                'description' => 'One-time fee charged when a retailer registers.',
            ],
            [
                'key'         => 'reg_distributor_charge',
                'value'       => '1000',
                'group'       => 'registration_charges',
                'type'        => 'integer',
                'label'       => 'Distributor ID Activation Charge (₹)',
                'description' => 'One-time fee charged when a distributor registers.',
            ],
            [
                'key'         => 'bharatpay_user_token',
                'value'       => env('BHARATPAY_USER_TOKEN', ''),
                'group'       => 'payment_gateway',
                'type'        => 'string',
                'label'       => 'BharatPay User Token',
                'description' => 'API token for BharatPay payment gateway.',
            ],
            [
                'key'         => 'bharatpay_create_order_url',
                'value'       => 'https://newpay.bharatpay.online/api/create-order',
                'group'       => 'payment_gateway',
                'type'        => 'string',
                'label'       => 'BharatPay Create Order URL',
                'description' => 'Endpoint to create a BharatPay payment order.',
            ],
            [
                'key'         => 'bharatpay_check_status_url',
                'value'       => 'https://newpay.bharatpay.online/api/check-order-status',
                'group'       => 'payment_gateway',
                'type'        => 'string',
                'label'       => 'BharatPay Check Status URL',
                'description' => 'Endpoint to check BharatPay order status.',
            ],
        ];

        foreach ($settings as $s) {
            \DB::table('system_settings')->upsert(
                array_merge($s, ['created_at' => now(), 'updated_at' => now()]),
                ['key'],
                ['value', 'group', 'type', 'label', 'description', 'updated_at']
            );
        }
    }

    public function down()
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'aadhaar_number', 'pan_number', 'state', 'city',
                'pincode', 'registration_paid', 'registration_order_id',
            ]);
        });

        \DB::table('system_settings')->whereIn('key', [
            'reg_retailer_charge', 'reg_distributor_charge',
            'bharatpay_user_token', 'bharatpay_create_order_url', 'bharatpay_check_status_url',
        ])->delete();
    }
};
