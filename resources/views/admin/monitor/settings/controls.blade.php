@extends('layouts.dashboard')

@section('content')
<div style="margin-bottom: 30px;">
    <h1 style="font-size: 28px; font-weight: 800; color: #002B49; margin: 0;">System Control Options</h1>
    <p style="color: #64748B; font-weight: 500;">Manage platform requirements and automation behaviors</p>
</div>

<form action="{{ route('admin.monitor.settings.controls.update') }}" method="POST">
    @csrf
    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 30px;">
        <!-- Left: Financial Controls -->
        <div style="background: white; border-radius: 24px; padding: 30px; box-shadow: var(--card-shadow); border: 1px solid #F1F5F9;">
            <h3 style="margin: 0 0 25px; font-size: 18px; font-weight: 800; color: #002B49; display: flex; align-items: center; gap: 10px;">
                <i data-lucide="shield-check" style="color: #6366F1;"></i> Guardrail Settings
            </h3>
            
            <div style="display: flex; flex-direction: column; gap: 20px;">
                <div>
                    <label style="display: block; font-size: 13px; font-weight: 700; color: #64748B; margin-bottom: 8px;">Minimum Wallet Balance Required</label>
                    <div style="position: relative;">
                        <span style="position: absolute; left: 15px; top: 50%; transform: translateY(-50%); font-weight: 700; color: #94A3B8;">₹</span>
                        <input type="number" name="min_wallet" value="{{ $settings['min_wallet'] }}" style="width: 100%; padding: 12px 12px 12px 35px; border: 1px solid #E2E8F0; border-radius: 12px; font-size: 16px; font-weight: 700; color: #002B49;">
                    </div>
                </div>

                <div>
                    <label style="display: block; font-size: 13px; font-weight: 700; color: #64748B; margin-bottom: 8px;">Retailer ID Creation Charge</label>
                    <div style="position: relative;">
                        <span style="position: absolute; left: 15px; top: 50%; transform: translateY(-50%); font-weight: 700; color: #94A3B8;">₹</span>
                        <input type="number" name="retailer_charge" value="{{ $settings['retailer_charge'] }}" style="width: 100%; padding: 12px 12px 12px 35px; border: 1px solid #E2E8F0; border-radius: 12px; font-size: 16px; font-weight: 700; color: #002B49;">
                    </div>
                </div>
            </div>
        </div>

        <!-- Right: Automation Controls -->
        <div style="background: white; border-radius: 24px; padding: 30px; box-shadow: var(--card-shadow); border: 1px solid #F1F5F9;">
            <h3 style="margin: 0 0 25px; font-size: 18px; font-weight: 800; color: #002B49; display: flex; align-items: center; gap: 10px;">
                <i data-lucide="zap" style="color: #F59E0B;"></i> Intelligent Automation
            </h3>

            <div style="display: flex; flex-direction: column; gap: 25px;">
                <div style="display: flex; justify-content: space-between; align-items: center;">
                    <div>
                        <div style="font-weight: 700; color: #002B49; font-size: 15px;">Auto Approval System</div>
                        <div style="font-size: 12px; color: #64748B;">Automatically approve retailer requests if they meet KYC criteria</div>
                    </div>
                    <label class="switch-premium">
                        <input type="checkbox" name="auto_approval" {{ $settings['auto_approval'] === 'true' ? 'checked' : '' }}>
                        <span class="slider-premium"></span>
                    </label>
                </div>

                <div style="display: flex; justify-content: space-between; align-items: center;">
                    <div>
                        <div style="font-weight: 700; color: #002B49; font-size: 15px;">Auto Commission Calculation</div>
                        <div style="font-size: 12px; color: #64748B;">Calculate and credit distributor commissions instantly on success</div>
                    </div>
                    <label class="switch-premium">
                        <input type="checkbox" name="auto_comm" {{ $settings['auto_comm'] === 'true' ? 'checked' : '' }}>
                        <span class="slider-premium"></span>
                    </label>
                </div>
            </div>
        </div>
    </div>

    <div style="margin-top: 40px; text-align: right;">
        <button type="submit" style="background: #002B49; color: white; border: none; padding: 15px 40px; border-radius: 16px; font-weight: 800; font-size: 16px; cursor: pointer; box-shadow: 0 10px 20px rgba(0,43,73,0.2); transition: all 0.3s;">
            Save Configuration & Restart Services
        </button>
    </div>
</form>

<style>
    /* Premium Switch Styling */
    .switch-premium { position: relative; display: inline-block; width: 60px; height: 34px; }
    .switch-premium input { opacity: 0; width: 0; height: 0; }
    .slider-premium {
        position: absolute; cursor: pointer; top: 0; left: 0; right: 0; bottom: 0;
        background-color: #E2E8F0; transition: .4s; border-radius: 34px;
    }
    .slider-premium:before {
        position: absolute; content: ""; height: 26px; width: 26px; left: 4px; bottom: 4px;
        background-color: white; transition: .4s; border-radius: 50%;
        box-shadow: 0 2px 5px rgba(0,0,0,0.1);
    }
    input:checked + .slider-premium { background-color: #6366F1; }
    input:checked + .slider-premium:before { transform: translateX(26px); }

    button:hover { transform: translateY(-3px); box-shadow: 0 15px 25px rgba(0,43,73,0.3); }
</style>
@endsection
