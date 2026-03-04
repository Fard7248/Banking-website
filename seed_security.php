<?php

use App\Models\SystemSetting;

$settings = [
    // Authentication Policy
    [
        'key' => 'auth_mfa_enforcement',
        'value' => 'disabled',
        'group' => 'auth',
        'type' => 'select',
        'label' => 'MFA Enforcement Policy',
        'description' => 'Global rule for Multi-Factor Authentication requirements across all administrative accounts.'
    ],
    [
        'key' => 'auth_session_timeout',
        'value' => '60',
        'group' => 'auth',
        'type' => 'integer',
        'label' => 'Session Inactivity Timeout',
        'description' => 'Duration in minutes before an idle administrative session is automatically terminated.'
    ],
    [
        'key' => 'auth_password_rotation',
        'value' => '90',
        'group' => 'auth',
        'type' => 'integer',
        'label' => 'Password Rotation Cycle',
        'description' => 'Mandatory password change interval (in days) for all high-privilege accounts.'
    ],

    // Admin Security
    [
        'key' => 'admin_ip_whitelist',
        'value' => '',
        'group' => 'admin',
        'type' => 'string',
        'label' => 'Static IP Whitelisting',
        'description' => 'Comma-separated list of IPv4/IPv6 addresses allowed to access the admin portal.'
    ],
    [
        'key' => 'admin_login_alerts',
        'value' => 'true',
        'group' => 'admin',
        'type' => 'boolean',
        'label' => 'Instant Login Notifications',
        'description' => 'Broadcast real-time security alerts to system owners upon successful admin login.'
    ],
    [
        'key' => 'admin_root_access',
        'value' => 'false',
        'group' => 'admin',
        'type' => 'boolean',
        'label' => 'Root File System Access',
        'description' => 'Enable or disable direct file manipulation capabilities through the admin interface.'
    ],

    // Zero-Trust Controls
    [
        'key' => 'zero_trust_device_binding',
        'value' => 'true',
        'group' => 'zero_trust',
        'type' => 'boolean',
        'label' => 'Mandatory Device Fingerprinting',
        'description' => 'Require advanced hardware-level device identification for every session.'
    ],
    [
        'key' => 'zero_trust_encryption_rotation',
        'value' => 'monthly',
        'group' => 'zero_trust',
        'type' => 'select',
        'label' => 'AES-256 Key Rotation',
        'description' => 'Frequency of automatic deep-level encryption key transformation.'
    ],
    [
        'key' => 'zero_trust_geographic_fencing',
        'value' => 'IN',
        'group' => 'zero_trust',
        'type' => 'string',
        'label' => 'Geographic Access Lockdown',
        'description' => 'Restrict platform availability to specific country codes (ISO 3166-1).'
    ]
];

foreach ($settings as $s) {
    SystemSetting::updateOrCreate(['key' => $s['key']], $s);
}

echo "Security settings successfully seeded.\n";
