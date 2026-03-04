@extends('layouts.dashboard')

@section('title', 'KYC Compliance Status')

@section('content')
<div class="content-card" style="background: white; border-radius: 24px; padding: 35px; box-shadow: var(--card-shadow); border: 1px solid #F1F5F9; max-width: 900px; margin: 0 auto;">
    <div style="display: flex; gap: 40px; align-items: center;">
        <div style="flex: 1;">
            <h3 style="font-size: 24px; font-weight: 800; color: #002B49; margin-bottom: 10px;">KYC Verification</h3>
            <p style="color: #64748B; font-size: 15px; margin-bottom: 30px;">
                Maintain your identity verification to ensure uninterrupted access to all banking services.
            </p>

            <div style="display: flex; flex-direction: column; gap: 20px;">
                <div style="display: flex; justify-content: space-between; padding: 15px 0; border-bottom: 1px solid #F1F5F9;">
                    <span style="font-weight: 600; color: #64748B;">Overall Status</span>
                    @if($kyc && $kyc->status === 'verified')
                        <span style="color: #10B981; font-weight: 800; display: flex; align-items: center; gap: 5px;">
                            <i data-lucide="check-circle" style="width: 16px;"></i> VERIFIED
                        </span>
                    @elseif($kyc && $kyc->status === 'pending')
                        <span style="color: #F59E0B; font-weight: 800; display: flex; align-items: center; gap: 5px;">
                            <i data-lucide="clock" style="width: 16px;"></i> PENDING REVIEW
                        </span>
                    @else
                        <span style="color: #EF4444; font-weight: 800; display: flex; align-items: center; gap: 5px;">
                            <i data-lucide="alert-triangle" style="width: 16px;"></i> ACTION REQUIRED
                        </span>
                    @endif
                </div>

                <div style="display: flex; justify-content: space-between; padding: 15px 0; border-bottom: 1px solid #F1F5F9;">
                    <span style="font-weight: 600; color: #64748B;">Aadhaar Verification</span>
                    <span style="color: #10B981; font-weight: 700;">PROCESSED</span>
                </div>

                <div style="display: flex; justify-content: space-between; padding: 15px 0; border-bottom: 1px solid #F1F5F9;">
                    <span style="font-weight: 600; color: #64748B;">PAN Card Status</span>
                    <span style="color: #10B981; font-weight: 700;">VERIFIED</span>
                </div>
            </div>

            @if(!$kyc || $kyc->status !== 'verified')
            <button style="margin-top: 40px; background: #002B49; color: white; border: none; padding: 15px 30px; border-radius: 12px; font-weight: 700; cursor: pointer; width: 100%;">
                Submit Missing Documents
            </button>
            @endif
        </div>

        <div style="width: 300px; background: #F8FAFC; border-radius: 20px; padding: 30px; text-align: center;">
            <div style="width: 80px; height: 80px; background: white; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 20px; box-shadow: 0 4px 10px rgba(0,0,0,0.05);">
                <i data-lucide="shield-check" style="width: 40px; height: 40px; color: #10B981;"></i>
            </div>
            <h4 style="font-size: 16px; font-weight: 800; color: #002B49; margin-bottom: 10px;">Security Verified</h4>
            <p style="font-size: 12px; color: #64748B; line-height: 1.6;">
                Your account is protected with enterprise-grade encryption and dual-factor authentication.
            </p>
        </div>
    </div>
</div>
@endsection
