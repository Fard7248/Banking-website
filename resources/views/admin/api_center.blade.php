@extends('layouts.dashboard')

@section('content')
<div class="page-header" style="margin-bottom: 30px;">
    <h1 style="font-size: 28px; font-weight: 800; color: #002B49;">API Control Center</h1>
    <p style="color: #64748B; font-weight: 500; font-size: 14px;">Manage your gateway configurations and security tokens</p>
</div>

@php
    $whatsapp = isset($apis['whatsapp']) ? $apis['whatsapp']->first() : null;
    $sms      = isset($apis['sms'])      ? $apis['sms']->first()      : null;
    $bank     = isset($apis['bank'])     ? $apis['bank']->first()     : null;
    $nsdl     = isset($apis['nsdl_payment_bank']) ? $apis['nsdl_payment_bank']->first() : null;

    // BharatPay settings from system_settings
    $bpToken     = \App\Models\SystemSetting::get('bharatpay_user_token', '');
    $bpCreateUrl = \App\Models\SystemSetting::get('bharatpay_create_order_url', 'https://bharatpay.co.in/api/create-order');
    $bpStatusUrl = \App\Models\SystemSetting::get('bharatpay_check_status_url', 'https://bharatpay.co.in/api/check-order-status');
    $bpSandbox   = \App\Models\SystemSetting::get('bharatpay_sandbox_mode', 'false');
@endphp

@if(session('success'))
    <div style="background:#D1FAE5;border:1px solid #A7F3D0;color:#065F46;padding:14px 20px;border-radius:12px;margin-bottom:20px;font-weight:600;font-size:14px;">
        ✅ {{ session('success') }}
    </div>
@endif
@if(session('error'))
    <div style="background:#FEE2E2;border:1px solid #FECACA;color:#991B1B;padding:14px 20px;border-radius:12px;margin-bottom:20px;font-weight:600;font-size:14px;">
        ❌ {{ session('error') }}
    </div>
@endif

