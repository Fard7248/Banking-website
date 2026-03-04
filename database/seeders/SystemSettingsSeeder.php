<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\SystemSetting;

class SystemSettingsSeeder extends Seeder
{
    public function run(): void
    {
        $defaults = [
            // ── General ──────────────────────────────────────────────────
            ['key' => 'app_name',          'value' => 'Bharat Banking',  'group' => 'general',  'type' => 'string',  'label' => 'Application Name',        'description' => 'Displayed name of the platform.'],
            ['key' => 'app_support_email', 'value' => 'support@bharatbanking.in', 'group' => 'general', 'type' => 'string', 'label' => 'Support Email', 'description' => 'Help-desk email address.'],
            ['key' => 'app_support_phone', 'value' => '1800-000-0000',   'group' => 'general',  'type' => 'string',  'label' => 'Support Phone',           'description' => 'Toll-free customer support number.'],
            ['key' => 'app_timezone',      'value' => 'Asia/Kolkata',    'group' => 'general',  'type' => 'string',  'label' => 'Time Zone',               'description' => 'Server time zone for display.'],

            // ── Authentication ────────────────────────────────────────────
            ['key' => 'auth_login_limit',     'value' => '5',     'group' => 'auth', 'type' => 'integer', 'label' => 'Max Login Attempts',       'description' => 'Consecutive failed logins before lockout.'],
            ['key' => 'auth_lock_duration',   'value' => '30',    'group' => 'auth', 'type' => 'integer', 'label' => 'Lockout Duration (mins)',   'description' => 'How long account is locked after too many failures.'],
            ['key' => 'auth_pwd_min_length',  'value' => '8',     'group' => 'auth', 'type' => 'integer', 'label' => 'Minimum Password Length',  'description' => 'Minimum characters required for a new password.'],
            ['key' => 'auth_pwd_complexity',  'value' => 'true',  'group' => 'auth', 'type' => 'boolean', 'label' => 'Password Complexity',       'description' => 'Require uppercase, lowercase, number, and symbol.'],
            ['key' => 'auth_single_session',  'value' => 'false', 'group' => 'auth', 'type' => 'boolean', 'label' => 'Single Session Enforcement','description' => 'Log out other devices when a new session starts.'],
            ['key' => 'auth_2fa_required',    'value' => 'false', 'group' => 'auth', 'type' => 'boolean', 'label' => '2FA Required for All',      'description' => 'Force two-factor authentication for every login.'],

            // ── Admin Security ────────────────────────────────────────────
            ['key' => 'admin_ip_whitelist',        'value' => '',      'group' => 'admin', 'type' => 'string',  'label' => 'Admin IP Whitelist',        'description' => 'Comma-separated IPs allowed to access the admin panel. Empty = allow all.'],
            ['key' => 'admin_dual_approval',       'value' => 'true',  'group' => 'admin', 'type' => 'boolean', 'label' => 'Dual Approval (Maker-Checker)','description' => 'Require a second admin to approve sensitive changes.'],
            ['key' => 'admin_session_timeout',     'value' => '60',    'group' => 'admin', 'type' => 'integer', 'label' => 'Session Timeout (mins)',     'description' => 'Admin session auto-expires after inactivity.'],
            ['key' => 'admin_audit_every_action',  'value' => 'true',  'group' => 'admin', 'type' => 'boolean', 'label' => 'Audit Every Admin Action',   'description' => 'Log every admin route access and mutation.'],

            // ── Zero-Trust Controls ───────────────────────────────────────
            ['key' => 'zero_trust_device_lock',    'value' => 'false', 'group' => 'zero_trust', 'type' => 'boolean', 'label' => 'Device Lock',            'description' => 'Bind user accounts to registered device IDs.'],
            ['key' => 'zero_trust_geo_restrict',   'value' => 'false', 'group' => 'zero_trust', 'type' => 'boolean', 'label' => 'Geo Restriction',        'description' => 'Block logins from unrecognised locations.'],
            ['key' => 'zero_trust_time_restrict',  'value' => 'false', 'group' => 'zero_trust', 'type' => 'boolean', 'label' => 'Time Restriction',       'description' => 'Restrict logins outside business hours.'],
            ['key' => 'zero_trust_risk_threshold', 'value' => '70',    'group' => 'zero_trust', 'type' => 'integer', 'label' => 'Risk Score Threshold',   'description' => 'Auto-flag users with risk score above this value.'],

            // ── Registration Charges ──────────────────────────────────────
            ['key' => 'reg_retailer_charge',    'value' => '500',  'group' => 'registration_charges', 'type' => 'integer', 'label' => 'Retailer ID Activation Charge (₹)',    'description' => 'One-time fee charged when a retailer registers.'],
            ['key' => 'reg_distributor_charge', 'value' => '1000', 'group' => 'registration_charges', 'type' => 'integer', 'label' => 'Distributor ID Activation Charge (₹)', 'description' => 'One-time fee charged when a distributor registers.'],

            // ── Payment Gateway ───────────────────────────────────────────
            ['key' => 'bharatpay_user_token',       'value' => env('BHARATPAY_USER_TOKEN', ''),                                     'group' => 'payment_gateway', 'type' => 'string', 'label' => 'BharatPay User Token',       'description' => 'API token for BharatPay payment gateway.'],
            ['key' => 'bharatpay_create_order_url', 'value' => env('BHARATPAY_CREATE_ORDER_URL', 'https://newpay.bharatpay.online/api/create-order'),        'group' => 'payment_gateway', 'type' => 'string', 'label' => 'BharatPay Create Order URL', 'description' => 'Endpoint to create a BharatPay payment order.'],
            ['key' => 'bharatpay_check_status_url', 'value' => env('BHARATPAY_CHECK_STATUS_URL', 'https://newpay.bharatpay.online/api/check-order-status'),  'group' => 'payment_gateway', 'type' => 'string', 'label' => 'BharatPay Check Status URL', 'description' => 'Endpoint to check BharatPay order status.'],
            ['key' => 'bharatpay_sandbox_mode',     'value' => 'false',                                                              'group' => 'payment_gateway', 'type' => 'string', 'label' => 'BharatPay Sandbox Mode',     'description' => 'Enable to use test credentials.'],
        ];

        foreach ($defaults as $d) {
            SystemSetting::updateOrCreate(
                ['key' => $d['key']],
                $d
            );
        }

        $this->command->info('✅ SystemSettings seeded: ' . count($defaults) . ' settings ensured.');
    }
}
