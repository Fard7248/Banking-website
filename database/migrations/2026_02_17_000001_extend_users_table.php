<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('users', function (Blueprint $table) {
            // Identity
            $table->string('customer_id')->unique()->after('id')->nullable();
            
            // Risk & Behavior
            $table->integer('risk_score')->default(0)->after('status');
            $table->integer('behavior_score')->default(100)->after('risk_score');
            $table->string('risk_category')->default('low')->after('behavior_score'); // low, medium, high, critical
            
            // Security Toggles
            $table->boolean('mfa_enrolled')->default(false)->after('two_factor_enabled');
            $table->boolean('device_lock_enabled')->default(false)->after('mfa_enrolled');
            $table->boolean('geo_restriction_enabled')->default(false)->after('device_lock_enabled');
            $table->boolean('time_restriction_enabled')->default(false)->after('geo_restriction_enabled');
            
            // Compliance & Monitoring
            $table->json('tags')->nullable()->after('role'); // VIP, Staff, Corporate, etc.
            $table->json('custom_limits')->nullable()->after('tags');
            $table->boolean('pep_flag')->default(false)->after('custom_limits');
            $table->boolean('sanctions_flag')->default(false)->after('pep_flag');
            $table->boolean('tax_flag')->default(false)->after('sanctions_flag');
            
            // Status History
            $table->timestamp('status_changed_at')->nullable()->after('status');
            $table->string('status_change_reason')->nullable()->after('status_changed_at');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'customer_id', 'risk_score', 'behavior_score', 'risk_category',
                'mfa_enrolled', 'device_lock_enabled', 'geo_restriction_enabled',
                'time_restriction_enabled', 'tags', 'custom_limits', 'pep_flag',
                'sanctions_flag', 'tax_flag', 'status_changed_at', 'status_change_reason'
            ]);
        });
    }
};
