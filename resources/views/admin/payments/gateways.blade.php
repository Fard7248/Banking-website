@extends('layouts.dashboard')

@section('title', 'Payment Gateways - Admin')

@section('styles')
<style>
    .gateway-card {
        background: white;
        border-radius: 20px;
        padding: 30px;
        box-shadow: var(--card-shadow);
        border: 1px solid #E2E8F0;
        transition: all 0.3s ease;
    }
    .gateway-card:hover { transform: translateY(-5px); }
    .status-toggle {
        width: 50px;
        height: 25px;
        background: #E2E8F0;
        border-radius: 20px;
        position: relative;
        cursor: pointer;
    }
    .status-toggle.active { background: #10B981; }
    .toggle-circle {
        width: 21px;
        height: 21px;
        background: white;
        border-radius: 50%;
        position: absolute;
        top: 2px;
        left: 2px;
        transition: all 0.3s ease;
    }
    .active .toggle-circle { left: 27px; }
</style>
@endsection

@section('content')
<div style="margin-bottom: 40px;">
    <h1 style="font-size: 28px; font-weight: 800; color: #002B49;">Payment Infrastructure</h1>
    <p style="color: #64748B;">Manage your global payment gateways and API keys</p>
</div>

<div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(350px, 1fr)); gap: 30px;">
    <!-- BharatPay Gateway -->
    <div class="gateway-card">
        <div style="display: flex; justify-content: space-between; align-items: start; margin-bottom: 25px;">
            <div style="display: flex; align-items: center; gap: 15px;">
                <div style="width: 50px; height: 50px; background: #F1F5F9; border-radius: 12px; display: flex; align-items: center; justify-content: center; color: #002B49;">
                    <i data-lucide="zap"></i>
                </div>
                <div>
                    <h4 style="margin: 0; font-weight: 800; color: #002B49;">BharatPay Online</h4>
                    <span style="font-size: 11px; color: #10B981; font-weight: 700; text-transform: uppercase;">Primary Gateway</span>
                </div>
            </div>
            <div class="status-toggle active"><div class="toggle-circle"></div></div>
        </div>

        <div style="display: flex; flex-direction: column; gap: 15px;">
            <div>
                <label style="font-size: 11px; font-weight: 800; color: #94A3B8; text-transform: uppercase; margin-bottom: 5px; display: block;">User Token</label>
                <input type="password" value="{{ \App\Models\SystemSetting::get('bharatpay_user_token', '') }}" class="glass-input" style="padding: 10px; font-size: 13px;" readonly>
            </div>
            <div>
                <label style="font-size: 11px; font-weight: 800; color: #94A3B8; text-transform: uppercase; margin-bottom: 5px; display: block;">Base URL</label>
                <input type="text" value="{{ \App\Models\SystemSetting::get('bharatpay_base_url', 'https://bharatpay.online') }}" class="glass-input" style="padding: 10px; font-size: 13px;" readonly>
            </div>
        </div>

        <button class="btn-ultra" style="margin-top: 30px; width: 100%; justify-content: center; padding: 12px; font-size: 13px;">
            <i data-lucide="settings" style="width: 16px;"></i> Configure Gateway
        </button>
    </div>

    <!-- Add New Gateway -->
    <div class="gateway-card" style="border: 2px dashed #CBD5E1; background: transparent; display: flex; flex-direction: column; align-items: center; justify-content: center; color: #64748B; cursor: pointer;">
        <i data-lucide="plus-circle" style="width: 48px; height: 48px; margin-bottom: 15px; opacity: 0.5;"></i>
        <p style="font-weight: 800; margin: 0;">Link New Gateway</p>
        <p style="font-size: 12px;">Razorpay, Cashfree, Stripe coming soon</p>
    </div>
</div>
@endsection
