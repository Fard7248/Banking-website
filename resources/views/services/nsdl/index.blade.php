@extends('layouts.dashboard')

@section('title', 'NSDL Payments Bank - Account Opening')

@section('content')
<div class="service-container" style="max-width: 1000px; margin: 0 auto; padding-top: 20px;">
    
    <div style="background: white; border-radius: 24px; padding: 40px; border: 1px solid #E2E8F0; box-shadow: 0 10px 30px rgba(0,0,0,0.02); text-align: center;">
        <div style="margin-bottom: 30px;">
            <img src="https://logolook.net/wp-content/uploads/2023/11/NSDL-Payments-Bank-Logo.png" alt="NSDL Logo" style="height: 60px; object-fit: contain;">
        </div>

        <h2 style="font-size: 24px; font-weight: 800; color: #002B49; margin-bottom: 15px;">NSDL Payments Bank Service Hub</h2>
        <p style="color: #64748B; font-size: 16px; max-width: 600px; margin: 0 auto 40px;">
            Welcome to the NSDL Account Opening portal. To start opening customer accounts, you must first register as a Business Correspondent (BC) Agent.
        </p>

        @if(!$agent)
            <div style="background: #F8FAFC; border-radius: 20px; padding: 40px; border: 1px dashed #CBD5E1;">
                <div style="width: 80px; height: 80px; background: #E2E8F0; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 20px; color: #64748B;">
                    <i data-lucide="user-plus" style="width: 40px; height: 40px;"></i>
                </div>
                <h3 style="font-size: 18px; font-weight: 700; color: #1E293B; margin-bottom: 10px;">Agent Onboarding Required</h3>
                <p style="color: #94A3B8; font-size: 14px; margin-bottom: 30px;">Register your shop and KYC details to get your BC Agent ID.</p>
                
                <a href="{{ route('nsdl.onboarding') }}" 
                   style="display: inline-block; background: #002B49; color: white; text-decoration: none; padding: 15px 40px; border-radius: 12px; font-weight: 700; transition: all 0.3s;">
                    Register as BC Agent
                </a>
            </div>
        @elseif($agent->status === 'PENDING')
            <div style="background: #FFFBEB; border-radius: 20px; padding: 40px; border: 1px solid #FEF3C7; color: #92400E;">
                <div style="width: 80px; height: 80px; background: #FEF3C7; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 20px; color: #D97706;">
                    <i data-lucide="clock" style="width: 40px; height: 40px;"></i>
                </div>
                <h3 style="font-size: 18px; font-weight: 700; margin-bottom: 10px;">Verification in Progress</h3>
                <p style="font-size: 14px;">Your BC Agent application (Request ID: {{ $agent->request_id }}) is currently under review. Please check back later.</p>
            </div>
        @else
            <!-- Should be handled by controller redirecting to dashboard, but fallback just in case -->
             <div style="text-align: center;">
                <p>Redirecting to your dashboard...</p>
                 <script>window.location.href = "{{ route('nsdl.create') }}";</script>
             </div>
        @endif
    </div>

    <div style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 20px; margin-top: 30px;">
        <div style="background: white; padding: 25px; border-radius: 20px; border: 1px solid #E2E8F0;">
            <div style="color: #002B49; margin-bottom: 15px;"><i data-lucide="zap" style="width: 30px; height: 30px;"></i></div>
            <h4 style="font-weight: 800; font-size: 15px; margin-bottom: 8px;">Instant Activation</h4>
            <p style="font-size: 12px; color: #64748B; line-height: 1.5;">Zero balance accounts with instant activation and virtual debit card.</p>
        </div>
        <div style="background: white; padding: 25px; border-radius: 20px; border: 1px solid #E2E8F0;">
            <div style="color: #002B49; margin-bottom: 15px;"><i data-lucide="shield-check" style="width: 30px; height: 30px;"></i></div>
            <h4 style="font-weight: 800; font-size: 15px; margin-bottom: 8px;">High Commission</h4>
            <p style="font-size: 12px; color: #64748B; line-height: 1.5;">Earn attractive commissions on every successful account opening.</p>
        </div>
        <div style="background: white; padding: 25px; border-radius: 20px; border: 1px solid #E2E8F0;">
            <div style="color: #002B49; margin-bottom: 15px;"><i data-lucide="users" style="width: 30px; height: 30px;"></i></div>
            <h4 style="font-weight: 800; font-size: 15px; margin-bottom: 8px;">Paperless KYC</h4>
            <p style="font-size: 12px; color: #64748B; line-height: 1.5;">Fully digital and paperless account opening process for your customers.</p>
        </div>
    </div>
</div>
@endsection