<div class="content-card" style="background: white; border-radius: 24px; padding: 0; box-shadow: var(--card-shadow); overflow: hidden;">

    <!-- Tab Bar -->
    <div style="display: flex; background: #F8FAFC; border-bottom: 1px solid #F1F5F9; padding: 0 30px; flex-wrap: wrap;">
        <button class="api-tab active" onclick="showTab('whatsapp', event)">WhatsApp API</button>
        <button class="api-tab"        onclick="showTab('sms', event)">SMS API</button>
        <button class="api-tab"        onclick="showTab('pg', event)">💳 Payment Gateway</button>
        <button class="api-tab"        onclick="showTab('bank', event)">🏦 Bank APIs</button>
        <button class="api-tab"        onclick="showTab('smtp', event)">📧 SMTP Settings</button>
        <button class="api-tab"        onclick="showTab('manual_payment', event)">📝 Manual Payment</button>
    </div>

    <div style="padding: 40px;">

        {{-- ===================== WhatsApp / SMS / Bank (shared form → admin.api.update) ===================== --}}
        <form action="{{ route('admin.api.update') }}" method="POST" id="api-form">
            @csrf

            {{-- WhatsApp --}}
            <div id="whatsapp" class="tab-content active">
                <input type="hidden" id="api-type" name="type" value="whatsapp">
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 30px;">
                    <div class="form-group">
                        <label>WhatsApp Provider</label>
                        <select name="provider" class="form-control">
                            <option value="verify_dc"  {{ ($whatsapp->provider ?? '') == 'verify_dc'  ? 'selected' : '' }}>Verify-DC (Whatscape)</option>
                            <option value="enterprise" {{ ($whatsapp->provider ?? '') == 'enterprise' ? 'selected' : '' }}>Bharat Enterprise Hub</option>
                            <option value="twilio"     {{ ($whatsapp->provider ?? '') == 'twilio'     ? 'selected' : '' }}>Twilio Business</option>
                            <option value="gupshup"    {{ ($whatsapp->provider ?? '') == 'gupshup'    ? 'selected' : '' }}>Gupshup Pro</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>API Key / Instance ID</label>
                        <input type="password" name="credentials[api_key]" class="form-control"
                            value="{{ $whatsapp->credentials['api_key'] ?? '' }}"
                            placeholder="Enter WhatsApp API key">
                    </div>
                    <div class="form-group">
                        <label>Webhook Callback URL</label>
                        <input type="text" name="webhook_url" class="form-control"
                            value="{{ $whatsapp->webhook_url ?? '' }}"
                            placeholder="https://your-domain.com/wa/callback">
                    </div>
                    <div class="form-group">
                        <label>Service Mode</label>
                        <div style="display:flex;align-items:center;gap:12px;margin-top:10px;">
                            <label class="switch">
                                <input type="checkbox" name="is_active" value="1"
                                    {{ ($whatsapp->is_active ?? true) ? 'checked' : '' }}>
                                <span class="slider"></span>
                            </label>
                            <span style="font-weight:700;font-size:13px;color:{{ ($whatsapp->is_active ?? true) ? '#10B981' : '#EF4444' }};">
                                {{ ($whatsapp->is_active ?? true) ? 'OPERATIONAL' : 'DISABLED' }}
                            </span>
                        </div>
                    </div>
                </div>
            </div>

            {{-- SMS --}}
            <div id="sms" class="tab-content">
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 30px;">
                    <div class="form-group">
                        <label>SMS Provider</label>
                        <select name="provider" class="form-control">
                            <option value="msg91"      {{ ($sms->provider ?? '') == 'msg91'      ? 'selected' : '' }}>MSG91 (Enterprise)</option>
                            <option value="textlocal"  {{ ($sms->provider ?? '') == 'textlocal'  ? 'selected' : '' }}>Textlocal (Premium)</option>
                            <option value="2factor"    {{ ($sms->provider ?? '') == '2factor'    ? 'selected' : '' }}>2Factor (OTP Special)</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Auth Key</label>
                        <input type="password" name="credentials[auth_key]" class="form-control"
                            value="{{ $sms->credentials['auth_key'] ?? '' }}"
                            placeholder="Enter SMS Auth Key">
                    </div>
                    <div class="form-group">
                        <label>Sender ID</label>
                        <input type="text" name="credentials[sender_id]" class="form-control"
                            value="{{ $sms->credentials['sender_id'] ?? '' }}"
                            placeholder="e.g. BHARAT">
                    </div>
                    <div class="form-group">
                        <label>Route</label>
                        <input type="text" name="credentials[route]" class="form-control"
                            value="{{ $sms->credentials['route'] ?? '4' }}"
                            placeholder="4 for transactional">
                    </div>
                </div>
            </div>

            {{-- Bank APIs (Merged) --}}
            <div id="bank" class="tab-content">
                <div style="margin-bottom: 30px; border-bottom: 2px solid #F1F5F9; display: flex; gap: 25px;">
                    <button type="button" onclick="switchBankSubTab('standard')" id="btn-bank-std" 
                       style="background:none; border:none; font-weight: 800; color: #002B49; border-bottom: 3px solid #002B49; padding: 0 5px 15px; cursor:pointer; font-size:14px;">
                        Payout & Verification APIs
                    </button>
                    <button type="button" onclick="switchBankSubTab('nsdl')" id="btn-bank-nsdl"
                       style="background:none; border:none; font-weight: 800; color: #94A3B8; padding: 0 5px 15px; cursor:pointer; font-size:14px;">
                        NSDL Account Opening
                    </button>
                </div>

                <div id="bank-std-content">
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 30px;">
                        <div class="form-group">
                            <label>Banking Aggregator</label>
                            <select name="provider" class="form-control" id="bank-std-provider">
                                <option value="icici"    {{ ($bank->provider ?? '') == 'icici'    ? 'selected' : '' }}>ICICI CIB (Direct)</option>
                                <option value="setu"     {{ ($bank->provider ?? '') == 'setu'     ? 'selected' : '' }}>Setu (Neo-Banking)</option>
                                <option value="decentro" {{ ($bank->provider ?? '') == 'decentro' ? 'selected' : '' }}>Decentro (Unified)</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Client ID</label>
                            <input type="text" name="credentials[client_id]" class="form-control"
                                value="{{ $bank->credentials['client_id'] ?? '' }}">
                        </div>
                        <div class="form-group">
                            <label>Client Secret</label>
                            <input type="password" name="credentials[client_secret]" class="form-control"
                                value="{{ $bank->credentials['client_secret'] ?? '' }}">
                        </div>
                        <div class="form-group">
                            <label>Production Mode</label>
                            <div style="display:flex;align-items:center;gap:12px;margin-top:10px;">
                                <label class="switch">
                                    <input type="checkbox" name="is_active" value="1"
                                        {{ ($bank->is_active ?? false) ? 'checked' : '' }}>
                                    <span class="slider"></span>
                                </label>
                                <span style="font-weight:700;font-size:13px;color:{{ ($bank->is_active ?? false) ? '#10B981' : '#F59E0B' }};">
                                    {{ ($bank->is_active ?? false) ? 'PRODUCTION' : 'SANDBOX' }}
                                </span>
                            </div>
                        </div>
                    </div>
                </div>

                <div id="bank-nsdl-content" style="display:none;">
                    <div style="background:linear-gradient(135deg,#002B49,#004B7A);border-radius:16px;padding:24px 30px;margin-bottom:30px;display:flex;align-items:center;justify-content:space-between;gap:16px;">
                        <div>
                            <div style="font-size:18px;font-weight:800;color:#fff;display:flex;align-items:center;gap:12px;">
                                <span style="background:white;color:#002B49;padding:4px 10px;border-radius:6px;font-size:11px;font-weight:900;">NSDL</span>
                                Payments Bank Integration
                            </div>
                        </div>
                    </div>

                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 30px;">
                        <input type="hidden" name="provider" value="nsdl_direct" id="nsdl-provider-val" disabled>
                        <div class="form-group">
                        <label>Merchant Code</label>
                        <input type="text" name="credentials[merchant_code]" class="form-control nsdl-field"
                            value="{{ $nsdl->credentials['merchant_code'] ?? '' }}"
                            placeholder="Enter Merchant Code (e.g. IMBPY...)">
                    </div>
                    <div class="form-group">
                        <label>Base API URL</label>
                        <input type="text" name="credentials[base_url]" class="form-control nsdl-field"
                            value="{{ $nsdl->credentials['base_url'] ?? 'https://imbx.in' }}"
                            placeholder="https://imbx.in">
                        </div>
                        <div class="form-group">
                            <label>X-Client-ID</label>
                            <input type="text" name="credentials[client_id]" class="form-control nsdl-field"
                                value="{{ $nsdl->credentials['client_id'] ?? '' }}"
                                placeholder="Enter Client ID">
                        </div>
                        <div class="form-group">
                            <label>X-Client-Secret</label>
                            <input type="password" name="credentials[client_secret]" class="form-control nsdl-field"
                                value="{{ $nsdl->credentials['client_secret'] ?? '' }}"
                                placeholder="Enter Client Secret">
                        </div>
                        <div class="form-group">
                            <label>Status</label>
                            <div style="display:flex;align-items:center;gap:12px;margin-top:10px;">
                                <label class="switch">
                                    <input type="checkbox" name="is_active" value="1" class="nsdl-field"
                                        {{ ($nsdl->is_active ?? false) ? 'checked' : '' }}>
                                    <span class="slider"></span>
                                </label>
                                <span style="font-weight:700;font-size:13px;color:{{ ($nsdl->is_active ?? false) ? '#10B981' : '#EF4444' }};">
                                    {{ ($nsdl->is_active ?? false) ? 'ACTIVE' : 'INACTIVE' }}
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Save button for WhatsApp / SMS / Bank --}}
            <div id="std-footer" style="margin-top:40px;padding-top:30px;border-top:1px solid #F1F5F9;display:flex;gap:15px;align-items:center;flex-wrap:wrap;">
                <button type="submit"
                    style="background:#002B49;color:white;border:none;padding:12px 30px;border-radius:12px;font-weight:700;cursor:pointer;box-shadow:0 10px 20px rgba(0,43,73,0.1);">
                    Save Configuration
                </button>
                <div id="test-controls" style="display: flex; align-items: center; gap: 15px;">
                    <div id="test-phone-wrapper" style="display:none; align-items: center; gap: 8px;">
                        <input type="text" id="test-phone" placeholder="91XXXXXXXXXX" 
                            style="padding: 10px 14px; border-radius: 12px; border: 2px solid #E2E8F0; font-size: 13px; width: 140px; font-weight: 600;">
                    </div>
                    <button type="button" id="wa-test-btn" onclick="testApi('whatsapp')"
                        style="background:#F1F5F9;color:#002B49;border:2px solid #E2E8F0;padding:11px 24px;border-radius:12px;font-weight:700;cursor:pointer;font-size:13px;display:none;">
                        🟢 Test WhatsApp
                    </button>
                    <button type="button" id="sms-test-btn" onclick="testApi('sms')"
                        style="background:#F1F5F9;color:#002B49;border:2px solid #E2E8F0;padding:11px 24px;border-radius:12px;font-weight:700;cursor:pointer;font-size:13px;display:none;">
                        💬 Test SMS
                    </button>
                    <button type="button" id="nsdl-test-btn" onclick="testNsdlApi()"
                        style="background:#F1F5F9;color:#002B49;border:2px solid #E2E8F0;padding:11px 24px;border-radius:12px;font-weight:700;cursor:pointer;font-size:13px;display:none;">
                        🏦 Test NSDL
                    </button>
                    <span id="api-test-result" style="font-size:13px;font-weight:600;display:none;"></span>
                </div>
            </div>
        </form>

        {{-- ===================== Payment Gateway Tab ===================== --}}
        <form action="{{ route('admin.api.bharatpay.save') }}" method="POST" id="bharatpay-form">
            @csrf
            <div id="pg" class="tab-content">

                {{-- Header Banner --}}
                <div style="background:linear-gradient(135deg,#1a1a2e,#16213e);border-radius:16px;padding:24px 30px;margin-bottom:30px;display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:16px;">
                    <div>
                        <div style="font-size:22px;font-weight:800;color:#fff;display:flex;align-items:center;gap:12px;">
                            <span style="background:#FF6B35;padding:6px 16px;border-radius:8px;font-size:13px;font-weight:800;letter-spacing:1px;">PAYMENT GATEWAY</span>
                            Registration Fee Collection
                        </div>
                        <div style="color:rgba(255,255,255,0.55);font-size:13px;margin-top:6px;">Configure your active payment gateway provider</div>
                    </div>
                </div>

                {{-- Active Gateway Selector --}}
                @php
                    $primaryGateway = \App\Models\SystemSetting::get('primary_payment_gateway', 'bharatpay');
                    $bpToken        = \App\Models\SystemSetting::get('bharatpay_user_token', '');
                    $bpBaseUrl      = \App\Models\SystemSetting::get('bharatpay_base_url', 'https://bharatpay.online');
                    
                    $abpToken       = \App\Models\SystemSetting::get('advance_bharat_pay_user_token', '');
                    $abpBaseUrl     = \App\Models\SystemSetting::get('advance_bharat_pay_base_url', 'https://bharatpay.online');
                @endphp
                <div style="margin-bottom:30px; background:#F8FAFC; border:1px solid #E2E8F0; padding:20px; border-radius:14px;">
                    <label style="display:block; font-weight:800; color:#002B49; margin-bottom:12px; font-size:15px;">🔗 Select Active Payment Gateway</label>
                    <select name="primary_payment_gateway" class="form-control" style="max-width:300px; font-weight:600;" onchange="toggleGatewayViews(this.value)">
                        <option value="bharatpay" {{ $primaryGateway === 'bharatpay' ? 'selected' : '' }}>BharatPay</option>
                        <option value="advance_bharat_pay" {{ $primaryGateway === 'advance_bharat_pay' ? 'selected' : '' }}>Advance Bharat Pay</option>
                        <option value="manual_payment" {{ $primaryGateway === 'manual_payment' ? 'selected' : '' }}>Manual Payment (QR)</option>
                    </select>
                    <p style="font-size:12px; color:#64748B; margin-top:8px;">The system will use the credentials of the selected active gateway during user registration.</p>
                </div>

                {{-- BharatPay Configuration --}}
                <div id="pg-bharatpay-section" style="display: {{ $primaryGateway === 'bharatpay' ? 'block' : 'none' }};">
                    <h3 style="font-size:16px; font-weight:700; color:#002B49; margin-bottom:15px; border-bottom:2px solid #F1F5F9; padding-bottom:10px;">BharatPay Configuration</h3>
                    <div style="display:grid;grid-template-columns:1fr 1fr;gap:24px;">
                        
                        {{-- User Token --}}
                        <div class="form-group" style="grid-column:1/-1;">
                            <label>🔑 BharatPay User Token</label>
                            <div style="position:relative;">
                                <input type="password" name="bharatpay_user_token" id="bp_token"
                                    class="form-control" style="padding-right:52px;font-family:monospace;"
                                    value="{{ $bpToken }}" placeholder="Paste your BharatPay User Token here">
                                <button type="button" onclick="toggleVis('bp_token')"
                                    style="position:absolute;right:14px;top:50%;transform:translateY(-50%);background:none;border:none;cursor:pointer;font-size:18px;line-height:1;">👁</button>
                            </div>
                        </div>

                        {{-- Base URL --}}
                        <div class="form-group" style="grid-column:1/-1;">
                            <label>🌐 Gateway Base URL</label>
                            <input type="text" name="bharatpay_base_url" id="bp_base_url" class="form-control"
                                value="{{ $bpBaseUrl }}" placeholder="https://bharatpay.online">
                            <p style="font-size:11px;color:#94A3B8;margin-top:5px;">Default: https://bharatpay.online</p>
                        </div>
                    </div>
                    <div style="margin-top:15px;">
                        <button type="button" onclick="testGateway('bharatpay', 'bp_base_url', 'bp_token', 'bp-test-result')"
                            style="background:#F1F5F9;color:#002B49;border:2px solid #E2E8F0;padding:10px 20px;border-radius:10px;font-weight:700;cursor:pointer;font-size:13px;">
                            🔌 Test BharatPay Connection
                        </button>
                        <span id="bp-test-result" style="font-size:13px;font-weight:600;margin-left:15px;display:none;"></span>
                    </div>
                </div>

                {{-- Advance Bharat Pay Configuration --}}
                <div id="pg-advance-bharat-pay-section" style="display: {{ $primaryGateway === 'advance_bharat_pay' ? 'block' : 'none' }};">
                    <h3 style="font-size:16px; font-weight:700; color:#002B49; margin-bottom:15px; border-bottom:2px solid #F1F5F9; padding-bottom:10px;">Advance Bharat Pay Configuration</h3>
                    <div style="display:grid;grid-template-columns:1fr 1fr;gap:24px;">
                        
                        {{-- User Token --}}
                        <div class="form-group" style="grid-column:1/-1;">
                            <label>🔑 Advance Bharat Pay User Token</label>
                            <div style="position:relative;">
                                <input type="password" name="advance_bharat_pay_user_token" id="abp_token"
                                    class="form-control" style="padding-right:52px;font-family:monospace;"
                                    value="{{ $abpToken }}" placeholder="Paste your Advance Bharat Pay User Token here">
                                <button type="button" onclick="toggleVis('abp_token')"
                                    style="position:absolute;right:14px;top:50%;transform:translateY(-50%);background:none;border:none;cursor:pointer;font-size:18px;line-height:1;">👁</button>
                            </div>
                        </div>

                        {{-- Base URL --}}
                        <div class="form-group" style="grid-column:1/-1;">
                            <label>🌐 Gateway Base URL</label>
                            <input type="text" name="advance_bharat_pay_base_url" id="abp_base_url" class="form-control"
                                value="{{ $abpBaseUrl }}" placeholder="https://bharatpay.online">
                            <p style="font-size:11px;color:#94A3B8;margin-top:5px;">Default: https://bharatpay.online</p>
                        </div>
                    </div>
                    <div style="margin-top:15px;">
                        <button type="button" onclick="testGateway('advance_bharat_pay', 'abp_base_url', 'abp_token', 'abp-test-result')"
                            style="background:#F1F5F9;color:#002B49;border:2px solid #E2E8F0;padding:10px 20px;border-radius:10px;font-weight:700;cursor:pointer;font-size:13px;">
                            🔌 Test Advance Bharat Pay Connection
                        </button>
                        <span id="abp-test-result" style="font-size:13px;font-weight:600;margin-left:15px;display:none;"></span>
                    </div>
                </div>

                {{-- Manual Payment Configuration --}}
                <div id="pg-manual-payment-section" style="display: {{ $primaryGateway === 'manual_payment' ? 'block' : 'none' }};">
                    <h3 style="font-size:16px; font-weight:700; color:#002B49; margin-bottom:15px; border-bottom:2px solid #F1F5F9; padding-bottom:10px;">Manual Payment Settings</h3>
                    <div style="display:grid;grid-template-columns:1fr 1fr;gap:24px;">
                        
                        {{-- UPI ID --}}
                        <div class="form-group">
                            <label>🏦 Business UPI ID (VPA)</label>
                            <input type="text" name="manual_payment_upi_id"
                                class="form-control"
                                value="{{ \App\Models\SystemSetting::get('manual_payment_upi_id', '') }}" 
                                placeholder="e.g. bharatbank@upi">
                        </div>

                        {{-- QR Name --}}
                        <div class="form-group">
                            <label>🏷️ QR Display Name</label>
                            <input type="text" name="manual_payment_qr_name" class="form-control"
                                value="{{ \App\Models\SystemSetting::get('manual_payment_qr_name', 'Bharat Banking') }}" 
                                placeholder="e.g. Bharat Banking Solutions">
                        </div>
                    </div>
                </div>
                <div style="margin-top:30px; display:grid;grid-template-columns:1fr 1fr;gap:24px;">
                    {{-- Callback URL (read-only, full width) --}}
                    <div class="form-group" style="grid-column:1/-1;">
                        <label>📌 Payment Callback URL
                            <span style="color:#16A34A;font-weight:500;">(Add this to your Gateway's Merchant Dashboard)</span>
                        </label>
                        <div style="position:relative;">
                            <input type="text" class="form-control" readonly
                                value="{{ route('register.payment.callback') }}"
                                style="background:#F0FDF4;border-color:#86EFAC;color:#166534;cursor:default;font-family:monospace;font-size:13px;padding-right:110px;">
                            <button type="button" onclick="copyToClip(this, '{{ route('register.payment.callback') }}')"
                                style="position:absolute;right:10px;top:50%;transform:translateY(-50%);background:#16A34A;color:white;border:none;border-radius:8px;padding:7px 16px;font-size:12px;font-weight:700;cursor:pointer;">
                                📋 Copy
                            </button>
                        </div>
                    </div>
                </div>

                {{-- Action Bar --}}
                <div style="margin-top:30px;padding-top:24px;border-top:1px solid #F1F5F9;display:flex;gap:14px;align-items:center;flex-wrap:wrap;">
                    <button type="submit"
                        style="background:#002B49;color:white;border:none;padding:13px 32px;border-radius:12px;font-weight:700;cursor:pointer;font-size:14px;box-shadow:0 10px 20px rgba(0,43,73,0.15);">
                        💾 Save Gateway Configuration
                    </button>
                </div>

            </div>
        </form>

        {{-- ===================== SMTP Settings (separate form → admin.api.smtp.save) ===================== --}}
        <form action="{{ route('admin.api.smtp.save') }}" method="POST" id="smtp-form">
            @csrf
            @php
                $smtpHost = \App\Models\SystemSetting::get('mail_host', '');
                $smtpPort = \App\Models\SystemSetting::get('mail_port', '587');
                $smtpUser = \App\Models\SystemSetting::get('mail_username', '');
                $smtpPass = \App\Models\SystemSetting::get('mail_password', '');
                $smtpEnc  = \App\Models\SystemSetting::get('mail_encryption', 'tls');
                $mailFrom = \App\Models\SystemSetting::get('mail_from_address', '');
                $mailName = \App\Models\SystemSetting::get('mail_from_name', config('app.name'));
            @endphp
            <div id="smtp" class="tab-content">
                <div style="background:linear-gradient(135deg,#1e293b,#0f172a);border-radius:16px;padding:24px 30px;margin-bottom:30px;display:flex;align-items:center;justify-content:space-between;gap:16px;">
                    <div>
                        <div style="font-size:22px;font-weight:800;color:#fff;display:flex;align-items:center;gap:12px;">
                            <span style="background:#2563EB;padding:6px 16px;border-radius:8px;font-size:13px;font-weight:800;letter-spacing:1px;">SMTP</span>
                            Mail Server Configuration
                        </div>
                        <div style="color:rgba(255,255,255,0.55);font-size:13px;margin-top:6px;">Configure your email settings for system notifications and alerts</div>
                    </div>
                </div>

                <div style="display:grid;grid-template-columns:1fr 1fr;gap:24px;">
                    <div class="form-group">
                        <label>SMTP Host</label>
                        <input type="text" name="mail_host" class="form-control" value="{{ $smtpHost }}" placeholder="smtp.gmail.com">
                        <small style="color: #64748B; font-size: 11px; margin-top: 4px; display: block;">e.g., smtp.gmail.com or mail.yourdomain.com</small>
                    </div>
                    <div class="form-group">
                        <label>SMTP Port</label>
                        <input type="text" name="mail_port" class="form-control" value="{{ $smtpPort }}" placeholder="587">
                        <small style="color: #64748B; font-size: 11px; margin-top: 4px; display: block;">Usually 587 (TLS) or 465 (SSL)</small>
                    </div>
                    <div class="form-group">
                        <label>SMTP Username</label>
                        <input type="text" name="mail_username" class="form-control" value="{{ $smtpUser }}" placeholder="your-email@example.com">
                        <small style="color: #64748B; font-size: 11px; margin-top: 4px; display: block;">Email address used for authentication</small>
                    </div>
                    <div class="form-group">
                        <label>SMTP Password</label>
                        <input type="password" name="mail_password" class="form-control" value="{{ $smtpPass }}" placeholder="Enter password">
                        <small style="color: #64748B; font-size: 11px; margin-top: 4px; display: block;">Use App Password for Gmail/Outlook</small>
                    </div>
                    <div class="form-group">
                        <label>Encryption</label>
                        <select name="mail_encryption" class="form-control">
                            <option value="tls" {{ $smtpEnc == 'tls' ? 'selected' : '' }}>TLS</option>
                            <option value="ssl" {{ $smtpEnc == 'ssl' ? 'selected' : '' }}>SSL</option>
                            <option value="none" {{ $smtpEnc == 'none' ? 'selected' : '' }}>None</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>From Email Address</label>
                        <input type="email" name="mail_from_address" class="form-control" value="{{ $mailFrom }}" placeholder="noreply@bharatbanking.in">
                        <small style="color: #2563EB; font-size: 11px; margin-top: 4px; display: block; font-weight: 600;">⚠️ Must match SMTP Username for most providers.</small>
                    </div>
                    <div class="form-group" style="grid-column: 1 / -1;">
                        <label>From Name</label>
                        <input type="text" name="mail_from_name" class="form-control" value="{{ $mailName }}" placeholder="Bharat Banking Support">
                    </div>
                </div>

                <div style="margin-top:30px;padding-top:24px;border-top:1px solid #F1F5F9;display:flex;gap:14px;align-items:center;flex-wrap:wrap;">
                    <button type="submit"
                        style="background:#002B49;color:white;border:none;padding:13px 32px;border-radius:12px;font-weight:700;cursor:pointer;font-size:14px;box-shadow:0 10px 20px rgba(0,43,73,0.15);">
                        💾 Save SMTP Config
                    </button>
                    <button type="button" onclick="testSmtp()" id="smtp-test-btn"
                        style="background:#F1F5F9;color:#002B49;border:2px solid #E2E8F0;padding:13px 28px;border-radius:12px;font-weight:700;cursor:pointer;font-size:14px;transition:all 0.2s;">
                        � Send Test Email
                    </button>
                    <span id="smtp-test-result" style="font-size:13px;font-weight:600;display:none;"></span>
                </div>
            </div>
        </form>
        
        {{-- ===================== Manual Payment Settings ===================== --}}
        <div id="manual_payment" class="tab-content" style="display: none;">
            <form action="{{ route('admin.api.manual.save') }}" method="POST">
                @csrf
                <div style="background:linear-gradient(135deg,#5B21B6,#7C3AED);border-radius:16px;padding:24px 30px;margin-bottom:30px;display:flex;align-items:center;justify-content:space-between;gap:16px;">
                    <div>
                        <div style="font-size:22px;font-weight:800;color:#fff;display:flex;align-items:center;gap:12px;">
                            <span style="background:#EDE9FE;color:#5B21B6;padding:6px 16px;border-radius:8px;font-size:13px;font-weight:800;letter-spacing:1px;">MANUAL QR</span>
                            Static UPI Payment Settings
                        </div>
                        <div style="color:rgba(255,255,255,0.75);font-size:13px;margin-top:6px;">Set your business UPI ID and QR Display Name for manual top-ups</div>
                    </div>
                </div>

                <div style="display:grid;grid-template-columns:1fr 1fr;gap:24px;">
                    <div class="form-group">
                        <label>Enable Manual Payment</label>
                        <div style="display:flex;align-items:center;gap:12px;margin-top:10px;">
                            <label class="switch">
                                <input type="checkbox" name="manual_payment_is_enabled" value="1" 
                                    {{ \App\Models\SystemSetting::get('manual_payment_is_enabled', 'true') === 'true' ? 'checked' : '' }}>
                                <span class="slider"></span>
                            </label>
                            <span style="font-weight:700;font-size:13px;color:{{ \App\Models\SystemSetting::get('manual_payment_is_enabled', 'true') === 'true' ? '#10B981' : '#EF4444' }};">
                                {{ \App\Models\SystemSetting::get('manual_payment_is_enabled', 'true') === 'true' ? 'ACTIVE' : 'DISABLED' }}
                            </span>
                        </div>
                    </div>
                    <div class="form-group">
                        <label>UPI ID (VPA)</label>
                        <input type="text" name="manual_payment_upi_id" class="form-control" 
                            value="{{ \App\Models\SystemSetting::get('manual_payment_upi_id', '') }}" 
                            placeholder="e.g. bharatbank@upi">
                        <small style="color:#64748B;font-size:11px;margin-top:4px;display:block;">The VPA where users will send funds.</small>
                    </div>
                    <div class="form-group">
                        <label>QR Display Name</label>
                        <input type="text" name="manual_payment_qr_name" class="form-control" 
                            value="{{ \App\Models\SystemSetting::get('manual_payment_qr_name', 'Bharat Banking') }}" 
                            placeholder="e.g. Bharat Banking Solutions">
                        <small style="color:#64748B;font-size:11px;margin-top:4px;display:block;">The name shown when users scan the QR.</small>
                    </div>
                    <div class="form-group">
                        <label>High Value Threshold (₹)</label>
                        <input type="number" name="manual_payment_high_value_threshold" class="form-control" 
                            value="{{ \App\Models\SystemSetting::get('manual_payment_high_value_threshold', '50000') }}">
                        <small style="color:#64748B;font-size:11px;margin-top:4px;display:block;">Payments above this flag for dual approval.</small>
                    </div>
                    <div class="form-group">
                        <label>Minimum Amount (₹)</label>
                        <input type="number" name="manual_payment_min_amount" class="form-control" 
                            value="{{ \App\Models\SystemSetting::get('manual_payment_min_amount', '100') }}">
                    </div>
                    <div class="form-group">
                        <label>Maximum Amount (₹)</label>
                        <input type="number" name="manual_payment_max_amount" class="form-control" 
                            value="{{ \App\Models\SystemSetting::get('manual_payment_max_amount', '100000') }}">
                    </div>
                    <div class="form-group" style="grid-column: 1 / -1;">
                        <label>Payment Instructions</label>
                        <textarea name="manual_payment_instructions" class="form-control" rows="3" 
                            placeholder="Scan QR, make payment, and upload UTR with screenshot.">{{ \App\Models\SystemSetting::get('manual_payment_instructions', 'Scan & Pay, then upload UTR.') }}</textarea>
                    </div>
                </div>

                <div style="margin-top:30px;padding-top:24px;border-top:1px solid #F1F5F9;display:flex;gap:14px;align-items:center;flex-wrap:wrap;">
                    <button type="submit"
                        style="background:#5B21B6;color:white;border:none;padding:13px 32px;border-radius:12px;font-weight:700;cursor:pointer;font-size:14px;box-shadow:0 10px 20px rgba(91,33,182,0.15);">
                        💾 Save Manual Settings
                    </button>
                </div>
            </form>
        </div>

    </div>
</div>

<style>
    .api-tab {
        padding: 12px 22px;
        border: 2px solid transparent;
        background: white;
        font-weight: 800;
        font-size: 14px;
        color: #94A3B8;
        cursor: pointer;
        border-radius: 12px;
        transition: all 0.25s;
        margin: 12px 4px;
    }
    .api-tab.active { color: #002B49; border-color: #002B49; box-shadow: 0 4px 10px rgba(0,43,73,0.08); }
    .api-tab:hover:not(.active) { color: #64748B; background: #F8FAFC; }

    .tab-content { display: none; }
    .tab-content.active { display: block; animation: fadeIn 0.3s ease; }

    .form-group label { display: block; font-size: 13px; font-weight: 700; color: #002B49; margin-bottom: 10px; }
    .form-control {
        width: 100%; background: #F8FAFC; border: 1px solid #E2E8F0;
        padding: 12px 15px; border-radius: 12px; font-size: 14px;
        color: #002B49; outline: none; transition: border-color 0.3s;
    }
    .form-control:focus { border-color: #002B49; box-shadow: 0 0 0 3px rgba(0,43,73,0.06); }

    .switch { position: relative; display: inline-block; width: 44px; height: 24px; }
    .switch input { opacity: 0; width: 0; height: 0; }
    .slider { position: absolute; cursor: pointer; top:0; left:0; right:0; bottom:0; background:#E2E8F0; transition:.4s; border-radius:34px; }
    .slider:before { position:absolute; content:""; height:18px; width:18px; left:3px; bottom:3px; background:white; transition:.4s; border-radius:50%; box-shadow:0 1px 3px rgba(0,0,0,0.15); }
    input:checked + .slider { background:#10B981; }
    input:checked + .slider:before { transform:translateX(20px); }

    @keyframes fadeIn { from { opacity:0; transform:translateY(8px); } to { opacity:1; transform:translateY(0); } }
</style>

<script>
    // Track active tab to update the hidden "type" field
    function showTab(tabId, e) {
        document.querySelectorAll('.tab-content').forEach(c => c.classList.remove('active'));
        document.querySelectorAll('.api-tab').forEach(t => t.classList.remove('active'));

        document.getElementById(tabId).classList.add('active');
        e.currentTarget.classList.add('active');

        // For WhatsApp / SMS / Bank, show std save footer & update type
        const stdTabs = ['whatsapp', 'sms', 'bank', 'nsdl'];
        const footer  = document.getElementById('std-footer');
        const waTest  = document.getElementById('wa-test-btn');
        const smsTest = document.getElementById('sms-test-btn');
        const phoneWrap = document.getElementById('test-phone-wrapper');
        
        if (stdTabs.includes(tabId)) {
            footer.style.display = 'flex';
            
            if (tabId === 'bank') {
                // Determine type based on which sub-tab is showing
                const isNsdl = document.getElementById('bank-nsdl-content').style.display !== 'none';
                document.getElementById('api-type').value = isNsdl ? 'nsdl_payment_bank' : 'bank';
                
                document.getElementById('wa-test-btn').style.display = 'none';
                document.getElementById('sms-test-btn').style.display = 'none';
                document.getElementById('nsdl-test-btn').style.display = isNsdl ? 'inline-block' : 'none';
                phoneWrap.style.display = 'none';
            } else {
                document.getElementById('api-type').value = tabId;
                
                // Show/Hide specific test buttons & phone field
                const isMessaging = (tabId === 'whatsapp' || tabId === 'sms');
                document.getElementById('wa-test-btn').style.display  = (tabId === 'whatsapp') ? 'inline-block' : 'none';
                document.getElementById('sms-test-btn').style.display = (tabId === 'sms')      ? 'inline-block' : 'none';
                document.getElementById('nsdl-test-btn').style.display = 'none';
                phoneWrap.style.display = isMessaging ? 'flex' : 'none';
            }
        } else {
            footer.style.display = 'none';
        }
        
        document.getElementById('api-test-result').style.display = 'none';
    }

    async function testApi(type) {
        const btn    = document.getElementById(type === 'whatsapp' ? 'wa-test-btn' : 'sms-test-btn');
        const result = document.getElementById('api-test-result');
        const phone  = document.getElementById('test-phone').value;
        const route  = type === 'whatsapp' ? "{{ route('admin.api.whatsapp.test') }}" : "{{ route('admin.api.sms.test') }}";

        if (!phone) {
            alert('Please enter a test phone number (e.g., 91XXXXXXXXXX)');
            return;
        }

        btn.textContent = '⏳ Testing…';
        btn.disabled    = true;
        result.style.display = 'none';

        try {
            const resp = await fetch(route, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                },
                body: JSON.stringify({ phone: phone })
            });
            const data = await resp.json();

            if (data.success) {
                result.style.color = '#10B981';
                result.textContent = '✅ ' + data.message;
            } else {
                result.style.color = '#EF4444';
                result.textContent = '❌ ' + data.message;
            }
        } catch (e) {
            result.style.color = '#EF4444';
            result.textContent = '❌ Error connecting to backend.';
        }

        result.style.display = 'block';
        btn.textContent = (type === 'whatsapp' ? '🟢 Test WhatsApp' : '💬 Test SMS');
        btn.disabled    = false;
    }

    async function testSmtp() {
        const btn    = document.getElementById('smtp-test-btn');
        const result = document.getElementById('smtp-test-result');
        const host   = document.querySelector('input[name="mail_host"]').value;

        if (!host) {
            result.style.display = 'block';
            result.style.color   = '#EF4444';
            result.textContent   = '❌ Please enter SMTP Host first.';
            return;
        }

        btn.textContent = '⏳ Sending…';
        btn.disabled    = true;
        result.style.display = 'none';

        try {
            const resp = await fetch("{{ route('admin.api.smtp.test') }}", {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                },
                body: JSON.stringify({ 
                    mail_host: host,
                    mail_port: document.querySelector('input[name="mail_port"]').value,
                    mail_username: document.querySelector('input[name="mail_username"]').value,
                    mail_password: document.querySelector('input[name="mail_password"]').value,
                    mail_encryption: document.querySelector('select[name="mail_encryption"]').value,
                    mail_from_address: document.querySelector('input[name="mail_from_address"]').value,
                    mail_from_name: document.querySelector('input[name="mail_from_name"]').value,
                }),
            });
            const data = await resp.json();

            if (data.success) {
                result.style.color = '#10B981';
                result.textContent = '✅ ' + (data.message || 'Test email sent successfully!');
            } else {
                result.style.color = '#EF4444';
                result.textContent = '❌ ' + (data.message || 'Failed to send test email.');
            }
        } catch (e) {
            result.style.color = '#EF4444';
            result.textContent = '❌ Connection error.';
        }

        result.style.display = 'block';
        btn.textContent = '📧 Send Test Email';
        btn.disabled    = false;
    }

    function toggleVis(id) {
        const el = document.getElementById(id);
        el.type = el.type === 'password' ? 'text' : 'password';
    }

    function copyToClip(btn, url) {
        navigator.clipboard.writeText(url).then(() => {
            btn.textContent = '✅ Copied!';
            setTimeout(() => btn.textContent = '📋 Copy', 2200);
        }).catch(() => {
            // Fallback
            const tmp = document.createElement('input');
            tmp.value = url;
            document.body.appendChild(tmp);
            tmp.select();
            document.execCommand('copy');
            document.body.removeChild(tmp);
            btn.textContent = '✅ Copied!';
            setTimeout(() => btn.textContent = '📋 Copy', 2200);
        });
    }

    function toggleGatewayViews(gateway) {
        document.getElementById('pg-bharatpay-section').style.display = gateway === 'bharatpay' ? 'block' : 'none';
        document.getElementById('pg-advance-bharat-pay-section').style.display = gateway === 'advance_bharat_pay' ? 'block' : 'none';
        document.getElementById('pg-manual-payment-section').style.display = gateway === 'manual_payment' ? 'block' : 'none';
    }

    async function testGateway(gatewayPrefix, baseUrlId, tokenId, resultId) {
        const btn    = event.currentTarget;
        const result = document.getElementById(resultId);
        const token  = document.getElementById(tokenId).value.trim();
        const base   = document.getElementById(baseUrlId).value.trim();

        if (!token) {
            result.style.display = 'inline-block';
            result.style.color   = '#EF4444';
            result.textContent   = '❌ Please enter the User Token first.';
            return;
        }

        const originalText = btn.innerHTML;
        btn.innerHTML = '⏳ Testing…';
        btn.disabled  = true;
        result.style.display = 'none';

        try {
            const resp = await fetch("{{ route('admin.api.bharatpay.test') }}", {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                },
                body: JSON.stringify({ 
                    test_gateway: gatewayPrefix, 
                    user_token: token,
                    base_url: base 
                }),
            });
            const data = await resp.json();

            if (data.success) {
                result.style.color = '#10B981';
                result.textContent = '✅ ' + (data.message || 'Connected successfully!');
            } else {
                result.style.color = '#EF4444';
                result.textContent = '❌ ' + (data.message || 'Connection failed.');
            }
        } catch (e) {
            result.style.color = '#EF4444';
            result.textContent = '❌ Network error.';
        }

        result.style.display = 'inline-block';
        btn.innerHTML = originalText;
        btn.disabled  = false;
    }

    function switchBankSubTab(sub) {
        const stdCont = document.getElementById('bank-std-content');
        const nsdlCont = document.getElementById('bank-nsdl-content');
        const btnStd = document.getElementById('btn-bank-std');
        const btnNsdl = document.getElementById('btn-bank-nsdl');
        const typeEl = document.getElementById('api-type');
        const nsdlProv = document.getElementById('nsdl-provider-val');
        const stdProv = document.getElementById('bank-std-provider');

        if (sub === 'nsdl') {
            stdCont.style.display = 'none';
            nsdlCont.style.display = 'block';
            btnNsdl.style.color = '#002B49';
            btnNsdl.style.borderBottom = '3px solid #002B49';
            btnStd.style.color = '#94A3B8';
            btnStd.style.borderBottom = 'none';
            typeEl.value = 'nsdl_payment_bank';
            nsdlProv.disabled = false; 
            stdProv.disabled = true;
        } else {
            stdCont.style.display = 'block';
            nsdlCont.style.display = 'none';
            btnStd.style.color = '#002B49';
            btnStd.style.borderBottom = '3px solid #002B49';
            btnNsdl.style.color = '#94A3B8';
            btnNsdl.style.borderBottom = 'none';
            typeEl.value = 'bank';
            nsdlProv.disabled = true;
            stdProv.disabled = false;
        }

        // Update footer test buttons
        if (document.getElementById('bank').classList.contains('active')) {
            document.getElementById('nsdl-test-btn').style.display = (sub === 'nsdl') ? 'inline-block' : 'none';
        }
    }

    async function testNsdlApi() {
        const btn    = document.getElementById('nsdl-test-btn');
        const result = document.getElementById('api-test-result');

        btn.textContent = '⏳ Testing…';
        btn.disabled    = true;
        result.style.display = 'none';

        const credentials = {
            base_url: document.querySelector('input[name="credentials[base_url]"].nsdl-field').value,
            client_id: document.querySelector('input[name="credentials[client_id]"].nsdl-field').value,
            client_secret: document.querySelector('input[name="credentials[client_secret]"].nsdl-field').value,
            merchant_code: document.querySelector('input[name="credentials[merchant_code]"].nsdl-field').value
        };

        try {
            const resp = await fetch("{{ route('admin.api.nsdl.test') }}", {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                },
                body: JSON.stringify({ credentials: credentials })
            });
            const data = await resp.json();

            if (data.success) {
                result.style.color = '#10B981';
                result.textContent = '✅ ' + data.message;
            } else {
                result.style.color = '#EF4444';
                result.textContent = '❌ ' + data.message;
            }
        } catch (e) {
            result.style.color = '#EF4444';
            result.textContent = '❌ Error connecting to backend.';
        }

        result.style.display = 'block';
        btn.textContent = '🏦 Test NSDL';
        btn.disabled    = false;
    }
</script>
@endsection
