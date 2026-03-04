@extends('layouts.dashboard')

@section('title', 'NSDL BC Agent Registration')

@section('content')
<div class="service-container" style="max-width: 800px; margin: 0 auto; padding-top: 20px;">
    
    <div style="background: white; border-radius: 24px; padding: 40px; border: 1px solid #E2E8F0; box-shadow: 0 10px 30px rgba(0,0,0,0.02);">
        
        <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 35px; border-bottom: 1px solid #F1F5F9; padding-bottom: 20px;">
            <div>
                <h2 style="font-size: 22px; font-weight: 800; color: #002B49;">BC Agent Registration</h2>
                <p style="color: #64748B; font-size: 13px; font-weight: 500;">Please provide your business and personal details</p>
            </div>
            <img src="https://logolook.net/wp-content/uploads/2023/11/NSDL-Payments-Bank-Logo.png" alt="NSDL Logo" style="height: 35px; object-fit: contain;">
        </div>

        @if(session('error'))
            <div style="background: #FEE2E2; border: 1px solid #FECACA; color: #991B1B; padding: 15px; border-radius: 12px; margin-bottom: 25px; font-size: 14px; font-weight: 600;">
                ❌ {{ session('error') }}
            </div>
        @endif

        <form action="{{ route('nsdl.onboard.submit') }}" method="POST">
            @csrf
            
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 25px; margin-bottom: 30px;">
                <div class="form-group">
                    <label style="display: block; font-size: 11px; font-weight: 800; color: #94A3B8; text-transform: uppercase; margin-bottom: 8px;">Shop Name</label>
                    <input type="text" name="shop_name" required value="{{ old('shop_name') }}" class="nsdl-input" placeholder="Enter Business Name" style="width: 100%; padding: 14px; border: 1px solid #E2E8F0; border-radius: 12px; font-size: 14px; font-weight: 600;">
                </div>
                <div class="form-group">
                    <label style="display: block; font-size: 11px; font-weight: 800; color: #94A3B8; text-transform: uppercase; margin-bottom: 8px;">Full Name</label>
                    <input type="text" name="name" required value="{{ $user->name }}" class="nsdl-input" placeholder="Enter Full Name" style="width: 100%; padding: 14px; border: 1px solid #E2E8F0; border-radius: 12px; font-size: 14px; font-weight: 600;">
                </div>
                <div class="form-group">
                    <label style="display: block; font-size: 11px; font-weight: 800; color: #94A3B8; text-transform: uppercase; margin-bottom: 8px;">Email Address</label>
                    <input type="email" name="email" required value="{{ $user->email }}" class="nsdl-input" placeholder="Enter Email" style="width: 100%; padding: 14px; border: 1px solid #E2E8F0; border-radius: 12px; font-size: 14px; font-weight: 600;">
                </div>
                <div class="form-group">
                    <label style="display: block; font-size: 11px; font-weight: 800; color: #94A3B8; text-transform: uppercase; margin-bottom: 8px;">Mobile Number</label>
                    <input type="text" name="mobile" required maxlength="10" value="{{ $user->phone }}" class="nsdl-input" placeholder="10 Digit Mobile" style="width: 100%; padding: 14px; border: 1px solid #E2E8F0; border-radius: 12px; font-size: 14px; font-weight: 600;">
                </div>
                <div class="form-group">
                    <label style="display: block; font-size: 11px; font-weight: 800; color: #94A3B8; text-transform: uppercase; margin-bottom: 8px;">Date of Birth</label>
                    <input type="date" name="dob" required value="{{ old('dob') }}" class="nsdl-input" style="width: 100%; padding: 14px; border: 1px solid #E2E8F0; border-radius: 12px; font-size: 14px; font-weight: 600;">
                </div>
                <div class="form-group">
                    <label style="display: block; font-size: 11px; font-weight: 800; color: #94A3B8; text-transform: uppercase; margin-bottom: 8px;">PAN Card Number</label>
                    <input type="text" name="pancard" required maxlength="10" value="{{ $user->pan_number }}" class="nsdl-input" placeholder="ABCDE1234F" style="width: 100%; padding: 14px; border: 1px solid #E2E8F0; border-radius: 12px; font-size: 14px; font-weight: 600; text-transform: uppercase;">
                </div>
            </div>

            <div class="form-group" style="margin-bottom: 30px;">
                <label style="display: block; font-size: 11px; font-weight: 800; color: #94A3B8; text-transform: uppercase; margin-bottom: 8px;">Full Address</label>
                <textarea name="address" required rows="2" class="nsdl-input" placeholder="Enter your full shop address" style="width: 100%; padding: 14px; border: 1px solid #E2E8F0; border-radius: 12px; font-size: 14px; font-weight: 600; resize: none;">{{ old('address') }}</textarea>
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 20px; margin-bottom: 40px;">
                <div class="form-group">
                    <label style="display: block; font-size: 11px; font-weight: 800; color: #94A3B8; text-transform: uppercase; margin-bottom: 8px;">City</label>
                    <input type="text" name="city" required value="{{ $user->city }}" class="nsdl-input" style="width: 100%; padding: 14px; border: 1px solid #E2E8F0; border-radius: 12px; font-size: 14px; font-weight: 600;">
                </div>
                <div class="form-group">
                    <label style="display: block; font-size: 11px; font-weight: 800; color: #94A3B8; text-transform: uppercase; margin-bottom: 8px;">State</label>
                    <input type="text" name="state" required value="{{ $user->state }}" class="nsdl-input" style="width: 100%; padding: 14px; border: 1px solid #E2E8F0; border-radius: 12px; font-size: 14px; font-weight: 600;">
                </div>
                <div class="form-group">
                    <label style="display: block; font-size: 11px; font-weight: 800; color: #94A3B8; text-transform: uppercase; margin-bottom: 8px;">Pincode</label>
                    <input type="text" name="pincode" required maxlength="6" value="{{ $user->pincode }}" class="nsdl-input" style="width: 100%; padding: 14px; border: 1px solid #E2E8F0; border-radius: 12px; font-size: 14px; font-weight: 600;">
                </div>
            </div>

            <button type="submit" style="width: 100%; background: #002B49; color: white; border: none; padding: 18px; border-radius: 15px; font-weight: 800; font-size: 15px; cursor: pointer; transition: all 0.3s; box-shadow: 0 10px 20px rgba(0,43,73,0.15);">
                COMPLETE ONBOARDING
            </button>
        </form>
    </div>
</div>

<style>
    .nsdl-input:focus { border-color: #002B49 !important; outline: none; box-shadow: 0 0 0 4px rgba(0, 43, 73, 0.05); }
</style>
@endsection
