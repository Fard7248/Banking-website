@extends('layouts.app', ['hideHeader' => true, 'hideFooter' => true])

@section('styles')
<style>
    @import url('https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600;800&display=swap');
    
    body {
        background: radial-gradient(circle at top right, #1e293b, #0f172a);
        font-family: 'Outfit', sans-serif;
        min-height: 100vh;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 20px;
        color: #fff;
    }

    .glass-card {
        background: rgba(255, 255, 255, 0.03);
        backdrop-filter: blur(20px);
        border: 1px solid rgba(255, 255, 255, 0.1);
        border-radius: 32px;
        width: 100%;
        max-width: 550px;
        padding: 40px;
        box-shadow: 0 40px 100px rgba(0,0,0,0.5);
        text-align: center;
    }

    /* Premium QR styles ported from TopUp */
    .qr-status-overlay {
        position: absolute; inset: 0; background: rgba(255,255,255,0.9); z-index: 10;
        display: flex; flex-direction: column; align-items: center; justify-content: center;
        backdrop-filter: blur(2px); border-radius: 12px;
    }
    .status-icon-pulse {
        width: 48px; height: 48px; border-radius: 50%; display: flex; align-items: center; justify-content: center;
        animation: pulseOrange 2s infinite; box-shadow: 0 0 15px rgba(245, 158, 11, 0.4);
    }
    .status-icon-bounce {
        width: 50px; height: 50px; border-radius: 50%; display: flex; align-items: center; justify-content: center;
        animation: dropBounce 0.6s cubic-bezier(0.175, 0.885, 0.32, 1.275) forwards;
        box-shadow: 0 10px 20px rgba(16, 185, 129, 0.3);
    }
    @keyframes pulseOrange { 0% { box-shadow: 0 0 0 0 rgba(245,158,11,0.6); } 70% { box-shadow: 0 0 0 15px rgba(245,158,11,0); } 100% { box-shadow: 0 0 0 0 rgba(245,158,11,0); } }
    @keyframes dropBounce { 0% { transform: scale(0); opacity: 0; } 50% { transform: scale(1.1); } 100% { transform: scale(1); opacity: 1; } }
    @keyframes qrSpin { 0% { transform: rotate(0deg); } 100% { transform: rotate(360deg); } }

    .amount-badge {
        background: linear-gradient(135deg, #FF6B6B, #FF8E53);
        padding: 10px 24px;
        border-radius: 50px;
        font-weight: 800;
        font-size: 1.2rem;
        display: inline-block;
        margin-bottom: 20px;
        box-shadow: 0 10px 20px rgba(255, 107, 107, 0.3);
    }

    .form-group {
        text-align: left;
        margin-bottom: 20px;
    }

    .form-group label {
        display: block;
        font-size: 13px;
        font-weight: 600;
        color: #94A3B8;
        margin-bottom: 8px;
        margin-left: 15px;
    }

    .form-control {
        width: 100%;
        background: rgba(255,255,255,0.05);
        border: 2px solid rgba(255,255,255,0.1);
        border-radius: 16px;
        padding: 14px 20px;
        color: #fff;
        font-size: 15px;
        font-weight: 500;
        transition: all 0.3s;
    }

    .form-control:focus {
        background: rgba(255,255,255,0.08);
        border-color: #FF8E53;
        outline: none;
        box-shadow: 0 0 20px rgba(255, 142, 83, 0.15);
    }

    .upload-box {
        border: 2px dashed rgba(255,255,255,0.2);
        border-radius: 16px;
        padding: 20px;
        cursor: pointer;
        transition: all 0.3s;
        text-align: center;
    }

    .upload-box:hover {
        border-color: #FF8E53;
        background: rgba(255,142,83,0.05);
    }

    .btn-submit {
        width: 100%;
        background: #fff;
        color: #0f172a;
        border: none;
        padding: 16px;
        border-radius: 16px;
        font-weight: 800;
        font-size: 16px;
        cursor: pointer;
        transition: all 0.3s;
        margin-top: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
    }

    .btn-submit:hover:not(:disabled) {
        transform: translateY(-2px);
        box-shadow: 0 15px 30px rgba(255,255,255,0.2);
    }
    
    .btn-submit:disabled {
        opacity: 0.7;
        cursor: not-allowed;
    }

    .loading-spinner {
        width: 20px;
        height: 20px;
        border: 3px solid rgba(0,0,0,0.1);
        border-top: 3px solid #000;
        border-radius: 50%;
        display: inline-block;
        animation: spin 1s linear infinite;
    }
    @keyframes spin { 0% { transform: rotate(0deg); } 100% { transform: rotate(360deg); } }
</style>
<script src="https://unpkg.com/lucide@latest"></script>
@endsection

@section('content')
<div class="glass-card">
    <div style="display: flex; justify-content: center; margin-bottom: 20px;">
        <div style="background: rgba(255,255,255,0.1); padding: 12px; border-radius: 50%;">
            <i data-lucide="shield-check" style="width: 32px; height: 32px; color: #FF8E53;"></i>
        </div>
    </div>
    
    <h1 style="font-size: 24px; font-weight: 800; margin-bottom: 10px;">ID Activation Fee</h1>
    <p style="color: #94A3B8; font-size: 14px;">Scan the QR code to pay manually and upload proof.</p>

    @php
        $upiId = \App\Models\SystemSetting::get('manual_payment_upi_id', '');
        $qrName = \App\Models\SystemSetting::get('manual_payment_qr_name', 'Bharat Banking');
        $amount = $regData['amount'];
    @endphp

    <div class="amount-badge">₹{{ number_format($amount, 2) }}</div>

    <div style="display: flex; gap: 20px; margin-bottom: 30px;">
        <!-- Left: Premium QR -->
        <div style="flex: 1; min-width: 220px; text-align: center; background: white; padding: 20px; border-radius: 20px; border: 1px solid #F1F5F9;">
            <span style="background: #002B49; color: white; padding: 4px 12px; border-radius: 20px; font-size: 10px; font-weight: 800; text-transform: uppercase; letter-spacing: 1px;">Scan & Pay Offline</span>
            
            <div id="manual_qr_wrapper" style="position: relative; margin: 15px auto; width: 160px; height: 160px; background: white; padding: 6px; border-radius: 15px; box-shadow: 0 4px 15px rgba(0,0,0,0.05); overflow: hidden;">
                <img id="manual_qr_img" src="" style="width: 100%; height: 100%; object-fit: contain; transition: opacity 0.4s ease; display: block;" onload="this.style.opacity='1'; document.getElementById('qr-loader').style.display='none';" onerror="document.getElementById('qr-loader').innerHTML='<div style=\'font-size:10px;color:#EF4444;font-weight:700;text-align:center;padding:10px;\'>QR Error<br><button type=\'button\' onclick=\'initiateSession()\' style=\'margin-top:5px;background:#002B49;color:white;border:none;padding:4px 8px;border-radius:5px;font-size:9px;cursor:pointer;\'>Retry</button></div>';">
                
                <!-- QR Loader -->
                <div id="qr-loader" style="position: absolute; inset: 0; display: flex; align-items: center; justify-content: center; background: #FFF;">
                    <div style="width: 30px; height: 30px; border: 3px solid #E2E8F0; border-top-color: #002B49; border-radius: 50%; animation: qrSpin 0.8s linear infinite;"></div>
                </div>

                <!-- Status Overlays -->
                <div id="qr-overlay-pending" class="qr-status-overlay" style="display: none;">
                    <div class="status-icon-pulse" style="background: #F59E0B;">
                        <i data-lucide="clock" style="color: white; width: 20px;"></i>
                    </div>
                    <span style="color: #002B49; font-size: 10px; font-weight: 800; margin-top: 8px;">VERIFYING...</span>
                </div>

                <div id="qr-overlay-success" class="qr-status-overlay" style="display: none;">
                    <div class="status-icon-bounce" style="background: #10B981;">
                        <i data-lucide="check" style="color: white; width: 20px;"></i>
                    </div>
                    <span style="color: #10B981; font-size: 10px; font-weight: 800; margin-top: 8px;">VERIFIED!</span>
                    <div style="position: absolute; top: 6px; right: 6px; background: #10B981; color: white; padding: 2px 6px; border-radius: 20px; font-size: 8px; font-weight: 900;">SECURE</div>
                </div>

                <div id="qr-overlay-failed" class="qr-status-overlay" style="display: none;">
                    <div style="width: 40px; height: 40px; background: #EF4444; border-radius: 50%; display: flex; align-items: center; justify-content: center; box-shadow: 0 10px 20px rgba(239, 68, 68, 0.3);">
                        <i data-lucide="x" style="color: white; width: 20px;"></i>
                    </div>
                    <span style="color: #EF4444; font-size: 10px; font-weight: 800; margin-top: 8px;">REJECTED</span>
                </div>

                <div id="qr-overlay-expired" class="qr-status-overlay" style="display: none;">
                    <i data-lucide="alert-triangle" style="color: #94A3B8; width: 30px; margin-bottom: 8px;"></i>
                    <span style="color: #64748B; font-size: 10px; font-weight: 800;">SESSION EXPIRED</span>
                    <button type="button" onclick="initiateSession()" style="margin-top: 8px; background: #002B49; color: white; border: none; padding: 4px 10px; border-radius: 10px; font-size: 9px; font-weight: 700; cursor: pointer;">Refresh QR</button>
                </div>
            </div>

            <div id="manual-timer" style="display: none; margin-bottom: 8px;">
                <div style="display: flex; align-items: center; justify-content: center; gap: 4px; color: #64748B; font-size: 10px; font-weight: 700;">
                    <i data-lucide="timer" style="width: 12px;"></i>
                    <span>Session Expires: <span id="manual_countdown" style="color: #EF4444;">15:00</span></span>
                </div>
            </div>

            <div style="font-size: 13px; font-weight: 900; color: #002B49; margin-bottom: 2px;" id="manual_display_name"></div>
            <div style="font-size: 10px; color: #64748B; font-weight: 600; line-height: 1.4;">
                {!! \App\Models\SystemSetting::get('manual_payment_instructions', 'Scan & Pay, then upload UTR.') !!}
            </div>
        </div>

        <!-- Right: Inputs -->
        <div style="flex: 1; display: flex; flex-direction: column;">
            <form id="manual-reg-form" data-no-loader="true" style="display: flex; flex-direction: column; h-full;">
                @csrf
                <div class="form-group">
                    <label>Transaction ID (UTR)</label>
                    <input type="text" id="utr" name="utr" class="form-control" placeholder="12 digit UTR number" maxlength="12" required>
                </div>

                <div class="form-group" style="flex: 1;">
                    <label>Payment Screenshot</label>
                    <input type="file" id="screenshot" name="screenshot" accept="image/*" style="display: none;" onchange="updateFileLabel(this)" required>
                    <div class="upload-box" onclick="document.getElementById('screenshot').click()" id="upload-label" style="height: calc(100% - 30px); display: flex; flex-direction: column; align-items: center; justify-content: center;">
                        <i data-lucide="upload-cloud" style="width: 24px; height: 24px; margin-bottom: 8px; color: #94A3B8;"></i>
                        <div style="font-size: 13px; color: #94A3B8;">Tap to upload payment proof</div>
                    </div>
                </div>

                <button type="submit" class="btn-submit" id="submit-btn"><span id="btn-text">Submit Payment Proof</span></button>
            </form>
        </div>
    </div>

    <div style="margin-top: 25px;">
        <a href="{{ route('login') }}" style="color: #94A3B8; text-decoration: none; font-size: 13px; font-weight: 600;">
            <i data-lucide="arrow-left" style="width: 14px; vertical-align: middle; margin-right: 5px;"></i>
            Cancel and Return to Login
        </a>
    </div>
</div>

<script>
    lucide.createIcons();

    let currentOrderId = null;
    let manualPollingInterval = null;
    let countdownInterval = null;
    const manualUpiId = "{{ $upiId }}";
    const manualQrName = "{{ $qrName }}";
    const amount = {{ $amount }};

    function updateFileLabel(input) {
        const label = document.getElementById('upload-label');
        if (input.files && input.files[0]) {
            label.innerHTML = `
                <i data-lucide="check-circle" style="width: 24px; height: 24px; margin-bottom: 8px; color: #4ADE80;"></i>
                <div style="font-size: 13px; color: #4ADE80; font-weight: 700;">${input.files[0].name}</div>
            `;
            lucide.createIcons();
        }
    }

    // Initialize session on load
    window.onload = function() {
        initiateSession();
    };

    async function initiateSession() {
        if(currentOrderId) return;
        document.getElementById('qr-loader').style.display = 'flex';
        document.getElementById('manual_qr_img').style.opacity = '0';

        try {
            // Using the global initiate endpoint; will create a generic pending session
            const response = await fetch('{{ route("register.payment.manual.initiate") }}', {
                method: 'POST',
                headers: { 
                    'Content-Type': 'application/json', 
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}' 
                },
                body: JSON.stringify({ amount: amount })
            });
            const data = await response.json();
            if(data.success) {
                currentOrderId = data.order_id;
                generateQR(data.amount);
                startCountdown(data.expires_at);
                startPolling();
                document.getElementById('manual-timer').style.display = 'block';
            } else {
                throw new Error(data.message || 'Failed to initiate session');
            }
        } catch (err) { 
            console.error('Session init error:', err);
            document.getElementById('qr-loader').innerHTML = `<div style="font-size: 10px; color: #EF4444; font-weight: 700; text-align: center; padding: 10px;">Connection Error<br><button type="button" onclick="initiateSession()" style="margin-top: 5px; background: #002B49; color: white; border: none; padding: 4px 8px; border-radius: 5px; font-size: 9px; cursor: pointer;">Retry</button></div>`;
        }
    }

    function generateQR(amount) {
        if (!manualUpiId || manualUpiId.trim() === '') {
            document.getElementById('qr-loader').style.display = 'none';
            document.getElementById('manual_display_name').innerText = 'UPI Config Missing';
            document.getElementById('manual_qr_img').src = 'https://api.qrserver.com/v1/create-qr-code/?size=160x160&data=Missing';
            return;
        }
        const upiLink = `upi://pay?pa=${manualUpiId}&pn=${encodeURIComponent(manualQrName)}&am=${amount}&cu=INR`;
        const qrUrl = `https://api.qrserver.com/v1/create-qr-code/?size=250x250&data=${encodeURIComponent(upiLink)}`;
        document.getElementById('manual_qr_img').src = qrUrl;
        document.getElementById('manual_display_name').innerText = manualQrName || manualUpiId;
        document.getElementById('manual_qr_img').style.opacity = '0'; 
        
        document.querySelectorAll('.qr-status-overlay').forEach(el => el.style.display = 'none');
    }

    function startCountdown(expiresAt) {
        clearInterval(countdownInterval);
        const expiry = new Date(expiresAt).getTime();
        const display = document.getElementById('manual_countdown');

        countdownInterval = setInterval(() => {
            const now = new Date().getTime();
            const diff = expiry - now;
            if(diff <= 0) {
                clearInterval(countdownInterval);
                display.innerText = "00:00";
                showOverlay('expired');
                return;
            }
            const mins = Math.floor((diff % (1000 * 60 * 60)) / (1000 * 60));
            const secs = Math.floor((diff % (1000 * 60)) / 1000);
            display.innerText = `${mins.toString().padStart(2,'0')}:${secs.toString().padStart(2,'0')}`;
        }, 1000);
    }

    function showOverlay(status) {
        document.querySelectorAll('.qr-status-overlay').forEach(el => el.style.display = 'none');
        const overlay = document.getElementById(`qr-overlay-${status}`);
        if(overlay) {
            overlay.style.display = 'flex';
            document.getElementById('manual_qr_img').style.filter = 'blur(4px)';
            lucide.createIcons();
        }
        if(status === 'success') {
            document.getElementById('manual_qr_wrapper').style.border = '4px solid #10B981';
            const btnText = document.getElementById('btn-text');
            if(btnText) btnText.innerHTML = '<i data-lucide="check-circle" style="width:20px;"></i> VERIFIED';
            document.getElementById('submit-btn').disabled = true;
            document.getElementById('submit-btn').style.background = '#10B981';
            document.getElementById('submit-btn').style.color = '#fff';
            lucide.createIcons();
        } else if(status === 'expired') {
            document.getElementById('submit-btn').disabled = true;
        }
    }

    function redirectSuccess() {
        const overlay = document.createElement('div');
        overlay.style.cssText = 'position:fixed;inset:0;z-index:99999;display:flex;flex-direction:column;align-items:center;justify-content:center;gap:20px;background:linear-gradient(135deg,#1e293b 0%,#002B49 100%);color:white;';
        overlay.innerHTML = `
            <div style="width:80px;height:80px;border-radius:50%;background:rgba(255,255,255,0.15);display:flex;align-items:center;justify-content:center;">
                <svg viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="3" style="width:45px;"><path d="M20 6L9 17l-5-5" stroke-linecap="round" stroke-linejoin="round"/></svg>
            </div>
            <div style="font-size:24px;font-weight:900;">Verification Successful!</div>
            <div style="font-size:14px;opacity:0.8;">Redirecting to Login...</div>
        `;
        document.body.appendChild(overlay);
        setTimeout(() => window.location.href = "{{ route('login') }}", 2500);
    }

    function redirectReview() {
        const overlay = document.createElement('div');
        overlay.style.cssText = 'position:fixed;inset:0;z-index:99999;display:flex;flex-direction:column;align-items:center;justify-content:center;gap:20px;background:linear-gradient(135deg,#002B49 0%,#0F172A 100%);color:white;text-align:center;padding:20px;';
        overlay.innerHTML = `
            <div style="width:80px;height:80px;border-radius:50%;background:rgba(255,255,255,0.1);display:flex;align-items:center;justify-content:center;margin-bottom:10px;">
                <i data-lucide="clock" style="width:45px; height:45px; color:#FBBF24;"></i>
            </div>
            <div style="font-size:32px;font-weight:900;color:#FBBF24;">Request Sent for Admin Review!</div>
            <div style="font-size:16px;opacity:0.9;max-width:500px;line-height:1.5;">Your payment proof has been successfully submitted. It is currently under review.</div>
            <div style="font-size:14px;opacity:0.7;max-width:500px;line-height:1.5;margin-top:10px;">Once approved, your ID and Password will be sent to your Email and WhatsApp automatically.</div>
            <div class="loading-spinner" style="margin-top:20px; border-top-color:#FBBF24;"></div>
        `;
        document.body.appendChild(overlay);
        lucide.createIcons();
        setTimeout(() => window.location.href = "{{ route('login') }}?status=review", 4000);
    }

    function startPolling() {
        clearInterval(manualPollingInterval);
        manualPollingInterval = setInterval(async () => {
            if(!currentOrderId) return;
            try {
                const response = await fetch(`{{ url('/register/payment/manual/status') }}/${currentOrderId}`);
                const data = await response.json();
                if(data.success) {
                    if(data.status === 'verified') {
                        clearInterval(manualPollingInterval);
                        clearInterval(countdownInterval);
                        showOverlay('success');
                        setTimeout(redirectSuccess, 1500);
                    } else if(data.status === 'rejected') {
                        clearInterval(manualPollingInterval);
                        showOverlay('failed');
                        alert('Your payment was rejected. Please contact support.');
                    } else if(data.status === 'expired') {
                        clearInterval(manualPollingInterval);
                        showOverlay('expired');
                    } else if(data.is_submitted) {
                        showOverlay('pending');
                    }
                }
            } catch (err) {}
        }, 3000);
    }

    document.getElementById('manual-reg-form').onsubmit = async function(e) {
        e.preventDefault();
        const btn = document.getElementById('submit-btn');
        const utr = document.getElementById('utr').value;
        const screen = document.getElementById('screenshot').files[0];

        if (!currentOrderId) return alert('Session not ready. Please refresh.');
        if (!utr || utr.length < 10) return alert('Please enter a valid Transaction ID.');
        if (!screen) return alert('Please upload the payment screenshot.');

        btn.disabled = true;
        document.getElementById('btn-text').innerHTML = '<span class="loading-spinner" style="border-top-color:#fff"></span> Submitting...';

        const formData = new FormData(this);
        formData.append('order_id', currentOrderId); // Pass order ID

        try {
            const response = await fetch("{{ route('register.payment.manual.submit') }}", {
                method: 'POST',
                headers: {
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: formData
            });

            const data = await response.json();

            if (data.success) {
                btn.style.background = '#4ADE80';
                btn.style.color = '#fff';
                document.getElementById('btn-text').innerHTML = '<i data-lucide="check-circle" style="width:20px;"></i> PROOF SUBMITTED!';
                lucide.createIcons();
                showOverlay('pending');
                setTimeout(redirectReview, 1000);
            } else {
                const errorMsg = data.errors ? Object.values(data.errors).flat().join('\n') : (data.message || 'Submission failed.');
                alert(errorMsg);
                btn.disabled = false;
                document.getElementById('btn-text').innerHTML = 'Submit Payment Proof';
            }
        } catch (err) {
            alert('Connection error. Please try again.');
            btn.disabled = false;
            document.getElementById('btn-text').innerHTML = 'Submit Payment Proof';
        }
    };
</script>
@endsection
