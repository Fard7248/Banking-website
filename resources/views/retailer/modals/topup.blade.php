<div id="topupModal" style="display: none; position: fixed; z-index: 10000; left: 0; top: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.6); backdrop-filter: blur(15px);">
    <div class="premium-payment-modal" style="background: white; margin: 2% auto; border-radius: 35px; width: 850px; max-width: 95%; max-height: 92vh; overflow-y: auto; box-shadow: 0 50px 100px -20px rgba(0,0,0,0.3); animation: modalIn 0.5s cubic-bezier(0.16, 1, 0.3, 1); border: 1px solid rgba(255,255,255,0.8); scrollbar-width: thin; scrollbar-color: #002B49 transparent;">
        
        <!-- Header -->
        <div style="background: linear-gradient(135deg, #002B49 0%, #001A2C 100%); padding: 30px; position: relative;">
            <div style="display: flex; justify-content: space-between; align-items: center;">
                <div style="display: flex; align-items: center; gap: 15px;">
                    <div style="width: 45px; height: 45px; background: rgba(255,255,255,0.1); border-radius: 12px; display: flex; align-items: center; justify-content: center; backdrop-filter: blur(5px);">
                        <i data-lucide="zap" style="color: #FF5C00; width: 22px; height: 22px;"></i>
                    </div>
                    <div>
                        <h2 style="font-size: 20px; font-weight: 900; color: white; margin: 0; letter-spacing: -0.5px;">Premium Payment Hub</h2>
                        <p style="margin:2px 0 0; font-size: 11px; color: rgba(255,255,255,0.6); font-weight: 600;">Full Advanced Payment Structure Active</p>
                    </div>
                </div>
                <button onclick="closeTopupModal()" style="background: rgba(255,255,255,0.1); border: none; cursor: pointer; color: white; width: 40px; height: 40px; border-radius: 50%; display: flex; align-items: center; justify-content: center; transition: all 0.3s;"><i data-lucide="x" style="width: 20px;"></i></button>
            </div>
            
            <div style="margin-top: 30px; display: flex; gap: 15px;">
                <div class="payment-stat">
                    <span class="stat-label">Smart Retry</span>
                    <span class="stat-status active">ACTIVE</span>
                </div>
                <div class="payment-stat">
                    <span class="stat-label">Partial Pay</span>
                    <span class="stat-status">SUPPORTED</span>
                </div>
                <div class="payment-stat">
                    <span class="stat-label">Secured by</span>
                    <span class="stat-status" style="color: #FF5C00;">BharatPay</span>
                </div>
            </div>
        </div>

        <div style="padding: 30px;">
            <form id="topupForm" data-no-loader="true">
                @csrf
                <div style="margin-bottom: 30px;">
                    <label style="display: block; font-size: 13px; font-weight: 800; color: #002B49; margin-bottom: 12px; text-transform: uppercase; letter-spacing: 1px;">Deposit Amount (₹)</label>
                    <div style="position: relative; display: flex; align-items: center;">
                        <span style="position: absolute; left: 20px; font-size: 28px; font-weight: 900; color: #002B49;">₹</span>
                        <input type="number" id="topupAmount" name="amount" min="10" value="500" 
                            style="width: 100%; background: #F8FAFC; border: 2px solid #E2E8F0; padding: 20px 20px 20px 55px; border-radius: 18px; font-size: 36px; font-weight: 900; color: #002B49; outline: none; transition: all 0.4s; box-shadow: inset 0 2px 4px rgba(0,0,0,0.02);" required>
                    </div>
                </div>

                <!-- Payment Methods Grid -->
                <div style="margin-bottom: 35px;">
                    <label style="display: block; font-size: 14px; font-weight: 800; color: #002B49; margin-bottom: 15px; text-transform: uppercase; letter-spacing: 1px;">Select Core Method</"label>
                    <div class="method-grid">
                        <div class="p-method active" onclick="selectAdvancedMethod('intent')">
                            <div class="m-icon"><i data-lucide="smartphone"></i></div>
                            <span class="m-name">UPI Intent</span>
                            <span class="m-desc">Fast App Pay</span>
                        </div>
                        <div class="p-method" onclick="selectAdvancedMethod('qr')">
                            <div class="m-icon"><i data-lucide="qr-code"></i></div>
                            <span class="m-name">Dynamic QR</span>
                            <span class="m-desc">Scan & Verify</span>
                        </div>
                        <div class="p-method" onclick="selectAdvancedMethod('collect')">
                            <div class="m-icon"><i data-lucide="mail"></i></div>
                            <span class="m-name">UPI Collect</span>
                            <span class="m-desc">VPA Request</span>
                        </div>
                        <div class="p-method" onclick="selectAdvancedMethod('subs')">
                            <div class="m-icon"><i data-lucide="refresh-cw"></i></div>
                            <span class="m-name">Autopay</span>
                            <span class="m-desc">Recurring</span>
                        </div>
                        <div class="p-method" onclick="selectAdvancedMethod('manual')">
                            <div class="m-icon"><i data-lucide="banknote"></i></div>
                            <span class="m-name">Manual</span>
                            <span class="m-desc">Offline QR</span>
                        </div>
                    </div>
                </div>

                <!-- Manual Payment Area -->
                <div id="manual-input-area" style="display: none; background: #F8FAFC; border-radius: 25px; padding: 20px; margin-top: 20px; border: 1px solid #E2E8F0;">
                    <div style="display: grid; grid-template-columns: 320px 1fr; gap: 30px; align-items: start;">
                        <!-- Left: QR Code -->
                        <div style="text-align: center; background: white; padding: 20px; border-radius: 20px; border: 1px solid #F1F5F9;">
                            <span style="background: #002B49; color: white; padding: 4px 12px; border-radius: 20px; font-size: 10px; font-weight: 800; text-transform: uppercase; letter-spacing: 1px;">Scan & Pay Offline</span>
                            <div id="manual_qr_wrapper" style="position: relative; margin: 15px auto; width: 180px; height: 180px; background: white; padding: 8px; border-radius: 15px; box-shadow: 0 4px 15px rgba(0,0,0,0.05); overflow: hidden;">
                                <img id="manual_qr_img" src="" style="width: 100%; height: 100%; object-fit: contain; transition: opacity 0.4s ease; display: block;" onload="this.style.opacity='1'; document.getElementById('qr-loader').style.display='none';" onerror="document.getElementById('qr-loader').innerHTML='<div style=\'font-size:10px;color:#EF4444;font-weight:700;text-align:center;padding:10px;\'>QR Error<br><button type=\'button\' onclick=\'initiateManualSession()\' style=\'margin-top:5px;background:#002B49;color:white;border:none;padding:4px 8px;border-radius:5px;font-size:9px;cursor:pointer;\'>Retry</button></div>';">
                                
                                <!-- QR Loader -->
                                <div id="qr-loader" style="position: absolute; inset: 0; display: flex; align-items: center; justify-content: center; background: #F8FAFC;">
                                    <div style="width: 30px; height: 30px; border: 3px solid #E2E8F0; border-top-color: #002B49; border-radius: 50%; animation: qrSpin 0.8s linear infinite;"></div>
                                </div>

                                <!-- Status Overlays -->
                                <div id="qr-overlay-pending" class="qr-status-overlay" style="display: none; background: rgba(255, 255, 255, 0.85); flex-direction: column;">
                                    <div class="status-icon-pulse" style="background: #F59E0B;">
                                        <i data-lucide="clock" style="color: white; width: 24px;"></i>
                                    </div>
                                    <span style="color: #002B49; font-size: 11px; font-weight: 800; margin-top: 10px;">VERIFYING...</span>
                                </div>

                                <div id="qr-overlay-success" class="qr-status-overlay" style="display: none; background: rgba(255, 255, 255, 0.85); flex-direction: column;">
                                    <div class="status-icon-bounce" style="background: #10B981;">
                                        <i data-lucide="check" style="color: white; width: 24px;"></i>
                                    </div>
                                    <span style="color: #10B981; font-size: 11px; font-weight: 800; margin-top: 10px;">VERIFIED!</span>
                                    <div style="position: absolute; top: 10px; right: 10px; background: #10B981; color: white; padding: 2px 8px; border-radius: 20px; font-size: 9px; font-weight: 900;">SECURE</div>
                                </div>

                                <div id="qr-overlay-failed" class="qr-status-overlay" style="display: none; background: rgba(255, 255, 255, 0.9); flex-direction: column;">
                                    <div style="width: 50px; height: 50px; background: #EF4444; border-radius: 50%; display: flex; align-items: center; justify-content: center; box-shadow: 0 10px 20px rgba(239, 68, 68, 0.3);">
                                        <i data-lucide="x" style="color: white; width: 24px;"></i>
                                    </div>
                                    <span style="color: #EF4444; font-size: 11px; font-weight: 800; margin-top: 10px;">REJECTED</span>
                                </div>

                                <div id="qr-overlay-expired" class="qr-status-overlay" style="display: none; background: rgba(255, 255, 255, 0.95); flex-direction: column;">
                                    <i data-lucide="alert-triangle" style="color: #94A3B8; width: 40px; margin-bottom: 10px;"></i>
                                    <span style="color: #64748B; font-size: 11px; font-weight: 800;">SESSION EXPIRED</span>
                                    <button type="button" onclick="initiateManualSession()" style="margin-top: 10px; background: #002B49; color: white; border: none; padding: 5px 12px; border-radius: 10px; font-size: 10px; font-weight: 700; cursor: pointer;">Refresh QR</button>
                                </div>
                            </div>

                            <div id="manual-timer" style="display: none; margin-bottom: 10px;">
                                <div style="display: flex; align-items: center; justify-content: center; gap: 6px; color: #64748B; font-size: 11px; font-weight: 700;">
                                    <i data-lucide="timer" style="width: 14px;"></i>
                                    <span>Session Expires: <span id="manual_countdown" style="color: #EF4444;">15:00</span></span>
                                </div>
                            </div>

                            <div style="font-size: 14px; font-weight: 900; color: #002B49; margin-bottom: 3px;" id="manual_display_name"></div>
                            <div style="font-size: 10px; color: #64748B; font-weight: 600; line-height: 1.4;">
                                {!! \App\Models\SystemSetting::get('manual_payment_instructions', 'Scan &amp; Pay, then upload UTR.') !!}
                            </div>
                        </div>

                        <!-- Right: Inputs -->
                        <div>
                            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px; margin-bottom: 20px;">
                                <div class="manual-field-group">
                                    <label>Transaction ID (UTR)</label>
                                    <input type="text" id="manual_utr" name="manual_utr" placeholder="12 Digit UTR" maxlength="12" style="width: 100%; padding: 12px; border-radius: 12px; border: 2px solid #E2E8F0; font-weight: 700; outline: none; transition: border-color 0.3s;">
                                </div>
                                <div class="manual-field-group">
                                    <label>Payment Date</label>
                                    <input type="date" id="manual_date" name="manual_date" value="{{ date('Y-m-d') }}" style="width: 100%; padding: 12px; border-radius: 12px; border: 2px solid #E2E8F0; font-weight: 700; outline: none; transition: border-color 0.3s;">
                                </div>
                            </div>

                            <div class="manual-field-group">
                                <label>Upload Payment Proof (JPG/PNG)</label>
                                <div style="position: relative; overflow: hidden; background: white; border: 2px dashed #CBD5E1; border-radius: 18px; padding: 30px; text-align: center; cursor: pointer; transition: all 0.3s;" onmouseover="this.style.borderColor='#002B49'" onmouseout="this.style.borderColor='#CBD5E1'">
                                    <input type="file" id="manual_screenshot" name="screenshot" accept="image/*" style="position: absolute; inset: 0; opacity: 0; cursor: pointer;" onchange="updateFileLabel(this)">
                                    <div id="file-label">
                                        <div style="width: 45px; height: 45px; background: #F1F5F9; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 10px;">
                                            <i data-lucide="upload-cloud" style="width: 22px; color: #002B49;"></i>
                                        </div>
                                        <div style="font-size: 13px; font-weight: 800; color: #002B49;">Select Payment Screenshot</div>
                                        <div style="font-size: 10px; color: #94A3B8; margin-top: 4px;">Max file size: 2MB</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div id="collect-input-area" style="display: none; margin-bottom: 25px;">
                    <label style="display: block; font-size: 12px; font-weight: 800; color: #64748B; margin-bottom: 8px;">Enter UPI ID (VPA)</label>
                    <input type="text" id="vpa_id" placeholder="example@upi" style="width: 100%; padding: 15px; border-radius: 12px; border: 2px solid #E2E8F0; outline: none; font-weight: 700;">
                </div>

                <button type="submit" id="topupBtn" class="btn-full-premium">
                    <span id="btn-text">Proceed to Secure Payment</span>
                    <i data-lucide="arrow-right"></i>
                </button>
            </form>

            <div style="margin-top: 30px; padding-top: 20px; border-top: 1px solid #F1F5F9; display: flex; justify-content: space-between; align-items: center;">
                <div style="display: flex; gap: 8px; align-items: center;">
                    <i data-lucide="shield-check" style="color: #10B981; width: 16px;"></i>
                    <span style="font-size: 11px; font-weight: 700; color: #64748B;">Certified PCI-DSS v3.2 Gateway</span>
                </div>
                <div style="display: flex; gap: 15px;">
                    <img src="https://upload.wikimedia.org/wikipedia/commons/thumb/e/e1/UPI-Logo.png/1200px-UPI-Logo.png" style="height: 12px; opacity: 0.5;">
                    <img src="https://www.vectorlogo.zone/logos/rupay/rupay-ar21.svg" style="height: 12px; opacity: 0.5;">
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    @keyframes modalIn {
        from { opacity: 0; transform: scale(0.9) translateY(40px); }
        to { opacity: 1; transform: scale(1) translateY(0); }
    }
    
    .payment-stat {
        background: rgba(255,255,255,0.05);
        padding: 8px 15px;
        border-radius: 10px;
        border: 1px solid rgba(255,255,255,0.1);
        display: flex;
        flex-direction: column;
        gap: 2px;
    }
    .stat-label { font-size: 9px; font-weight: 700; color: rgba(255,255,255,0.5); text-transform: uppercase; }
    .stat-status { font-size: 10px; font-weight: 900; color: white; }
    .stat-status.active { color: #10B981; }

    .method-grid {
        display: grid;
        grid-template-columns: repeat(5, 1fr);
        gap: 10px;
    }
    
    .p-method {
        background: #F8FAFC;
        border: 2px solid #E2E8F0;
        padding: 15px 5px;
        border-radius: 18px;
        text-align: center;
        cursor: pointer;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    }
    .p-method:hover {
        border-color: #002B49;
        transform: translateY(-5px);
        box-shadow: 0 10px 20px rgba(0, 43, 73, 0.05);
    }
    .p-method.active {
        background: #002B49;
        border-color: #002B49;
        color: white;
        box-shadow: 0 15px 30px rgba(0, 43, 73, 0.2);
    }
    
    .m-icon {
        width: 30px; height: 30px;
        background: white; border-radius: 10px;
        display: flex; align-items: center; justify-content: center;
        margin: 0 auto 8px; color: #002B49;
        box-shadow: 0 5px 10px rgba(0,0,0,0.05);
        transition: all 0.3s;
    }
    .active .m-icon { background: rgba(255,255,255,0.1); color: white; }
    
    .m-name { display: block; font-size: 10px; font-weight: 800; }
    .m-desc { font-size: 7px; font-weight: 700; opacity: 0.6; display: block; margin-top: 2px; }

    .manual-field-group label { display: block; font-size: 10px; font-weight: 800; color: #64748B; margin-bottom: 5px; text-transform: uppercase; }

    .btn-full-premium {
        width: 100%;
        background: linear-gradient(135deg, #FF5C00 0%, #FF8A00 100%);
        color: white;
        border: none;
        padding: 22px;
        border-radius: 20px;
        font-weight: 900;
        font-size: 17px;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 12px;
        transition: all 0.4s;
        box-shadow: 0 15px 35px rgba(255, 92, 0, 0.3);
        text-transform: uppercase;
        letter-spacing: 1px;
    }
    .btn-full-premium:hover {
        transform: scale(1.02) translateY(-2px);
        box-shadow: 0 20px 45px rgba(255, 92, 0, 0.4);
    }
    
    #topupAmount:focus {
        border-color: #002B49;
        background: white;
        box-shadow: 0 0 0 6px rgba(0, 43, 73, 0.05);
    }

    .qr-status-overlay {
        position: absolute;
        inset: 0;
        display: flex;
        align-items: center;
        justify-content: center;
        z-index: 10;
        backdrop-filter: blur(4px);
        animation: fadeIn 0.3s ease;
    }

    .status-icon-pulse {
        width: 50px; height: 50px; border-radius: 50%; display: flex; align-items: center; justify-content: center;
        box-shadow: 0 10px 20px rgba(245, 158, 11, 0.3);
        animation: statusPulse 2s infinite;
    }

    .status-icon-bounce {
        width: 50px; height: 50px; border-radius: 50%; display: flex; align-items: center; justify-content: center;
        box-shadow: 0 10px 20px rgba(16, 185, 129, 0.3);
        animation: statusBounce 1s infinite alternate;
    }

    @keyframes statusPulse {
        0% { transform: scale(0.95); box-shadow: 0 0 0 0 rgba(245, 158, 11, 0.4); }
        70% { transform: scale(1); box-shadow: 0 0 0 15px rgba(245, 158, 11, 0); }
        100% { transform: scale(0.95); box-shadow: 0 0 0 0 rgba(245, 158, 11, 0); }
    }

    @keyframes statusBounce {
        from { transform: translateY(0); }
        to { transform: translateY(-5px); }
    }

    @keyframes qrSpin {
        to { transform: rotate(360deg); }
    }
</style>

<script>
    let selectedMethod = 'intent';
    let currentOrderId = null;
    let manualPollingInterval = null;
    let countdownInterval = null;
    const manualUpiId = "{{ \App\Models\SystemSetting::get('manual_payment_upi_id', '') }}";
    const manualQrName = "{{ \App\Models\SystemSetting::get('manual_payment_qr_name', 'Bharat Banking') }}";

    function openTopupModal() {
        document.getElementById('topupModal').style.display = 'block';
        lucide.createIcons();
    }
    function closeTopupModal() {
        document.getElementById('topupModal').style.display = 'none';
        stopManualSession();
    }
    
    function stopManualSession() {
        clearInterval(manualPollingInterval);
        clearInterval(countdownInterval);
        currentOrderId = null;
    }

    function updateFileLabel(input) {
        const label = document.getElementById('file-label');
        if (input.files && input.files[0]) {
            label.innerHTML = `<i data-lucide="check-circle" style="color: #10B981; width: 24px; margin-bottom: 5px;"></i><div style="font-size: 11px; font-weight: 800; color: #10B981;">${input.files[0].name}</div>`;
            lucide.createIcons();
        }
    }

    function selectAdvancedMethod(method) {
        selectedMethod = method;
        document.querySelectorAll('.p-method').forEach(el => el.classList.remove('active'));
        event.currentTarget.classList.add('active');
        
        document.getElementById('collect-input-area').style.display = (method === 'collect') ? 'block' : 'none';
        document.getElementById('manual-input-area').style.display = (method === 'manual') ? 'block' : 'none';
        
        const btnText = document.getElementById('btn-text');
        if(method === 'subs') btnText.innerText = 'Setup Auto-Debit Subscription';
        else if(method === 'qr') btnText.innerText = 'Generate Dynamic QR Code';
        else if(method === 'manual') {
            btnText.innerText = 'Submit Manual Request';
            initiateManualSession();
        }
        else {
            btnText.innerText = 'Proceed to Secure Payment';
            stopManualSession();
        }
    }

    async function initiateManualSession() {
        const amount = document.getElementById('topupAmount').value || 100;
        if(currentOrderId) return; // Already current

        document.getElementById('qr-loader').style.display = 'flex';
        document.getElementById('manual_qr_img').style.opacity = '0';

        try {
            const response = await fetch('{{ route("payment.manual.initiate") }}', {
                method: 'POST',
                headers: { 
                    'Content-Type': 'application/json', 
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}' 
                },
                body: JSON.stringify({ amount })
            });
            const data = await response.json();
            if(data.success) {
                currentOrderId = data.order_id;
                generateManualQR(data.amount);
                startManualCountdown(data.expires_at);
                startManualStatusPolling();
                document.getElementById('manual-timer').style.display = 'block';
            } else {
                throw new Error(data.message || 'Failed to initiate session');
            }
        } catch (err) { 
            console.error('Manual initiation error:', err);
            document.getElementById('qr-loader').innerHTML = `<div style="font-size: 10px; color: #EF4444; font-weight: 700; text-align: center; padding: 10px;">Connection Error<br><button type="button" onclick="initiateManualSession()" style="margin-top: 5px; background: #002B49; color: white; border: none; padding: 4px 8px; border-radius: 5px; font-size: 9px; cursor: pointer;">Retry</button></div>`;
        }
    }

    function generateManualQR(amount) {
        if (!manualUpiId || manualUpiId.trim() === '') {
            // Fallback if UPI ID not configured
            document.getElementById('qr-loader').style.display = 'none';
            document.getElementById('manual_upi_id_display').innerText = 'UPI ID not configured';
            document.getElementById('manual_qr_img').src = 'https://api.qrserver.com/v1/create-qr-code/?size=200x200&data=UPI+Not+Configured';
            document.getElementById('manual_qr_img').style.opacity = '0.4';
            return;
        }
        const upiLink = `upi://pay?pa=${manualUpiId}&pn=${encodeURIComponent(manualQrName)}&am=${amount}&cu=INR`;
        const qrUrl = `https://api.qrserver.com/v1/create-qr-code/?size=200x200&data=${encodeURIComponent(upiLink)}`;
        document.getElementById('manual_qr_img').src = qrUrl;
        document.getElementById('manual_display_name').innerText = manualQrName || manualUpiId;
        document.getElementById('manual_qr_img').style.opacity = '0'; // will fade in on onload
        
        // Reset overlays
        document.querySelectorAll('.qr-status-overlay').forEach(el => el.style.display = 'none');
    }

    function startManualCountdown(expiresAt) {
        clearInterval(countdownInterval);
        const expiry = new Date(expiresAt).getTime();
        const display = document.getElementById('manual_countdown');

        countdownInterval = setInterval(() => {
            const now = new Date().getTime();
            const diff = expiry - now;
            if(diff <= 0) {
                clearInterval(countdownInterval);
                display.innerText = "00:00";
                showManualOverlay('expired');
                return;
            }
            const mins = Math.floor((diff % (1000 * 60 * 60)) / (1000 * 60));
            const secs = Math.floor((diff % (1000 * 60)) / 1000);
            display.innerText = `${mins.toString().padStart(2,'0')}:${secs.toString().padStart(2,'0')}`;
        }, 1000);
    }

    function showManualOverlay(status) {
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
            if(btnText) btnText.innerText = 'PAYMENT VERIFIED'; // null-safe: btn may have been replaced
            document.getElementById('topupBtn').disabled = true;
        } else if(status === 'expired') {
            document.getElementById('topupBtn').disabled = true;
        }
    }

    function redirectToDashboard(status) {
        const isSuccess = status === 'verified';
        const overlay = document.createElement('div');
        overlay.id = 'redirect-overlay';
        overlay.style.cssText = 'position:fixed;inset:0;z-index:99999;display:flex;flex-direction:column;align-items:center;justify-content:center;gap:20px;backdrop-filter:blur(20px);' +
            (isSuccess ? 'background:linear-gradient(135deg, rgba(0, 43, 73, 0.95), rgba(16, 185, 129, 0.95));' : 'background:linear-gradient(135deg, rgba(0, 43, 73, 0.95), rgba(239, 68, 68, 0.95));');

        const icon = isSuccess
            ? '<svg viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="3" style="width:45px;filter:drop-shadow(0 0 10px rgba(255,255,255,0.5));"><path d="M20 6L9 17l-5-5" stroke-linecap="round" stroke-linejoin="round"/></svg>'
            : '<svg viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="3" style="width:45px;"><path d="M18 6L6 18M6 6l12 12" stroke-linecap="round" stroke-linejoin="round"/></svg>';
        
        const title = isSuccess ? 'Payment Successful! &#x1F389;' : 'Verification Failed';
        const subtitle = isSuccess ? 'Your wallet balance has been updated instantly.' : 'We could not verify your payment. Please contact support.';

        overlay.innerHTML = '\
            <div style="width:100px;height:100px;border-radius:50%;background:rgba(255,255,255,0.15);display:flex;align-items:center;justify-content:center;margin-bottom:10px;animation: pulseIcon 2s infinite;">' + icon + '</div>\
            <div style="color:white;font-size:32px;font-weight:900;letter-spacing:-1px;text-align:center;">' + title + '</div>\
            <div style="color:rgba(255,255,255,0.9);font-size:16px;font-weight:600;text-align:center;max-width:80%;">' + subtitle + '</div>\
            <div style="margin-top:30px;text-align:center;">\
                <div style="color:rgba(255,255,255,0.6);font-size:11px;font-weight:800;text-transform:uppercase;letter-spacing:2px;margin-bottom:12px;">Finalizing Session</div>\
                <div style="width:300px;height:6px;background:rgba(255,255,255,0.1);border-radius:10px;overflow:hidden;box-shadow:0 0 20px rgba(0,0,0,0.1);">\
                    <div id="redir-bar" style="width:0%;height:100%;background:#FF5C00;border-radius:10px;transition:width 1.8s cubic-bezier(0.4, 0, 0.2, 1);box-shadow:0 0 15px #FF5C00;"></div>\
                </div>\
                <div style="color:white;font-size:12px;font-weight:700;margin-top:15px;opacity:0.8;">Redirecting to Dashboard...</div>\
            </div>\
            <style>\
                @keyframes pulseIcon { 0% { transform: scale(1); box-shadow: 0 0 0 0 rgba(255,255,255,0.4); } 70% { transform: scale(1.05); box-shadow: 0 0 0 20px rgba(255,255,255,0); } 100% { transform: scale(1); box-shadow: 0 0 0 0 rgba(255,255,255,0); } }\
            </style>';

        document.body.appendChild(overlay);
        // Trigger progress bar animation
        setTimeout(() => { const bar = document.getElementById('redir-bar'); if(bar) bar.style.width = '100%'; }, 100);
        // Redirect
        setTimeout(() => {
            @auth
                @if(auth()->user()->role === 'distributor')
                    window.location.href = '{{ url("/distributor/dashboard") }}';
                @else
                    window.location.href = '{{ url("/retailer/dashboard") }}';
                @endif
            @else
                window.location.href = '{{ url("/login") }}';
            @endauth
        }, 2200);
    }

    function startManualStatusPolling() {
        clearInterval(manualPollingInterval);
        manualPollingInterval = setInterval(async () => {
            if(!currentOrderId) return;
            try {
                const response = await fetch(`{{ url('/payment/manual/status') }}/${currentOrderId}`);
                const data = await response.json();
                if(data.success) {
                    if(data.status === 'verified') {
                        clearInterval(manualPollingInterval);
                        clearInterval(countdownInterval);
                        showManualOverlay('success');
                        setTimeout(() => redirectToDashboard('verified'), 1500);
                    } else if(data.status === 'rejected') {
                        clearInterval(manualPollingInterval);
                        showManualOverlay('failed');
                        setTimeout(() => redirectToDashboard('rejected'), 1500);
                    } else if(data.status === 'expired') {
                        clearInterval(manualPollingInterval);
                        showManualOverlay('expired');
                    } else if(data.is_submitted) {
                        showManualOverlay('pending');
                    }
                }
            } catch (err) { console.error('Status polling error:', err); }
        }, 3000);
    }

    let initiateTimeout;
    document.getElementById('topupAmount').oninput = function() {
        if(selectedMethod === 'manual') {
            stopManualSession();
            clearTimeout(initiateTimeout);
            initiateTimeout = setTimeout(initiateManualSession, 500);
        }
    }

    function startPolling(orderId) {
        const btn = document.getElementById('topupBtn');
        let pCount = 0;
        
        const checkInterval = setInterval(async () => {
            pCount++;
            btn.innerHTML = `<span class="loading-spinner"></span> Verification ${pCount}/30...`;
            
            try {
                 const statusUrl = `{{ url('/payment/status-check') }}/${orderId}`;
                 const response = await fetch(statusUrl, {
                    method: 'POST',
                    headers: { 
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Content-Type': 'application/json'
                    }
                });
                
                const data = await response.json();
                if(data.success) {
                    const status = (data.status || '').toUpperCase();
                    if(status === 'SUCCESS' || status === 'COMPLETED') {
                        clearInterval(checkInterval);
                        btn.style.background = '#10B981';
                        btn.innerHTML = '<i data-lucide="check-circle"></i> PAYMENT SUCCESSFUL!';
                        lucide.createIcons();
                        setTimeout(() => redirectToDashboard('verified'), 1200);
                        return;
                    } 
                    if(status === 'FAILED' || status === 'FAILURE') {
                        clearInterval(checkInterval);
                        btn.style.background = '#EF4444';
                        btn.innerHTML = '<i data-lucide="x-circle"></i> PAYMENT FAILED';
                        lucide.createIcons();
                        setTimeout(() => {
                            btn.disabled = false;
                            btn.style.background = '';
                            btn.innerHTML = 'Retry Secure Payment <i data-lucide="refresh-cw"></i>';
                            lucide.createIcons();
                        }, 3000);
                        return;
                    }
                }
            } catch (err) { console.error('Polling error:', err); }
            
            if(pCount >= 30) { 
                clearInterval(checkInterval);
                btn.innerHTML = '<i data-lucide="alert-triangle"></i> Verification Timeout';
                btn.disabled = false;
                lucide.createIcons();
            }
        }, 3000);
    }

    document.getElementById('topupForm').onsubmit = async function(e) {
        e.preventDefault();
        if(this.dataset.submitting === 'true') return;
        
        const btn = document.getElementById('topupBtn');
        const amount = document.getElementById('topupAmount').value;

        if(selectedMethod === 'manual') {
            if(!currentOrderId) return alert('Session not initialized. Please refresh.');
            const utr = document.getElementById('manual_utr').value;
            const screen = document.getElementById('manual_screenshot').files[0];
            if(!utr || utr.length < 10) return alert('Please enter a valid Transaction ID (UTR)');
            if(!screen) return alert('Please upload the payment screenshot');
            
            this.dataset.submitting = 'true';
            btn.disabled = true;
            btn.innerHTML = '<span class="loading-spinner"></span> Submitting Verification...';

            const formData = new FormData();
            formData.append('order_id', currentOrderId);
            formData.append('utr', utr);
            formData.append('payment_date', document.getElementById('manual_date').value);
            formData.append('screenshot', screen);
            formData.append('_token', '{{ csrf_token() }}');

            try {
                const response = await fetch('{{ route("payment.manual.submit") }}', {
                    method: 'POST',
                    headers: {
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: formData
                });
                
                let data;
                try {
                    data = await response.json();
                } catch (e) {
                    throw new Error('Server returned invalid response. Please contact support.');
                }

                if(data.success) {
                    btn.style.background = '#10B981';
                    btn.innerHTML = '<i data-lucide="check-circle"></i> PROOF SUBMITTED!';
                    lucide.createIcons();
                    showManualOverlay('pending');
                } else {
                    const errorMsg = data.errors ? Object.values(data.errors).flat().join('\n') : (data.message || 'Submission failed');
                    alert(errorMsg);
                    btn.disabled = false;
                    this.dataset.submitting = 'false';
                    btn.innerHTML = 'Submit Manual Request';
                }
            } catch (err) {
                console.error('Manual submission error:', err);
                alert(err.message || 'Connection error. Please try again.');
                btn.disabled = false;
                this.dataset.submitting = 'false';
                btn.innerHTML = 'Submit Manual Request';
            }
            return;
        }

        this.dataset.submitting = 'true';
        const vpa = document.getElementById('vpa_id').value;
        btn.disabled = true;
        btn.innerHTML = '<span class="loading-spinner"></span> Creating Secure Channel...';
        
        try {
            const response = await fetch('{{ route("wallet.topup.initiate") }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({ amount, method: selectedMethod, vpa })
            });
            const data = await response.json();
            if(data.success || data.payment_url || data.intent_url) {
                if(data.is_collect) {
                    btn.innerHTML = '<i data-lucide="smartphone"></i> Awaiting App Approval...';
                    lucide.createIcons();
                    startPolling(data.order_id);
                } else {
                    // BEFORE redirecting, show a brief loading state
                    btn.innerHTML = '<span class="loading-spinner"></span> Redirecting to Secure Gateway...';
                    setTimeout(() => {
                        window.location.href = data.payment_url || data.intent_url;
                    }, 800);
                }
            } else {
                this.dataset.submitting = 'false';
                btn.disabled = false;
                btn.innerHTML = 'Proceed to Secure Payment <i data-lucide="arrow-right"></i>';
                alert(data.message || 'Payment initiation failed.');
            }
        } catch (err) {
            this.dataset.submitting = 'false';
            btn.disabled = false;
            btn.innerHTML = 'Retry Payment <i data-lucide="refresh-cw"></i>';
            alert('Connection Interrupted.');
        }
    };
</script>
