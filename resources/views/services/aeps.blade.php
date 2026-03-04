@extends('layouts.dashboard')

@section('title', 'AEPS Service Hub')

@section('content')
<div class="service-container" style="max-width: 1200px; margin: 0 auto; padding-top: 20px;">
    
    <!-- Top Navigation Tabs -->
    <div style="background: white; border-radius: 12px; padding: 2px; display: flex; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05); margin-bottom: 30px; border: 1px solid #E2E8F0; overflow-x: auto;">
        @foreach(['Withdraw', 'Balance Enquiry', 'Mini Statement', 'Cash Deposit', 'Aadhaar Pay', 'Wallet Settlement'] as $index => $tab)
            <button class="aeps-tab {{ $index === 0 ? 'active' : '' }}" onclick="switchTab(this, '{{ Str::slug($tab) }}')">
                <i data-lucide="{{ $index === 0 ? 'banknote' : ($index === 1 ? 'search' : ($index === 2 ? 'file-text' : ($index === 3 ? 'landmark' : ($index === 4 ? 'fingerprint' : 'wallet')))) }}" style="width: 16px;"></i>
                {{ $tab }}
            </button>
        @endforeach
    </div>

    <!-- Channel Status Cards -->
    <div style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 20px; margin-bottom: 30px;">
        <div class="channel-card pending" style="border-radius: 15px; padding: 20px; background: white; border: 1px solid #E2E8F0; position: relative; overflow: hidden;">
            <div style="position: absolute; left: 0; top: 0; bottom: 0; width: 4px; background: #F59E0B;"></div>
            <div style="display: flex; justify-content: space-between; align-items: flex-start;">
                <span class="channel-label" style="font-size: 10px; font-weight: 800; color: #94A3B8; text-transform: uppercase;">CHANNEL 1</span>
                <span style="font-size: 10px; font-weight: 800; color: #F59E0B;">Pending</span>
            </div>
            <div style="margin-top: 15px; color: #F59E0B; font-size: 13px; font-weight: 700; display: flex; align-items: center; gap: 8px;">
                <i data-lucide="alert-triangle" style="width: 16px;"></i> 2FA Pending
            </div>
        </div>
        <div class="channel-card active" style="border-radius: 15px; padding: 20px; background: white; border: 1px solid #E2E8F0; position: relative; overflow: hidden;">
            <div style="position: absolute; left: 0; top: 0; bottom: 0; width: 4px; background: #10B981;"></div>
            <div style="display: flex; justify-content: space-between; align-items: flex-start;">
                <span class="channel-label" style="font-size: 10px; font-weight: 800; color: #94A3B8; text-transform: uppercase;">CHANNEL 2</span>
                <span style="font-size: 10px; font-weight: 800; color: #10B981;">Active</span>
            </div>
            <div style="margin-top: 15px; color: #10B981; font-size: 13px; font-weight: 700; display: flex; align-items: center; gap: 8px;">
                <i data-lucide="check" style="width: 16px;"></i> 2FA Done
            </div>
        </div>
        <div class="channel-card active" style="border-radius: 15px; padding: 20px; background: white; border: 1px solid #E2E8F0; position: relative; overflow: hidden;">
            <div style="position: absolute; left: 0; top: 0; bottom: 0; width: 4px; background: #10B981;"></div>
            <div style="display: flex; justify-content: space-between; align-items: flex-start;">
                <span class="channel-label" style="font-size: 10px; font-weight: 800; color: #94A3B8; text-transform: uppercase;">CHANNEL 3</span>
                <span style="font-size: 10px; font-weight: 800; color: #10B981;">Active</span>
            </div>
            <div style="margin-top: 15px; color: #10B981; font-size: 13px; font-weight: 700; display: flex; align-items: center; gap: 8px;">
                <i data-lucide="check" style="width: 16px;"></i> 2FA Done
            </div>
        </div>
    </div>

    <!-- Main Content Area -->
    <div style="display: grid; grid-template-columns: 1.6fr 1fr; gap: 30px;">
        
        <!-- Form Panel -->
        <div style="background: white; border-radius: 24px; padding: 40px; border: 1px solid #E2E8F0; box-shadow: 0 10px 30px rgba(0,0,0,0.02);">
            
            <!-- Bank Selection -->
            <div style="display: flex; justify-content: center; gap: 20px; margin-bottom: 45px;">
                @foreach([
                    ['name' => 'State Bank of India', 'abbr' => 'SB'],
                    ['name' => 'India Post Payment Bank', 'abbr' => 'IP'],
                    ['name' => 'Indian bank', 'abbr' => 'IB'],
                    ['name' => 'Punjab National Bank', 'abbr' => 'PN'],
                    ['name' => 'Bank of India', 'abbr' => 'BO']
                ] as $bank)
                <div class="bank-item" style="text-align: center; cursor: pointer; display: flex; flex-direction: column; align-items: center; gap: 8px;">
                    <div class="bank-logo-container" style="width: 55px; height: 55px; border-radius: 14px; background: white; border: 1px solid #F1F5F9; box-shadow: 0 4px 10px rgba(0,0,0,0.03); display: flex; align-items: center; justify-content: center; transition: all 0.3s ease;">
                        <div style="width: 80%; height: 80%; background: #F8FAFC; border-radius: 10px; display: flex; align-items: center; justify-content: center; color: #002B49; font-size: 16px; font-weight: 800; letter-spacing: -0.5px;">
                            {{ $bank['abbr'] }}
                        </div>
                    </div>
                    <span style="font-size: 9px; font-weight: 700; color: #475569; max-width: 70px; line-height: 1.1;">{{ $bank['name'] }}</span>
                </div>
                @endforeach
            </div>

            <form id="aeps-main-form">
                <style>
                    .form-row { display: grid; grid-template-columns: 1fr 1fr; gap: 25px; margin-bottom: 25px; }
                    .form-group label { display: block; font-size: 10px; font-weight: 800; color: #94A3B8; text-transform: uppercase; margin-bottom: 8px; letter-spacing: 0.5px; }
                    .aeps-input-container { position: relative; display: flex; align-items: center; }
                    .aeps-input-container i { position: absolute; left: 15px; color: #94A3B8; width: 18px; }
                    .aeps-field { 
                        width: 100%; 
                        padding: 14px 15px 14px 45px; 
                        border: 1px solid #E2E8F0; 
                        border-radius: 12px; 
                        font-size: 13px; 
                        font-weight: 600; 
                        color: #1E293B; 
                        outline: none; 
                        transition: all 0.3s;
                        background: white;
                    }
                    .aeps-field:focus { border-color: var(--primary); box-shadow: 0 0 0 4px rgba(0, 43, 73, 0.05); }
                </style>

                <div class="form-row">
                    <div class="form-group">
                        <label>SELECT BANK</label>
                        <div class="aeps-input-container">
                            <i data-lucide="landmark"></i>
                            <input type="text" placeholder="Search Other Banks" class="aeps-field">
                        </div>
                    </div>
                    <div class="form-group">
                        <label>AADHAAR NUMBER / VID</label>
                        <div class="aeps-input-container">
                            <i data-lucide="contact-2"></i>
                            <input type="text" maxlength="12" placeholder="Enter Aadhaar Number / VID" class="aeps-field">
                        </div>
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label>MOBILE</label>
                        <div class="aeps-input-container">
                            <i data-lucide="smartphone"></i>
                            <input type="text" maxlength="10" placeholder="Enter 10 Digit Mobile Number" class="aeps-field">
                        </div>
                    </div>
                    <div class="form-group">
                        <label>AMOUNT</label>
                        <div class="aeps-input-container">
                            <span style="position: absolute; left: 15px; color: #1e293b; font-weight: 800; font-size: 16px;">₹</span>
                            <input type="number" placeholder="Enter Amount" class="aeps-field" style="padding-left: 35px;">
                        </div>
                    </div>
                </div>

                <div style="display: flex; gap: 10px; margin-bottom: 30px;">
                    @foreach(['500', '1000', '2000', '3000', '5000'] as $amt)
                        <button type="button" class="preset-btn" onclick="setAepsAmount({{ $amt }})">₹{{ $amt }}</button>
                    @endforeach
                </div>

                <div style="display: flex; align-items: center; gap: 10px; margin-bottom: 30px;">
                    <input type="checkbox" id="aeps-consent" style="width: 18px; height: 18px; cursor: pointer;">
                    <label for="aeps-consent" style="font-size: 12px; color: #64748B; font-weight: 600;">I Accept the <a href="#" style="color: var(--primary); text-decoration: none; font-weight: 700;">Aadhaar Consent</a> | <a href="#" style="color: var(--primary); text-decoration: none; font-weight: 700;">Advisory</a></label>
                </div>

                <button type="button" onclick="submitAeps()" class="aeps-submit-btn">SCAN FINGER</button>
            </form>
        </div>

        <!-- Sidebar Panel -->
        <div style="display: flex; flex-direction: column; gap: 25px;">
            
            <!-- Device Interaction -->
            <div style="background: white; border-radius: 20px; padding: 35px; border: 1px solid #E2E8F0; text-align: center; box-shadow: 0 10px 30px rgba(0,0,0,0.02);">
                <div style="position: relative; width: 140px; height: 140px; margin: 0 auto 25px; display: flex; align-items: center; justify-content: center;">
                    <img src="https://m.media-amazon.com/images/I/41Dq9qM2vXL._SL1000_.jpg" alt="Biometric Device" 
                         style="width: 100%; height: 100%; object-fit: contain; filter: drop-shadow(0 10px 15px rgba(0,0,0,0.1));"
                         onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
                    <div style="display: none; width: 100%; height: 100%; align-items: center; justify-content: center; background: #F8FAFC; border-radius: 20px; color: #94A3B8;">
                        <i data-lucide="cpu" style="width: 60px; height: 60px;"></i>
                    </div>
                    <div id="status-pulse-red" style="position: absolute; top: 15px; right: 35px; width: 8px; height: 8px; background: #EF4444; border-radius: 50%; box-shadow: 0 0 10px rgba(239, 68, 68, 0.8);"></div>
                </div>

                <h4 style="font-size: 15px; font-weight: 800; color: #EF4444; margin-bottom: 25px; text-transform: capitalize;">Not Connected</h4>

                <div style="text-align: left;">
                    <label style="display: block; font-size: 10px; font-weight: 800; color: #94A3B8; text-transform: uppercase; margin-bottom: 10px; letter-spacing: 0.5px;">DEVICE</label>
                    <div style="position: relative; display: flex; align-items: center;">
                        <i data-lucide="cpu" style="position: absolute; left: 15px; color: #94A3B8; width: 18px;"></i>
                        <select class="aeps-field" style="appearance: none;">
                            <option>Mantra Authentication Vendor Device</option>
                            <option>Morpho Precision L0</option>
                            <option>Startek FM220</option>
                        </select>
                        <i data-lucide="refresh-cw" style="position: absolute; right: 15px; color: #94A3B8; width: 16px; cursor: pointer;"></i>
                    </div>
                </div>
            </div>

            <!-- Support Link -->
            <a href="#" style="background: var(--primary); border-radius: 20px; padding: 25px; display: flex; align-items: center; gap: 15px; text-decoration: none; transition: all 0.3s;">
                <div style="width: 45px; height: 45px; background: rgba(255,255,255,0.1); border-radius: 50%; display: flex; align-items: center; justify-content: center; color: white;">
                    <i data-lucide="headphone-off" style="width: 22px;"></i>
                </div>
                <div>
                    <h5 style="margin: 0; color: white; font-size: 14px; font-weight: 800;">Need AEPS Support?</h5>
                    <p style="margin: 2px 0 0; color: rgba(255,255,255,0.6); font-size: 11px; font-weight: 600;">Contact our technical desk</p>
                </div>
                <i data-lucide="chevron-right" style="margin-left: auto; color: rgba(255,255,255,0.4); width: 20px;"></i>
            </a>

        </div>
    </div>
</div>

@section('styles')
<style>
    .aeps-tab {
        flex: 1;
        padding: 14px 10px;
        border: none;
        background: transparent;
        color: #64748B;
        font-weight: 800;
        font-size: 12px;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        border-radius: 8px;
        transition: all 0.2s;
        white-space: nowrap;
        border: 1px solid transparent;
    }
    .aeps-tab.active {
        background: #F8FAFC;
        color: var(--primary);
        border: 1px solid #E2E8F0;
        box-shadow: 0 4px 10px rgba(0,0,0,0.03);
    }

    .preset-btn {
        flex: 1;
        padding: 12px;
        border: 1px solid #E2E8F0;
        background: #F8FAFC;
        border-radius: 10px;
        font-size: 12px;
        font-weight: 800;
        color: #475569;
        cursor: pointer;
        transition: all 0.2s;
    }
    .preset-btn:hover { border-color: var(--primary); color: var(--primary); background: white; }

    .aeps-submit-btn {
        width: 100%;
        background: #002B49;
        color: white;
        border: none;
        padding: 20px;
        border-radius: 15px;
        font-weight: 800;
        font-size: 14px;
        letter-spacing: 1px;
        cursor: pointer;
        transition: all 0.3s;
        box-shadow: 0 10px 20px rgba(0, 43, 73, 0.15);
        text-transform: uppercase;
    }
    .aeps-submit-btn:hover { transform: translateY(-2px); box-shadow: 0 15px 30px rgba(0, 43, 73, 0.25); }

    .bank-item:hover div { border-color: var(--primary) !important; transform: scale(1.05); }
    .bank-item div { transition: all 0.3s ease; }
</style>
@endsection

@section('scripts')
<script>
    function setAepsAmount(amt) {
        document.querySelector('input[type="number"]').value = amt;
    }

    function switchTab(btn, slug) {
        document.querySelectorAll('.aeps-tab').forEach(t => t.classList.remove('active'));
        btn.classList.add('active');
    }

    function submitAeps() {
        // Form submission logic with Swal alert or similar
        const amount = document.querySelector('input[type="number"]').value;
        if(!amount) {
            alert('Please enter amount');
            return;
        }
        
        // Show scanning animation...
        const btn = document.querySelector('.aeps-submit-btn');
        const originalText = btn.innerText;
        btn.innerText = 'WAITING FOR FINGER SCAN...';
        btn.style.opacity = '0.7';
        btn.disabled = true;

        setTimeout(() => {
            alert('Transaction Successful!\nAmount: ₹' + amount + '\nTXID: AEPS' + Math.random().toString(36).substr(2, 9).toUpperCase());
            btn.innerText = originalText;
            btn.style.opacity = '1';
            btn.disabled = false;
        }, 3000);
    }
</script>
@endsection
@endsection
