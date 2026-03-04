@extends('layouts.dashboard')

@section('title', 'Open NSDL Account')

@section('content')
<div class="service-container" style="max-width: 900px; margin: 0 auto; padding-top: 20px;">
    
    <div style="background: white; border-radius: 24px; padding: 40px; border: 1px solid #E2E8F0; box-shadow: 0 10px 30px rgba(0,0,0,0.02);">
        
        <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 35px; border-bottom: 1px solid #F1F5F9; padding-bottom: 20px;">
            <div>
                <h2 style="font-size: 22px; font-weight: 800; color: #002B49;">Open New NSDL Account</h2>
                <p style="color: #64748B; font-size: 13px; font-weight: 500;">Enter customer details to initiate digital account opening</p>
            </div>
            <img src="https://logolook.net/wp-content/uploads/2023/11/NSDL-Payments-Bank-Logo.png" alt="NSDL Logo" style="height: 35px; object-fit: contain;">
        </div>

        @if(session('error'))
            <div style="background: #FEE2E2; border: 1px solid #FECACA; color: #991B1B; padding: 15px; border-radius: 12px; margin-bottom: 25px; font-size: 14px; font-weight: 600;">
                ❌ {{ session('error') }}
            </div>
        @endif

        <form action="{{ route('nsdl.create.submit') }}" method="POST">
            @csrf
            
            <div style="background: #F8FAFC; border-radius: 16px; padding: 25px; margin-bottom: 30px; border: 1px solid #F1F5F9;">
                <label style="display: block; font-size: 11px; font-weight: 800; color: #94A3B8; text-transform: uppercase; margin-bottom: 15px; letter-spacing: 0.5px;">SELECT ACCOUNT TYPE</label>
                <div style="display: flex; gap: 20px;">
                    <label style="flex: 1; position: relative; cursor: pointer;">
                        <input type="radio" name="account_type" value="1" checked style="display: none;" class="acc-type-radio">
                        <div class="acc-type-card" style="padding: 20px; border: 2px solid #E2E8F0; border-radius: 14px; text-align: center; background: white; transition: all 0.3s;">
                            <i data-lucide="piggy-bank" style="width: 24px; color: #002B49; margin-bottom: 8px;"></i>
                            <div style="font-weight: 800; font-size: 14px; color: #1E293B;">Savings Account</div>
                            <div style="font-size: 11px; color: #94A3B8;">Zero Balance / Min Interest</div>
                        </div>
                    </label>
                    <label style="flex: 1; position: relative; cursor: pointer;">
                        <input type="radio" name="account_type" value="2" style="display: none;" class="acc-type-radio">
                        <div class="acc-type-card" style="padding: 20px; border: 2px solid #E2E8F0; border-radius: 14px; text-align: center; background: white; transition: all 0.3s;">
                            <i data-lucide="briefcase" style="width: 24px; color: #002B49; margin-bottom: 8px;"></i>
                            <div style="font-weight: 800; font-size: 14px; color: #1E293B;">Current Account</div>
                            <div style="font-size: 11px; color: #94A3B8;">Business / Individual</div>
                        </div>
                    </label>
                </div>
            </div>

            <h4 style="font-size: 14px; font-weight: 800; color: #002B49; margin-bottom: 20px; text-transform: uppercase;">Customer Information</h4>
            
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 25px; margin-bottom: 25px;">
                <div class="form-group">
                    <label style="display: block; font-size: 11px; font-weight: 800; color: #94A3B8; text-transform: uppercase; margin-bottom: 8px;">First Name</label>
                    <input type="text" name="first_name" required value="{{ old('first_name') }}" class="nsdl-input" placeholder="Enter First Name" style="width: 100%; padding: 14px; border: 1px solid #E2E8F0; border-radius: 12px; font-size: 14px; font-weight: 600;">
                </div>
                <div class="form-group">
                    <label style="display: block; font-size: 11px; font-weight: 800; color: #94A3B8; text-transform: uppercase; margin-bottom: 8px;">Last Name</label>
                    <input type="text" name="last_name" required value="{{ old('last_name') }}" class="nsdl-input" placeholder="Enter Last Name" style="width: 100%; padding: 14px; border: 1px solid #E2E8F0; border-radius: 12px; font-size: 14px; font-weight: 600;">
                </div>
                <div class="form-group">
                    <label style="display: block; font-size: 11px; font-weight: 800; color: #94A3B8; text-transform: uppercase; margin-bottom: 8px;">Email Address</label>
                    <input type="email" name="email" required value="{{ old('email') }}" class="nsdl-input" placeholder="customer@example.com" style="width: 100%; padding: 14px; border: 1px solid #E2E8F0; border-radius: 12px; font-size: 14px; font-weight: 600;">
                </div>
                <div class="form-group">
                    <label style="display: block; font-size: 11px; font-weight: 800; color: #94A3B8; text-transform: uppercase; margin-bottom: 8px;">Phone Number</label>
                    <input type="text" name="phone" required maxlength="10" value="{{ old('phone') }}" class="nsdl-input" placeholder="10 Digit Number" style="width: 100%; padding: 14px; border: 1px solid #E2E8F0; border-radius: 12px; font-size: 14px; font-weight: 600;">
                </div>
                <div class="form-group">
                    <label style="display: block; font-size: 11px; font-weight: 800; color: #94A3B8; text-transform: uppercase; margin-bottom: 8px;">Customer PAN</label>
                    <input type="text" name="pancard" required maxlength="10" value="{{ old('pancard') }}" class="nsdl-input" placeholder="ABCDE1234F" style="width: 100%; padding: 14px; border: 1px solid #E2E8F0; border-radius: 12px; font-size: 14px; font-weight: 600; text-transform: uppercase;">
                </div>
                <div class="form-group">
                    <label style="display: block; font-size: 11px; font-weight: 800; color: #94A3B8; text-transform: uppercase; margin-bottom: 8px;">Pincode</label>
                    <input type="text" name="pincode" required maxlength="6" value="{{ old('pincode') }}" class="nsdl-input" placeholder="Enter Pincode" style="width: 100%; padding: 14px; border: 1px solid #E2E8F0; border-radius: 12px; font-size: 14px; font-weight: 600;">
                </div>
            </div>

            <div style="background: #F0F9FF; padding: 20px; border-radius: 14px; border: 1px solid #BAE6FD; margin-bottom: 35px; display: flex; gap: 15px; align-items: flex-start;">
                <i data-lucide="info" style="color: #0369A1; width: 22px; flex-shrink: 0;"></i>
                <p style="font-size: 12px; color: #0C4A6E; line-height: 1.6; font-weight: 600;">
                    Clicking "Initiate Account Opening" will redirect the customer to NSDL's secure portal to complete Aadhaar e-KYC and digital consent. Ensure the customer has their Aadhaar-linked mobile number handy.
                </p>
            </div>

            <div style="display: flex; gap: 15px;">
                <a href="{{ route('nsdl.index') }}" style="flex: 1; text-align: center; border: 2px solid #E2E8F0; color: #64748B; padding: 18px; border-radius: 15px; font-weight: 800; font-size: 15px; text-decoration: none;">CANCEL</a>
                <button type="submit" style="flex: 2; background: #002B49; color: white; border: none; padding: 18px; border-radius: 15px; font-weight: 800; font-size: 15px; cursor: pointer; transition: all 0.3s; box-shadow: 0 10px 20px rgba(0,43,73,0.15);">
                    INITIATE ACCOUNT OPENING
                </button>
            </div>
        </form>
    </div>
</div>

<style>
    .nsdl-input:focus { border-color: #002B49 !important; outline: none; box-shadow: 0 0 0 4px rgba(0, 43, 73, 0.05); }
    .acc-type-radio:checked + .acc-type-card { border-color: #002B49 !important; background: #F0F7FF !important; }
</style>
@endsection
