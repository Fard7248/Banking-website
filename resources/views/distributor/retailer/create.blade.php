@extends('layouts.dashboard')

@section('title', 'Onboard New Retailer')

@section('content')
<div style="max-width: 1000px; margin: 0 auto; perspective: 1000px;">
    <!-- Header Section -->
    <div style="display: flex; justify-content: space-between; align-items: flex-end; margin-bottom: 40px; animation: slideDown 0.8s cubic-bezier(0.16, 1, 0.3, 1);">
        <div>
            <div style="display: flex; align-items: center; gap: 12px; margin-bottom: 8px;">
                <div style="width: 40px; height: 40px; background: linear-gradient(135deg, #8B5CF6, #6D28D9); border-radius: 12px; display: flex; align-items: center; justify-content: center; color: white; box-shadow: 0 10px 20px rgba(139, 92, 246, 0.3);">
                    <i data-lucide="user-plus" style="width: 20px;"></i>
                </div>
                <h2 style="font-size: 32px; font-weight: 800; color: #1E293B; letter-spacing: -0.5px;">Onboard New Retailer</h2>
            </div>
            <p style="color: #64748B; font-size: 16px; font-weight: 500;">Create a new retail point in minutes. <span style="color: #8B5CF6; font-weight: 700;">Standard Verification Enabled.</span></p>
        </div>
        <div style="text-align: right;">
            <div style="font-size: 11px; font-weight: 800; color: #94A3B8; text-transform: uppercase; letter-spacing: 1.5px; margin-bottom: 8px;">Registration Fee</div>
            <div style="font-size: 24px; font-weight: 800; color: #0F172A; background: #F1F5F9; padding: 8px 20px; border-radius: 100px; border: 1px solid #E2E8F0;">₹{{ number_format($onboardingFee, 2) }}</div>
        </div>
    </div>

    <!-- Main Form Card -->
    <form action="{{ route('distributor.retailer.store') }}" method="POST" id="onboarding-form" style="position: relative; background: #ffffff; border-radius: 32px; padding: 50px; box-shadow: 0 40px 100px -20px rgba(0,0,0,0.08); border: 1px solid rgba(226, 232, 240, 0.8); overflow: hidden; animation: slideUp 0.8s cubic-bezier(0.16, 1, 0.3, 1);">
        @csrf
        
        <!-- Decorative Background Element -->
        <div style="position: absolute; top: -100px; right: -100px; width: 300px; height: 300px; background: radial-gradient(circle, rgba(139, 92, 246, 0.05) 0%, transparent 70%); pointer-events: none;"></div>

        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 40px;">
            
            <!-- Section 1: Identity -->
            <div style="grid-column: 1 / -1; display: flex; align-items: center; gap: 15px; margin-bottom: 10px;">
                <div style="font-size: 14px; font-weight: 900; color: #8B5CF6; background: rgba(139, 92, 246, 0.1); width: 28px; height: 28px; border-radius: 8px; display: flex; align-items: center; justify-content: center;">01</div>
                <h3 style="font-size: 18px; font-weight: 800; color: #0F172A;">Personal & Business Identity</h3>
                <div style="flex: 1; height: 1px; background: linear-gradient(90deg, #E2E8F0, transparent);"></div>
            </div>

            <div class="input-group">
                <label class="premium-label">Retailer Full Name</label>
                <div class="input-wrapper">
                    <i data-lucide="user" class="input-icon"></i>
                    <input type="text" name="name" value="{{ old('name') }}" required placeholder="e.g. Rahul Sharma" class="premium-input">
                </div>
            </div>

            <div class="input-group">
                <label class="premium-label">Mobile Number</label>
                <div class="input-wrapper">
                    <i data-lucide="phone" class="input-icon"></i>
                    <input type="text" name="phone" value="{{ old('phone') }}" required placeholder="10-digit mobile" maxlength="10" class="premium-input">
                </div>
            </div>

            <div class="input-group">
                <label class="premium-label">Email Address</label>
                <div class="input-wrapper">
                    <i data-lucide="mail" class="input-icon"></i>
                    <input type="email" name="email" value="{{ old('email') }}" required placeholder="retailer@example.com" class="premium-input">
                </div>
            </div>

            <div class="input-group">
                <label class="premium-label">Shop / Business Name</label>
                <div class="input-wrapper">
                    <i data-lucide="store" class="input-icon"></i>
                    <input type="text" name="shop_name" value="{{ old('shop_name') }}" required placeholder="Enter shop name" class="premium-input">
                </div>
            </div>

            <!-- Section 2: KYC -->
            <div style="grid-column: 1 / -1; display: flex; align-items: center; gap: 15px; margin-top: 20px; margin-bottom: 10px;">
                <div style="font-size: 14px; font-weight: 900; color: #F59E0B; background: rgba(245, 158, 11, 0.1); width: 28px; height: 28px; border-radius: 8px; display: flex; align-items: center; justify-content: center;">02</div>
                <h3 style="font-size: 18px; font-weight: 800; color: #0F172A;">KYC Verification</h3>
                <div style="flex: 1; height: 1px; background: linear-gradient(90deg, #E2E8F0, transparent);"></div>
            </div>

            <div class="input-group">
                <label class="premium-label">PAN Card Number</label>
                <div class="input-wrapper">
                    <i data-lucide="credit-card" class="input-icon"></i>
                    <input type="text" name="pan_number" value="{{ old('pan_number') }}" required placeholder="ABCDE1234F" maxlength="10" class="premium-input" style="text-transform: uppercase;">
                </div>
            </div>

            <div class="input-group">
                <label class="premium-label">Aadhaar Number</label>
                <div class="input-wrapper">
                    <i data-lucide="shield-check" class="input-icon"></i>
                    <input type="text" name="aadhaar_number" value="{{ old('aadhaar_number') }}" required placeholder="12-digit UID" maxlength="12" class="premium-input">
                </div>
            </div>

            <!-- Section 3: Location -->
            <div style="grid-column: 1 / -1; display: flex; align-items: center; gap: 15px; margin-top: 20px; margin-bottom: 10px;">
                <div style="font-size: 14px; font-weight: 900; color: #10B981; background: rgba(16, 185, 129, 0.1); width: 28px; height: 28px; border-radius: 8px; display: flex; align-items: center; justify-content: center;">03</div>
                <h3 style="font-size: 18px; font-weight: 800; color: #0F172A;">Location Discovery</h3>
                <div style="flex: 1; height: 1px; background: linear-gradient(90deg, #E2E8F0, transparent);"></div>
            </div>

            <div class="input-group">
                <label class="premium-label">State</label>
                <div class="input-wrapper">
                    <i data-lucide="map" class="input-icon"></i>
                    <select name="state" required class="premium-input premium-select">
                        <option value="">Select State</option>
                        @foreach(['Andhra Pradesh','Arunachal Pradesh','Assam','Bihar','Chhattisgarh','Goa','Gujarat','Haryana','Himachal Pradesh','Jharkhand','Karnataka','Kerala','Madhya Pradesh','Maharashtra','Manipur','Meghalaya','Mizoram','Nagaland','Odisha','Punjab','Rajasthan','Sikkim','Tamil Nadu','Telangana','Tripura','Uttar Pradesh','Uttarakhand','West Bengal','Delhi'] as $state)
                            <option value="{{ $state }}" {{ old('state') == $state ? 'selected' : '' }}>{{ $state }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="input-group">
                <label class="premium-label">City</label>
                <div class="input-wrapper">
                    <i data-lucide="map-pin" class="input-icon"></i>
                    <input type="text" name="city" value="{{ old('city') }}" required placeholder="Enter City" class="premium-input">
                </div>
            </div>

            <div class="input-group">
                <label class="premium-label">Pincode</label>
                <div class="input-wrapper">
                    <i data-lucide="hash" class="input-icon"></i>
                    <input type="text" name="pincode" value="{{ old('pincode') }}" required placeholder="6-digit PIN" maxlength="6" class="premium-input">
                </div>
            </div>

            <div class="input-group" style="grid-column: 1 / -1;">
                <label class="premium-label">Full Office Address</label>
                <div class="input-wrapper">
                    <i data-lucide="home" class="input-icon" style="top: 22px;"></i>
                    <textarea name="address" required placeholder="Complete building, street, and landmark details" class="premium-input" style="min-height: 100px; padding-top: 18px; resize: none;">{{ old('address') }}</textarea>
                </div>
            </div>
        </div>

        <!-- Wallet Summary Bar -->
        <div class="wallet-bar">
            <div class="wallet-info">
                <div class="wallet-icon-box">
                    <i data-lucide="wallet"></i>
                </div>
                <div>
                    <div class="wallet-label">Available Balance</div>
                    <div class="wallet-value">₹{{ number_format(auth()->user()->wallet->balance, 2) }}</div>
                </div>
            </div>
            <div style="width: 1px; height: 40px; background: rgba(255, 255, 255, 0.2);"></div>
            <div class="deduction-info">
                <div class="wallet-label">Processing Fee</div>
                <div class="deduction-value">- ₹{{ number_format($onboardingFee, 2) }}</div>
            </div>
        </div>

        <button type="submit" class="submit-btn">
            <span>Confirm Onboarding & Pay</span>
            <div class="btn-shine"></div>
            <i data-lucide="chevron-right" style="width: 18px;"></i>
        </button>
    </form>
</div>

<!-- Premium Components (Loading & Success) -->
@include('components.premium-onboarding-assets')

@endsection

@section('scripts')
<style>
    @keyframes slideDown { from { transform: translateY(-30px); opacity: 0; } to { transform: translateY(0); opacity: 1; } }
    @keyframes slideUp { from { transform: translateY(50px); opacity: 0; } to { transform: translateY(0); opacity: 1; } }

    .input-group { display: flex; flex-direction: column; gap: 10px; }
    
    .premium-label { 
        font-size: 13px; 
        font-weight: 700; 
        color: #64748B; 
        margin-left: 4px;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .input-wrapper { position: relative; width: 100%; }
    
    .input-icon {
        position: absolute;
        left: 20px;
        top: 50%;
        transform: translateY(-50%);
        width: 18px;
        color: #94A3B8;
        transition: 0.3s;
    }

    .premium-input {
        width: 100%;
        padding: 18px 20px 18px 55px;
        background: #F8FAFC;
        border: 2px solid #F1F5F9;
        border-radius: 18px;
        font-size: 15px;
        font-weight: 600;
        color: #1E293B;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        outline: none;
        font-family: inherit;
    }

    .premium-input::placeholder { color: #CBD5E1; }

    .premium-input:focus {
        border-color: #8B5CF6;
        background: #ffffff;
        box-shadow: 0 10px 30px -10px rgba(139, 92, 246, 0.15);
    }

    .premium-input:focus + .input-icon,
    .premium-input:not(:placeholder-shown) + .input-icon {
        color: #8B5CF6;
    }

    .premium-select {
        appearance: none;
        cursor: pointer;
    }

    .wallet-bar {
        margin-top: 50px;
        background: linear-gradient(135deg, #0F172A 0%, #1E293B 100%);
        border-radius: 24px;
        padding: 25px 35px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        color: white;
        box-shadow: 0 20px 40px rgba(15, 23, 42, 0.2);
        margin-bottom: 30px;
    }

    .wallet-info { display: flex; align-items: center; gap: 20px; }
    
    .wallet-icon-box {
        width: 50px;
        height: 50px;
        background: rgba(255, 255, 255, 0.1);
        border: 1px solid rgba(255, 255, 255, 0.1);
        border-radius: 14px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #FACC15;
    }

    .wallet-label { font-size: 11px; font-weight: 800; text-transform: uppercase; letter-spacing: 1px; color: #94A3B8; margin-bottom: 4px; }
    .wallet-value { font-size: 22px; font-weight: 800; }
    .deduction-value { font-size: 22px; font-weight: 800; color: #FB7185; }

    .submit-btn {
        width: 100%;
        height: 70px;
        background: linear-gradient(90deg, #8B5CF6, #6D28D9);
        border: none;
        border-radius: 20px;
        color: white;
        font-size: 18px;
        font-weight: 800;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 15px;
        cursor: pointer;
        position: relative;
        overflow: hidden;
        transition: 0.3s;
        box-shadow: 0 20px 40px -10px rgba(139, 92, 246, 0.4);
    }

    .submit-btn:hover {
        transform: translateY(-3px);
        box-shadow: 0 25px 50px -12px rgba(139, 92, 246, 0.6);
        filter: brightness(1.1);
    }

    .btn-shine {
        position: absolute;
        top: 0;
        left: -100%;
        width: 50%;
        height: 100%;
        background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
        animation: shine 3s infinite;
    }

    @keyframes shine {
        0% { left: -100%; }
        20% { left: 100%; }
        100% { left: 100%; }
    }
</style>

<script>
    lucide.createIcons();
    
    document.getElementById('onboarding-form').addEventListener('submit', function() {
        if(typeof showPremiumLoading === 'function') {
            showPremiumLoading();
        }
    });

    @if(session('success'))
        window.addEventListener('load', function() {
            if(typeof showUltraSuccess === 'function') {
                showUltraSuccess();
            }
        });
    @endif
</script>
@endsection
