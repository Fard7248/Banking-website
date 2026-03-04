@extends('layouts.dashboard')

@section('title', 'Account Opening Hub')

@section('content')
<div class="service-container" style="max-width: 1200px; margin: 0 auto; padding-top: 20px;">
    
    <!-- Hero Section -->
    <div style="background: linear-gradient(135deg, #002B49, #004B7A); border-radius: 24px; padding: 50px 40px; color: white; margin-bottom: 40px; position: relative; overflow: hidden; box-shadow: 0 20px 40px rgba(0,43,73,0.15);">
        <div style="position: relative; z-index: 2; max-width: 700px;">
            <div style="display: flex; align-items: center; gap: 12px; margin-bottom: 20px;">
                <span style="background: rgba(255,255,255,0.2); padding: 6px 14px; border-radius: 100px; font-size: 11px; font-weight: 800; text-transform: uppercase; letter-spacing: 1px;">Banking Services</span>
                <span style="width: 6px; height: 6px; background: #10B981; border-radius: 50%;"></span>
                <span style="font-size: 13px; font-weight: 600; color: rgba(255,255,255,0.8);">Multiple Banking Partners</span>
            </div>
            <h1 style="font-size: 36px; font-weight: 900; margin: 0 0 16px; line-height: 1.2;">Open Savings & Current Accounts Instantly</h1>
            <p style="font-size: 17px; color: rgba(255,255,255,0.7); margin: 0; line-height: 1.6;">
                Provide seamless digital banking experiences to your customers. Choose from our partner banks below to start the instant account opening process.
            </p>
        </div>
        
        <!-- Abstract Shapes -->
        <div style="position: absolute; top: -100px; right: -100px; width: 400px; height: 400px; background: rgba(255,255,255,0.03); border-radius: 50%; z-index: 1;"></div>
        <div style="position: absolute; bottom: -50px; right: 100px; width: 250px; height: 250px; background: rgba(255,255,255,0.05); border-radius: 50%; z-index: 1;"></div>
    </div>

    <!-- Bank Selection Grid -->
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(350px, 1fr)); gap: 24px; margin-bottom: 50px;">
        
        <!-- NSDL Card -->
        <div style="background: white; border-radius: 24px; border: 1px solid #E2E8F0; padding: 24px; display: flex; flex-direction: column; transition: all 0.3s; position: relative; overflow: hidden; height: 320px;" class="bank-card">
            <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 24px;">
                <div style="height: 48px; width: auto;">
                    <img src="https://logolook.net/wp-content/uploads/2023/11/NSDL-Payments-Bank-Logo.png" alt="NSDL Logo" style="height: 100%; object-fit: contain;">
                </div>
                @if($nsdl_agent && $nsdl_agent->status === 'APPROVED')
                    <span style="background: #E1F9F0; color: #059669; padding: 4px 12px; border-radius: 8px; font-size: 12px; font-weight: 800;">ACTIVE</span>
                @elseif($nsdl_agent && $nsdl_agent->status === 'PENDING')
                    <span style="background: #FFFBEB; color: #D97706; padding: 4px 12px; border-radius: 8px; font-size: 12px; font-weight: 800;">PENDING</span>
                @else
                    <span style="background: #F1F5F9; color: #64748B; padding: 4px 12px; border-radius: 8px; font-size: 12px; font-weight: 800;">ONBOARDING REQ</span>
                @endif
            </div>

            <h3 style="font-size: 20px; font-weight: 800; color: #002B49; margin-bottom: 12px;">NSDL Payments Bank</h3>
            <p style="font-size: 14px; color: #64748B; line-height: 1.6; margin-bottom: auto;">
                Zero balance savings account with instant virtual debit card and high interest rates. Fully paperless KYC process.
            </p>

            <div style="margin-top: 24px; display: flex; gap: 12px;">
                <a href="{{ route('nsdl.index') }}" style="flex: 1; background: #002B49; color: white; text-align: center; text-decoration: none; padding: 14px; border-radius: 12px; font-weight: 700; transition: all 0.3s;">
                    {{ ($nsdl_agent && $nsdl_agent->status === 'APPROVED') ? 'Open Account' : 'Register Now' }}
                </a>
                <button onclick="showDetails('nsdl')" style="background: #F1F5F9; border: none; padding: 14px; border-radius: 12px; cursor: pointer; color: #002B49;">
                    <i data-lucide="info" style="width: 20px; height: 20px;"></i>
                </button>
            </div>
        </div>

        <!-- Kotak Card (Coming Soon) -->
        <div style="background: white; border-radius: 24px; border: 1px solid #E2E8F0; padding: 24px; display: flex; flex-direction: column; opacity: 0.8; height: 320px;">
            <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 24px;">
                <div style="height: 48px; width: auto;">
                    <img src="https://upload.wikimedia.org/wikipedia/commons/4/4c/Kotak_Mahindra_Bank_logo.png" alt="Kotak Logo" style="height: 100%; object-fit: contain;">
                </div>
                <span style="background: #F8FAFC; color: #94A3B8; padding: 4px 12px; border-radius: 8px; font-size: 11px; font-weight: 800;">SOON</span>
            </div>

            <h3 style="font-size: 20px; font-weight: 800; color: #002B49; margin-bottom: 12px;">Kotak Mahindra Bank</h3>
            <p style="font-size: 14px; color: #64748B; line-height: 1.6; margin-bottom: auto;">
                Open Kotak 811 accounts for your customers. Instant KYC and account activation with premium banking benefits.
            </p>

            <div style="margin-top: 24px;">
                <button disabled style="width: 100%; background: #E2E8F0; color: #94A3B8; border: none; padding: 14px; border-radius: 12px; font-weight: 700; cursor: not-allowed;">
                    Integrating...
                </button>
            </div>
        </div>

        <!-- Axis Card (Coming Soon) -->
        <div style="background: white; border-radius: 24px; border: 1px solid #E2E8F0; padding: 24px; display: flex; flex-direction: column; opacity: 0.8; height: 320px;">
            <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 24px;">
                <div style="height: 48px; width: auto;">
                    <img src="https://upload.wikimedia.org/wikipedia/commons/thumb/1/1a/Axis_Bank_logo.svg/2560px-Axis_Bank_logo.svg.png" alt="Axis Logo" style="height: 40px; margin-top: 4px; object-fit: contain;">
                </div>
                <span style="background: #F8FAFC; color: #94A3B8; padding: 4px 12px; border-radius: 8px; font-size: 11px; font-weight: 800;">SOON</span>
            </div>

            <h3 style="font-size: 20px; font-weight: 800; color: #002B49; margin-bottom: 12px;">Axis Bank</h3>
            <p style="font-size: 14px; color: #64748B; line-height: 1.6; margin-bottom: auto;">
                ASAP Digital Savings Account opening. provide your customers with Axis Bank's wide network and digital tools.
            </p>

            <div style="margin-top: 24px;">
                <button disabled style="width: 100%; background: #E2E8F0; color: #94A3B8; border: none; padding: 14px; border-radius: 12px; font-weight: 700; cursor: not-allowed;">
                    Upcoming
                </button>
            </div>
        </div>

    </div>

    <!-- Feature Grid -->
    <div style="display: grid; grid-template-columns: repeat(4, 1fr); gap: 20px;">
        <div style="background: white; padding: 24px; border-radius: 20px; border: 1px solid #F1F5F9; text-align: center;">
            <div style="width: 50px; height: 50px; background: rgba(0, 43, 73, 0.05); border-radius: 14px; display: flex; align-items: center; justify-content: center; margin: 0 auto 16px; color: #002B49;">
                <i data-lucide="zap" style="width: 24px;"></i>
            </div>
            <h4 style="font-weight: 800; font-size: 14px; margin-bottom: 6px;">Instant Active</h4>
            <p style="font-size: 11px; color: #64748B;">Ready to use accounts</p>
        </div>
        <div style="background: white; padding: 24px; border-radius: 20px; border: 1px solid #F1F5F9; text-align: center;">
            <div style="width: 50px; height: 50px; background: rgba(0, 43, 73, 0.05); border-radius: 14px; display: flex; align-items: center; justify-content: center; margin: 0 auto 16px; color: #002B49;">
                <i data-lucide="shield-check" style="width: 24px;"></i>
            </div>
            <h4 style="font-weight: 800; font-size: 14px; margin-bottom: 6px;">Secure KYC</h4>
            <p style="font-size: 11px; color: #64748B;">RBI Compliant process</p>
        </div>
        <div style="background: white; padding: 24px; border-radius: 20px; border: 1px solid #F1F5F9; text-align: center;">
            <div style="width: 50px; height: 50px; background: rgba(16, 185, 129, 0.05); border-radius: 14px; display: flex; align-items: center; justify-content: center; margin: 0 auto 16px; color: #10B981;">
                <i data-lucide="dollar-sign" style="width: 24px;"></i>
            </div>
            <h4 style="font-weight: 800; font-size: 14px; margin-bottom: 6px;">High Payout</h4>
            <p style="font-size: 11px; color: #64748B;">Best-in-class commission</p>
        </div>
        <div style="background: white; padding: 24px; border-radius: 20px; border: 1px solid #F1F5F9; text-align: center;">
            <div style="width: 50px; height: 50px; background: rgba(0, 43, 73, 0.05); border-radius: 14px; display: flex; align-items: center; justify-content: center; margin: 0 auto 16px; color: #002B49;">
                <i data-lucide="credit-card" style="width: 24px;"></i>
            </div>
            <h4 style="font-weight: 800; font-size: 14px; margin-bottom: 6px;">Virtual Card</h4>
            <p style="font-size: 11px; color: #64748B;">Ready for online usage</p>
        </div>
    </div>
</div>

<style>
    .bank-card:hover {
        transform: translateY(-8px);
        box-shadow: 0 15px 35px rgba(0,43,73,0.08);
        border-color: #002B49 !important;
    }
    .bank-card a:hover {
        background: #004B7A !important;
        transform: scale(1.02);
    }
</style>

<script>
function showDetails(bank) {
    if(bank === 'nsdl') {
        alert('NSDL Payments Bank:\n- Zero Balance Account\n- Virtual Debit Card\n- 4-5% Interest Rate\n- Instant Withdrawal');
    }
}
</script>
@endsection
