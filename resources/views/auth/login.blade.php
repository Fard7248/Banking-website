@extends('layouts.app', ['hideHeader' => true, 'hideFooter' => true])

@section('styles')
<style>
    @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap');

    :root {
        --bg-color: #0c1839; /* Deep Navy from photo */
        --card-bg: rgba(13, 22, 45, 0.85); /* Darker, blue-tinted glass */
        --input-bg: #121e3d; /* Dark inset input */
        --accent-red: #ff3b3b;
        --accent-orange: #ff7e5f;
        --gradient-btn: linear-gradient(90deg, #ff3b3b, #ff7e5f); /* Red to Orange gradient */
        --text-white: #ffffff;
        --text-muted: #8a9bbd;
    }

    * { box-sizing: border-box; margin: 0; padding: 0; }

    body, html {
        height: 100vh;
        width: 100vw;
        font-family: 'Poppins', sans-serif;
        background-color: var(--bg-color);
        /* Add a subtle radial gradient to mimic the lighting in the photo */
        background: radial-gradient(circle at 50% 50%, #162447 0%, #0c1839 100%);
        overflow: hidden;
        display: flex;
        align-items: center;
        justify-content: center;
        position: relative;
    }

    /* 3D Red Prisms (CSS Shapes) */
    .shape {
        position: absolute;
        z-index: 0;
        filter: drop-shadow(0 10px 20px rgba(0,0,0,0.5));
    }

    .shape-top-right {
        top: -50px;
        right: -50px;
        width: 200px;
        height: 200px;
        background: linear-gradient(135deg, #ff3b3b, #d32f2f);
        transform: rotate(45deg);
        border-radius: 30px;
        box-shadow: inset 10px 10px 30px rgba(255,255,255,0.2);
    }
    .shape-cube-face {
        position: absolute;
        top: 50px; /* Adjust based on perspective illusion */
        right: 150px;
        width: 120px;
        height: 120px;
        background: #b71c1c;
        transform: skewY(20deg);
        opacity: 0.8;
        z-index: -1;
    }

    .shape-bottom-left {
        bottom: -80px;
        left: -80px;
        width: 250px;
        height: 250px;
        background: linear-gradient(45deg, #ff3b3b, #ff7e5f);
        transform: rotate(30deg);
        border-radius: 40px;
    }

    /* Main Card */
    .login-container {
        position: relative;
        z-index: 10;
        width: 100%;
        max-width: 950px; /* Maximum Width Adjustment */
        background: var(--card-bg);
        backdrop-filter: blur(25px);
        -webkit-backdrop-filter: blur(25px);
        border-radius: 40px;
        padding: 30px 80px; /* High horizontal padding, low vertical */
        box-shadow: 0 30px 60px rgba(0,0,0,0.5);
        border: 1px solid rgba(255,255,255,0.08);
        text-align: center;
        transition: transform 0.3s ease;
    }

    .header-row {
        display: flex;
        justify-content: space-between;
        align-items: baseline;
        margin-bottom: 25px; /* Reduced header margin */
    }

    .title {
        color: var(--accent-orange);
        font-size: 2rem;
        font-weight: 600;
        text-align: left;
    }
    
    .subtitle {
        color: var(--text-muted);
        font-size: 0.75rem;
    }
    
    .subtitle a {
        color: var(--text-white);
        text-decoration: none;
        font-weight: 600;
        cursor: pointer;
    }

    /* Inputs */
    .input-group {
        position: relative;
        margin-bottom: 18px; /* Reduced spacing */
    }

    .input-field {
        width: 100%;
        /* Keep inputs from getting too wide on the massive card */
        max-width: 100%; 
        background: var(--input-bg);
        border: 1px solid rgba(255, 255, 255, 0.05);
        border-radius: 50px; /* Pill shape */
        padding: 12px 20px 12px 50px; /* Reduced padding */
        color: var(--text-white);
        font-size: 0.95rem;
        /* Stronger inset shadow for the "cutout" effect */
        box-shadow: inset 2px 2px 8px rgba(0,0,0,0.5), inset -2px -2px 8px rgba(255,255,255,0.05);
        outline: none;
        transition: all 0.3s;
    }

    .input-field:focus {
        box-shadow: inset 2px 2px 5px rgba(0,0,0,0.6), inset -2px -2px 5px rgba(255,255,255,0.1), 0 0 15px rgba(255, 59, 59, 0.2);
        border-color: rgba(255, 59, 59, 0.3);
    }

    .input-icon {
        position: absolute;
        left: 20px;
        top: 50%;
        transform: translateY(-50%);
        color: #5a6b8c; /* Muted blue-grey icon color */
        font-size: 1.1rem;
    }

    /* Google Recaptcha Simulation */
    .g-recaptcha-sim {
        background: #f9f9f9;
        border: 1px solid #d3d3d3;
        border-radius: 3px;
        width: 100%;
        max-width: 302px; /* Standard reCAPTCHA width */
        height: 74px;
        margin: 0 auto 20px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 0 12px;
        box-shadow: 0 2px 4px rgba(0,0,0,0.1);
    }
    .recaptcha-check {
        display: flex;
        align-items: center;
        gap: 12px;
    }
    .recaptcha-checkbox {
        width: 24px;
        height: 24px;
        border: 2px solid #c1c1c1;
        border-radius: 2px;
        background: #fff;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: all 0.2s;
    }
    .recaptcha-checkbox.checked {
        border-color: #4A90E2;
    }
    .recaptcha-checkbox.checked::after {
        content: '✔';
        color: #4A90E2;
        font-size: 16px;
        font-weight: bold;
    }
    .recaptcha-label {
        color: #000;
        font-family: 'Roboto', sans-serif;
        font-size: 14px;
        font-weight: 400;
        cursor: pointer;
    }
    .recaptcha-logo {
        display: flex;
        flex-direction: column;
        align-items: center;
    }
    .recaptcha-icon {
        width: 32px;
        opacity: 0.7;
    }
    .recaptcha-text {
        color: #555;
        font-size: 10px;
        text-align: center;
        margin-top: 2px;
        font-family: 'Roboto', sans-serif;
    }

    /* Button */
    .btn-primary {
        width: 100%;
        padding: 15px;
        border-radius: 50px;
        border: none;
        background: var(--gradient-btn);
        color: white;
        font-weight: 600;
        font-size: 1rem;
        cursor: pointer;
        box-shadow: 0 10px 20px rgba(255, 59, 59, 0.3);
        margin-top: 10px;
        transition: transform 0.2s, box-shadow 0.2s;
    }

    .btn-primary:hover {
        transform: translateY(-2px);
        box-shadow: 0 15px 25px rgba(255, 59, 59, 0.4);
    }

    /* Social */
    .social-divider {
        margin: 30px 0 20px;
        color: var(--text-muted);
        font-size: 0.8rem;
    }

    .social-buttons {
        display: flex;
        justify-content: center;
        gap: 20px;
    }

    .social-btn {
        background: white;
        border-radius: 30px;
        padding: 10px 25px;
        display: flex;
        align-items: center;
        gap: 10px;
        text-decoration: none;
        color: #333;
        font-weight: 600;
        font-size: 0.9rem;
        box-shadow: 0 5px 15px rgba(0,0,0,0.2);
        transition: transform 0.2s;
    }

    .social-btn:hover {
        transform: translateY(-2px);
    }

    .social-btn i {
        font-size: 1.2rem;
    }

    /* Form Visibility Toggle */
    .form-section { display: none; }
    .form-section.active { display: block; animation: fadeIn 0.5s; }

    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(10px); }
        to { opacity: 1; transform: translateY(0); }
    }

    /* Bottom Links */
    .admin-link {
        color: rgba(255,255,255,0.3);
        font-size: 0.8rem;
        text-decoration: none;
        cursor: pointer;
        transition: color 0.3s;
    }
    .admin-link:hover { color: var(--accent-orange); }

    /* Role Selection Cards */
    .role-card {
        cursor: pointer;
        display: block;
    }
    .role-card-inner {
        background: var(--input-bg);
        border: 2px solid rgba(255,255,255,0.06);
        border-radius: 14px;
        padding: 14px 10px;
        display: flex;
        flex-direction: column;
        align-items: center;
        transition: all 0.25s;
        color: var(--text-muted);
    }
    .role-card:has(input:checked) .role-card-inner {
        border-color: var(--accent-orange);
        background: rgba(255,126,95,0.1);
        color: var(--text-white);
        box-shadow: 0 0 0 3px rgba(255,126,95,0.15);
    }
    .role-card-inner:hover {
        border-color: rgba(255,126,95,0.4);
        color: var(--text-white);
    }
    .role-name {
        font-weight: 600;
        font-size: 0.95rem;
        margin-bottom: 2px;
    }
    .role-charge {
        font-size: 0.72rem;
        color: var(--accent-orange);
        font-weight: 500;
    }

    /* Select field fix */
    .input-field option {
        background: #121e3d;
        color: #fff;
    }

    /* Scrollable register form */
    #register-section {
        max-height: 90vh;
        overflow-y: auto;
        scrollbar-width: thin;
        scrollbar-color: rgba(255,126,95,0.3) transparent;
        padding-right: 4px;
    }
    #register-section::-webkit-scrollbar { width: 4px; }
    #register-section::-webkit-scrollbar-thumb { background: rgba(255,126,95,0.3); border-radius:4px; }

    /* Modal slideUp */
    @keyframes slideUp {
        from { opacity: 0; transform: translateY(20px); }
        to   { opacity: 1; transform: translateY(0); }
    }

    /* Result Icon Colors */
    .result-icon-circle { width: 64px; height: 64px; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 20px; font-size: 1.8rem; color: #fff; }
    .result-icon-circle.success { background: linear-gradient(135deg, #10B981, #059669); }
    .result-icon-circle.warning { background: linear-gradient(135deg, #F59E0B, #D97706); }
    .result-icon-circle.danger { background: linear-gradient(135deg, #EF4444, #DC2626); }
    .result-icon-circle.pending { background: linear-gradient(135deg, #6366F1, #4F46E5); }
    .result-icon-circle.muted { background: linear-gradient(135deg, #94A3B8, #64748B); }

</style>
<!-- Icons -->
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
@endsection

@section('content')
<div class="shape shape-top-right"></div>
<div class="shape shape-bottom-left"></div>

<div class="login-container">
    
    <!-- REGISTER FORM -->
    <div id="register-section" class="form-section">
        <div class="header-row">
            <div class="title">Register</div>
            <div class="subtitle">Already a member? <a onclick="showLogin()">Login</a></div>
        </div>

        @if($errors->has('payment'))
            <div style="background:rgba(239,68,68,0.2);color:#fca5a5;padding:10px;border-radius:10px;margin-bottom:14px;font-size:0.8rem;">
                {{ $errors->first('payment') }}
            </div>
        @endif

        <form id="register-form" novalidate data-no-loader="true">
            @csrf

            <!-- Row 1: Name + Email -->
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:14px;">
                <div class="input-group" style="margin-bottom:0;">
                    <i class="fa-solid fa-circle-user input-icon"></i>
                    <input type="text" name="name" id="reg_name" class="input-field" placeholder="Full Name" required>
                </div>
                <div class="input-group" style="margin-bottom:0;">
                    <i class="fa-solid fa-envelope input-icon"></i>
                    <input type="email" name="email" id="reg_email" class="input-field" placeholder="Email Address" required>
                </div>
            </div>

            <!-- Row 2: Phone + Password -->
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:14px;margin-top:14px;">
                <div class="input-group" style="margin-bottom:0;">
                    <i class="fa-solid fa-phone input-icon"></i>
                    <input type="text" name="phone" id="reg_phone" class="input-field" placeholder="Phone Number (+91)" required maxlength="10">
                </div>
                <div class="input-group" style="margin-bottom:0;">
                    <i class="fa-solid fa-lock input-icon"></i>
                    <input type="password" name="password" id="reg_password" class="input-field" placeholder="Password (min 8)" required>
                </div>
            </div>

            <!-- Confirm Password -->
            <div class="input-group" style="margin-top:14px;">
                <i class="fa-solid fa-check-circle input-icon"></i>
                <input type="password" name="password_confirmation" id="reg_password_confirmation" class="input-field" placeholder="Confirm Password" required>
            </div>

            <!-- Role Selection -->
            <div style="margin:16px 0 14px;">
                <p style="color:var(--text-muted);font-size:0.78rem;margin-bottom:10px;text-align:left;letter-spacing:0.5px;">SELECT YOUR ACCOUNT TYPE</p>
                <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px;">
                    <label class="role-card" id="card-retailer" onclick="selectRole('retailer')">
                        <input type="radio" name="role_type" value="retailer" id="role_retailer" style="display:none;" checked>
                        <div class="role-card-inner">
                            <i class="fa-solid fa-store" style="font-size:1.5rem;margin-bottom:6px;"></i>
                            <span class="role-name">Retailer</span>
                            <span class="role-charge" id="retailer-charge-label">₹{{ $retailerCharge ?? 500 }} Activation</span>
                        </div>
                    </label>
                    <label class="role-card" id="card-distributor" onclick="selectRole('distributor')">
                        <input type="radio" name="role_type" value="distributor" id="role_distributor" style="display:none;">
                        <div class="role-card-inner">
                            <i class="fa-solid fa-building" style="font-size:1.5rem;margin-bottom:6px;"></i>
                            <span class="role-name">Distributor</span>
                            <span class="role-charge" id="distributor-charge-label">₹{{ $distributorCharge ?? 1000 }} Activation</span>
                        </div>
                    </label>
                </div>
            </div>

            <!-- KYC Fields -->
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:14px;">
                <div class="input-group" style="margin-bottom:0;">
                    <i class="fa-solid fa-id-card input-icon"></i>
                    <input type="text" name="aadhaar_number" id="reg_aadhaar" class="input-field" placeholder="Aadhaar Number (12 digits)" maxlength="12" required>
                </div>
                <div class="input-group" style="margin-bottom:0;">
                    <i class="fa-solid fa-file-invoice input-icon"></i>
                    <input type="text" name="pan_number" id="reg_pan" class="input-field" placeholder="PAN Number (e.g. ABCDE1234F)" maxlength="10" style="text-transform:uppercase;" required>
                </div>
            </div>

            <div style="display:grid;grid-template-columns:1fr 1fr 1fr;gap:14px;margin-top:14px;">
                {{-- Searchable State Dropdown --}}
                <div class="input-group state-dropdown-wrap" style="margin-bottom:0;grid-column:span 1;position:relative;">
                    <i class="fa-solid fa-map input-icon" style="z-index:2;"></i>
                    {{-- Hidden real input submitted to backend --}}
                    <input type="hidden" name="state" id="reg_state_value">
                    {{-- Visible search box --}}
                    <input type="text" id="reg_state_search" class="input-field" placeholder="Search State…"
                           autocomplete="off" style="cursor:pointer;"
                           onfocus="openStateDropdown()" oninput="filterStates(this.value)" required>
                    <i class="fa-solid fa-chevron-down" id="state-chevron"
                       style="position:absolute;right:18px;top:50%;transform:translateY(-50%);color:#5a6b8c;font-size:0.75rem;pointer-events:none;transition:transform 0.2s;"></i>
                    {{-- Dropdown list --}}
                    <div id="state-list-wrap" style="display:none;position:absolute;top:calc(100% + 6px);left:0;right:0;z-index:9999;
                         background:#121e3d;border:1px solid rgba(255,126,95,0.35);border-radius:14px;
                         box-shadow:0 15px 40px rgba(0,0,0,0.5);overflow:hidden;">
                        <ul id="state-list" style="list-style:none;margin:0;padding:6px 0;max-height:220px;overflow-y:auto;
                             scrollbar-width:thin;scrollbar-color:rgba(255,126,95,0.3) transparent;"></ul>
                        <div id="state-no-result" style="display:none;padding:12px 18px;color:#5a6b8c;font-size:0.82rem;">No state found</div>
                    </div>
                </div>
                <div class="input-group" style="margin-bottom:0;">
                    <i class="fa-solid fa-city input-icon"></i>
                    <input type="text" name="city" id="reg_city" class="input-field" placeholder="City" required>
                </div>
                <div class="input-group" style="margin-bottom:0;">
                    <i class="fa-solid fa-location-dot input-icon"></i>
                    <input type="text" name="pincode" id="reg_pincode" class="input-field" placeholder="Pincode" maxlength="6" required>
                </div>
            </div>

            <!-- Error display -->
            <div id="reg-error" style="display:none;background:rgba(239,68,68,0.2);color:#fca5a5;padding:10px;border-radius:10px;margin-top:14px;font-size:0.8rem;text-align:left;"></div>

            <button type="button" onclick="showChargeModal()" class="btn-primary" id="reg-submit-btn" style="margin-top:18px;">
                <span id="reg-btn-text">Get Started</span>
                <span id="reg-btn-loader" style="display:none;"><i class="fa-solid fa-spinner fa-spin"></i> Processing...</span>
            </button>
        </form>

        <div class="social-divider" style="margin-top:18px;">or register with</div>
        <div class="social-buttons">
            <a href="#" class="social-btn">
                <i class="fa-brands fa-google" style="color: #DB4437;"></i> Google
            </a>
            <a href="#" class="social-btn">
                <i class="fa-brands fa-facebook-f" style="color: #4267B2;"></i> Facebook
            </a>
        </div>
    </div>

    <!-- ===== CHARGE CONFIRMATION MODAL ===== -->
    <div id="charge-modal-overlay" style="display:none;position:fixed;inset:0;background:rgba(0,0,0,0.75);z-index:9999;align-items:center;justify-content:center;">
        <div id="charge-modal" style="background:linear-gradient(135deg,#0d1630,#162447);border:1px solid rgba(255,255,255,0.15);border-radius:24px;padding:36px 40px;max-width:420px;width:90%;box-shadow:0 30px 80px rgba(0,0,0,0.6);text-align:center;animation:slideUp 0.3s ease;">
            <div style="width:64px;height:64px;background:linear-gradient(135deg,#ff3b3b,#ff7e5f);border-radius:50%;display:flex;align-items:center;justify-content:center;margin:0 auto 20px;">
                <i class="fa-solid fa-shield-check" style="font-size:1.8rem;color:#fff;"></i>
            </div>
            <h2 style="color:#fff;font-size:1.4rem;font-weight:600;margin-bottom:8px;">Almost There! 🎉</h2>
            <p style="color:#8a9bbd;font-size:0.85rem;margin-bottom:20px;">Complete a one-time ID Activation to get started.</p>

            <div style="background:rgba(255,255,255,0.05);border-radius:14px;padding:16px 20px;margin-bottom:20px;border:1px solid rgba(255,255,255,0.08);">
                <div style="display:flex;justify-content:space-between;margin-bottom:8px;">
                    <span style="color:#8a9bbd;font-size:0.82rem;">Account Type</span>
                    <span id="modal-role" style="color:#fff;font-weight:600;font-size:0.82rem;text-transform:capitalize;"></span>
                </div>
                <div style="display:flex;justify-content:space-between;margin-bottom:8px;">
                    <span style="color:#8a9bbd;font-size:0.82rem;">Activation Fee</span>
                    <span id="modal-amount" style="color:#ff7e5f;font-weight:700;font-size:1.1rem;"></span>
                </div>
                <div style="display:flex;justify-content:space-between;">
                    <span style="color:#8a9bbd;font-size:0.82rem;">Type</span>
                    <span style="color:#4ade80;font-size:0.82rem;">One-time only ✓</span>
                </div>
            </div>

            <div id="modal-error" style="display:none;background:rgba(239,68,68,0.2);color:#fca5a5;padding:10px;border-radius:10px;margin-bottom:14px;font-size:0.82rem;"></div>

            <button onclick="proceedToPayment()" id="pay-btn" class="btn-primary" style="margin-bottom:12px;font-size:1rem;">
                <span id="pay-btn-text"><i class="fa-solid fa-lock"></i> Pay <span id="pay-amount-label"></span> & Activate</span>
                <span id="pay-btn-loader" style="display:none;"><i class="fa-solid fa-spinner fa-spin"></i> Redirecting to payment...</span>
            </button>
            <button onclick="closeChargeModal()" style="background:transparent;border:none;color:#8a9bbd;font-size:0.85rem;cursor:pointer;width:100%;text-decoration:underline;">Cancel — Go Back</button>
        </div>
    </div>


    <!-- STATUS CHECK SECTION -->
    <div id="status-section" class="form-section">
        <div class="header-row">
            <div class="title" style="color: #ff7e5f;">Check Status</div>
            <div class="subtitle">Back to <a onclick="showLogin()" style="color: #fff;">Login</a></div>
        </div>

        <div style="text-align: left; margin-bottom: 25px;">
            <p style="color: var(--text-muted); font-size: 0.85rem; line-height: 1.6;">
                Enter your registered Mobile Number or Email to check your account activation status.
            </p>
        </div>

        <div class="input-group">
            <i class="fa-solid fa-user-tag input-icon"></i>
            <input type="text" id="status_identifier" class="input-field" placeholder="Mobile Number or Email" required>
        </div>

        <!-- Custom Captcha -->
        <div class="captcha-container" style="background: rgba(255,255,255,0.05); padding: 15px; border-radius: 10px; margin-bottom: 20px; border: 1px solid rgba(255,255,255,0.1);">
            <div style="display: flex; gap: 10px; align-items: center; margin-bottom: 10px;">
                <img src="{{ route('captcha.generate') }}" id="status-captcha-img" style="border-radius: 5px; height: 40px;">
                <button type="button" onclick="reloadStatusCaptcha()" style="background: transparent; border: none; color: var(--accent-orange); cursor: pointer; font-size: 0.8rem; text-decoration: underline;">
                    (reload image)
                </button>
            </div>
            <div class="input-group" style="margin-bottom: 0;">
                <i class="fa-solid fa-shield-halved input-icon"></i>
                <input type="text" id="status_captcha" class="input-field" placeholder="Enter Captcha Code" required autocomplete="off">
            </div>
        </div>

        <div id="status-error" style="display:none;background:rgba(239,68,68,0.2);color:#fca5a5;padding:10px;border-radius:10px;margin-bottom:20px;font-size:0.8rem;text-align:left;"></div>

        <button type="button" onclick="sendStatusOtp()" class="btn-primary" id="status-submit-btn">
            <span id="status-btn-text">Check Status</span>
            <span id="status-btn-loader" style="display:none;"><i class="fa-solid fa-spinner fa-spin"></i> Sending OTP...</span>
        </button>
    </div>

    <!-- ===== OTP VERIFICATION MODAL ===== -->
    <div id="otp-modal-overlay" style="display:none;position:fixed;inset:0;background:rgba(0,0,0,0.8);z-index:9999;align-items:center;justify-content:center;backdrop-filter: blur(10px);">
        <div style="background:linear-gradient(135deg,#0d1630,#162447);border:1px solid rgba(255,255,255,0.15);border-radius:24px;padding:40px;max-width:400px;width:90%;box-shadow: 0 0 50px rgba(0,0,0,0.5);text-align:center;animation:slideUp 0.3s ease;">
            <div style="width:60px;height:60px;background:rgba(255,255,255,0.1);border-radius:50%;display:flex;align-items:center;justify-content:center;margin:0 auto 20px;">
                <i class="fa-solid fa-key" style="font-size:1.5rem;color:#ff7e5f;"></i>
            </div>
            <h2 style="color:#fff;font-size:1.4rem;margin-bottom:10px;">Verify Identity</h2>
            <p style="color:var(--text-muted);font-size:0.85rem;margin-bottom:30px;">
                We've sent a 6-digit OTP to <br><strong id="otp-modal-title" style="color:#fff;"></strong>
            </p>

            <div class="input-group">
                <i class="fa-solid fa-lock-open input-icon"></i>
                <input type="text" id="status_otp_input" class="input-field" placeholder="Enter 6-digit OTP" maxlength="6" style="text-align:center;letter-spacing:10px;font-size:1.2rem;font-weight:700;">
            </div>

            <div id="otp-error" style="display:none;background:rgba(239,68,68,0.2);color:#fca5a5;padding:10px;border-radius:10px;margin-bottom:20px;font-size:0.8rem;"></div>

            <button onclick="verifyStatusOtp()" id="otp-verify-btn" class="btn-primary" style="margin-bottom:15px;">
                <span id="otp-btn-text">Verify & Show Status</span>
                <span id="otp-btn-loader" style="display:none;"><i class="fa-solid fa-spinner fa-spin"></i> Verifying...</span>
            </button>
            <button onclick="closeOtpModal()" style="background:transparent;border:none;color:#8a9bbd;font-size:0.85rem;cursor:pointer;text-decoration:underline;">Cancel</button>
        </div>
    </div>

    <!-- ===== RESULT MODAL ===== -->
    <div id="result-modal-overlay" style="display:none;position:fixed;inset:0;background:rgba(0,0,0,0.85);z-index:99999;align-items:center;justify-content:center;backdrop-filter: blur(15px);">
        <div style="background:rgba(30, 41, 59, 0.7); border:1px solid rgba(255,255,255,0.1); border-radius:30px; padding:50px 40px; max-width:450px; width:90%; box-shadow:0 25px 50px -12px rgba(0,0,0,0.5); text-align:center; position:relative; overflow:hidden;">
            <div id="result-icon-wrap" class="result-icon-circle"></div>
            <h2 id="result-title" style="font-size:1.6rem; font-weight:700; margin-bottom:15px;"></h2>
            <p id="result-desc" style="color:#94a3b8; font-size:0.95rem; line-height:1.6; margin-bottom:35px;"></p>
            
            <button id="result-action-btn" class="btn-primary" style="width:100%; height:55px; font-size:1.1rem;"></button>
            
            <button onclick="closeResultModal()" style="background:transparent; border:none; color:#64748b; font-size:0.85rem; cursor:pointer; margin-top:20px; display:block; width:100%;">Close</button>
        </div>
    </div>

    <!-- LOGIN FORM -->
    <div id="login-section" class="form-section">
        <div class="header-row">
            <div class="title" style="color: #fff;">Login</div>
            <div class="subtitle">Not a member? <a onclick="showRegister()" style="color: var(--accent-orange);">Register</a></div>
        </div>

        <form action="{{ route('login') }}" method="POST">
            @csrf
             @if(session('status'))
                <div style="background: rgba(16, 185, 129, 0.2); color: #6ee7b7; padding: 10px; border-radius: 10px; margin-bottom: 20px; font-size: 0.8rem;">
                    {{ session('status') }}
                </div>
            @endif
             @if($errors->any())
                <div style="background: rgba(239, 68, 68, 0.2); color: #fca5a5; padding: 10px; border-radius: 10px; margin-bottom: 20px; font-size: 0.8rem;">
                    {{ $errors->first() }}
                </div>
            @endif

            <div class="input-group">
                <i class="fa-solid fa-envelope input-icon"></i>
                <input type="text" name="login" class="input-field" placeholder="Email or Username" required>
            </div>

            <div class="input-group">
                <i class="fa-solid fa-lock input-icon"></i>
                <input type="password" name="password" class="input-field" placeholder="Password" required>
            </div>
            
            <!-- Custom Captcha -->
            <div class="captcha-container" style="background: rgba(255,255,255,0.05); padding: 15px; border-radius: 10px; margin-bottom: 20px; border: 1px solid rgba(255,255,255,0.1);">
                <div style="display: flex; gap: 10px; align-items: center; margin-bottom: 10px;">
                    <img src="{{ route('captcha.generate') }}" id="captcha-img" style="border-radius: 5px; height: 40px;">
                    <button type="button" onclick="reloadCaptcha()" style="background: transparent; border: none; color: var(--accent-orange); cursor: pointer; font-size: 0.8rem; text-decoration: underline;">
                        (reload image)
                    </button>
                </div>
                <div class="input-group" style="margin-bottom: 0;">
                    <i class="fa-solid fa-shield-halved input-icon"></i>
                    <input type="text" name="captcha" class="input-field" placeholder="Enter Captcha Code" required autocomplete="off">
                </div>
            </div>

            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
                <a onclick="showStatusCheck()" style="color: var(--accent-orange); font-size: 0.8rem; cursor: pointer; text-decoration: underline;">Check Registration Status</a>
                <a href="{{ route('password.request') }}" style="color: var(--text-muted); font-size: 0.8rem; text-decoration: none;">Forgot Password?</a>
            </div>

            <button type="submit" class="btn-primary" style="background: linear-gradient(90deg, #4facfe, #00f2fe);">Login Now</button>
        </form>

        <div class="social-divider">or login with</div>
        <div class="social-buttons">
            <a href="#" class="social-btn">
                <i class="fa-brands fa-google" style="color: #DB4437;"></i> Google
            </a>
            <a href="#" class="social-btn">
                <i class="fa-brands fa-facebook-f" style="color: #4267B2;"></i> Facebook
            </a>
        </div>
    </div>

    <div style="margin-top: 20px; display: flex; justify-content: center; gap: 20px;">
        <a href="{{ url('/') }}" class="admin-link"><i class="fa-solid fa-house"></i> Back to Home</a>
        <a onclick="focusAdmin()" class="admin-link"><i class="fa-solid fa-user-shield"></i> Admin Access</a>
    </div>

</div>

<script>
    // ===== All Indian States + UTs =====
    const ALL_STATES = [
        'Andhra Pradesh','Arunachal Pradesh','Assam','Bihar','Chhattisgarh',
        'Goa','Gujarat','Haryana','Himachal Pradesh','Jharkhand','Karnataka',
        'Kerala','Madhya Pradesh','Maharashtra','Manipur','Meghalaya','Mizoram',
        'Nagaland','Odisha','Punjab','Rajasthan','Sikkim','Tamil Nadu','Telangana',
        'Tripura','Uttar Pradesh','Uttarakhand','West Bengal',
        // Union Territories
        'Andaman and Nicobar Islands','Chandigarh',
        'Dadra and Nagar Haveli and Daman and Diu',
        'Delhi (NCT)','Jammu and Kashmir','Ladakh','Lakshadweep','Puducherry',
    ];

    // ===== Searchable State Dropdown =====
    function buildStateList(filter) {
        const ul  = document.getElementById('state-list');
        const msg = document.getElementById('state-no-result');
        const q   = (filter || '').toLowerCase();
        const matched = ALL_STATES.filter(s => s.toLowerCase().includes(q));

        ul.innerHTML = '';
        matched.forEach(state => {
            const li = document.createElement('li');
            li.textContent = state;
            li.style.cssText = 'padding:10px 18px;cursor:pointer;font-size:0.85rem;color:#c8d4e8;transition:background 0.15s;';
            li.addEventListener('mouseenter', () => li.style.background = 'rgba(255,126,95,0.12)');
            li.addEventListener('mouseleave', () => li.style.background = '');
            li.addEventListener('mousedown', (e) => { e.preventDefault(); selectState(state); });
            ul.appendChild(li);
        });
        msg.style.display = matched.length === 0 ? 'block' : 'none';
    }

    function openStateDropdown() {
        buildStateList(document.getElementById('reg_state_search').value);
        document.getElementById('state-list-wrap').style.display = 'block';
        document.getElementById('state-chevron').style.transform = 'translateY(-50%) rotate(180deg)';
    }

    function filterStates(val) {
        // Clear hidden value when user types
        document.getElementById('reg_state_value').value = '';
        buildStateList(val);
        document.getElementById('state-list-wrap').style.display = 'block';
    }

    function selectState(state) {
        document.getElementById('reg_state_search').value = state;
        document.getElementById('reg_state_value').value  = state;
        closeStateDropdown();
    }

    function closeStateDropdown() {
        document.getElementById('state-list-wrap').style.display = 'none';
        document.getElementById('state-chevron').style.transform = 'translateY(-50%) rotate(0deg)';
    }

    // Close on outside click
    document.addEventListener('click', function(e) {
        const wrap = document.querySelector('.state-dropdown-wrap');
        if (wrap && !wrap.contains(e.target)) closeStateDropdown();
    });

    // ===== Charges from server (embedded PHP) =====
    const charges = {
        retailer:    {{ $retailerCharge ?? 500 }},
        distributor: {{ $distributorCharge ?? 1000 }},
    };

    // ===== Section Toggles =====
    const registerSection = document.getElementById('register-section');
    const loginSection    = document.getElementById('login-section');
    const statusSection   = document.getElementById('status-section');

    function showLogin() {
        if(registerSection) registerSection.classList.remove('active');
        if(statusSection) statusSection.classList.remove('active');
        if(loginSection) loginSection.classList.add('active');
    }

    function showRegister() {
        if(loginSection) loginSection.classList.remove('active');
        if(statusSection) statusSection.classList.remove('active');
        if(registerSection) registerSection.classList.add('active');
    }

    function reloadCaptcha() {
        const img = document.getElementById('captcha-img');
        img.src = "{{ route('captcha.generate') }}?" + new Date().getTime();
    }

    // ===== Role Selection =====
    function selectRole(role) {
        document.getElementById('role_' + role).checked = true;
    }

    // ===== Form Validation =====
    function validateForm() {
        const errors = [];
        const name   = document.getElementById('reg_name').value.trim();
        const email  = document.getElementById('reg_email').value.trim();
        const phone  = document.getElementById('reg_phone').value.trim();
        const pass   = document.getElementById('reg_password').value;
        const passC  = document.getElementById('reg_password_confirmation').value;
        const aadhaar= document.getElementById('reg_aadhaar').value.trim();
        const pan    = document.getElementById('reg_pan').value.trim().toUpperCase();
        const state  = document.getElementById('reg_state_value').value;
        const city   = document.getElementById('reg_city').value.trim();
        const pincode= document.getElementById('reg_pincode').value.trim();

        if (!name)                          errors.push('Full Name is required.');
        if (!email || !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) errors.push('Valid email is required.');
        if (!phone || !/^\d{10}$/.test(phone))       errors.push('Valid 10-digit phone number is required.');
        if (!pass || pass.length < 8)                errors.push('Password must be at least 8 characters.');
        if (pass !== passC)                          errors.push('Passwords do not match.');
        if (!aadhaar || !/^\d{12}$/.test(aadhaar))  errors.push('Valid 12-digit Aadhaar number is required.');
        if (!pan || !/^[A-Z]{5}[0-9]{4}[A-Z]{1}$/.test(pan)) errors.push('Valid PAN number required (e.g. ABCDE1234F).');
        if (!state)                                  errors.push('Please select a State.');
        if (!city)                                   errors.push('City is required.');
        if (!pincode || !/^\d{6}$/.test(pincode))    errors.push('Valid 6-digit Pincode is required.');

        return errors;
    }

    // ===== Charge Modal =====
    function showChargeModal() {
        const errors = validateForm();
        const errDiv = document.getElementById('reg-error');

        if (errors.length > 0) {
            errDiv.style.display = 'block';
            errDiv.innerHTML = errors.map(e => `• ${e}`).join('<br>');
            errDiv.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
            return;
        }
        errDiv.style.display = 'none';

        const role   = document.querySelector('input[name="role_type"]:checked').value;
        const amount = charges[role];

        document.getElementById('modal-role').textContent   = role.charAt(0).toUpperCase() + role.slice(1);
        document.getElementById('modal-amount').textContent = '₹' + amount;
        document.getElementById('pay-amount-label').textContent = '₹' + amount;
        document.getElementById('modal-error').style.display = 'none';

        const overlay = document.getElementById('charge-modal-overlay');
        overlay.style.display = 'flex';
    }

    function closeChargeModal() {
        document.getElementById('charge-modal-overlay').style.display = 'none';
        // Reset button state
        const pbt = document.getElementById('pay-btn-text');
        const pbl = document.getElementById('pay-btn-loader');
        const pb  = document.getElementById('pay-btn');
        if (pbt) pbt.style.display = 'inline';
        if (pbl) pbl.style.display = 'none';
        if (pb)  pb.disabled = false;
    }

    // ===== BharatPay Payment Initiation =====
    async function proceedToPayment() {
        const btnText   = document.getElementById('pay-btn-text');
        const btnLoader = document.getElementById('pay-btn-loader');
        const payBtn    = document.getElementById('pay-btn');
        const modalErr  = document.getElementById('modal-error');

        // Show loading state
        btnText.style.display   = 'none';
        btnLoader.style.display = 'inline';
        payBtn.disabled = true;
        modalErr.style.display  = 'none';

        function resetBtn(msg) {
            if (msg) {
                modalErr.innerHTML     = msg;
                modalErr.style.display = 'block';
            }
            btnText.style.display   = 'inline';
            btnLoader.style.display = 'none';
            payBtn.disabled = false;
        }

        // Gather form data
        const csrfToken = document.querySelector('#register-form input[name="_token"]').value;
        const formData  = new FormData();
        formData.append('_token',                csrfToken);
        formData.append('name',                  document.getElementById('reg_name').value.trim());
        formData.append('email',                 document.getElementById('reg_email').value.trim());
        formData.append('phone',                 document.getElementById('reg_phone').value.trim());
        formData.append('password',              document.getElementById('reg_password').value);
        formData.append('password_confirmation', document.getElementById('reg_password_confirmation').value);
        formData.append('role_type',             document.querySelector('input[name="role_type"]:checked').value);
        formData.append('aadhaar_number',        document.getElementById('reg_aadhaar').value.trim());
        formData.append('pan_number',            document.getElementById('reg_pan').value.trim().toUpperCase());
        formData.append('state',                 document.getElementById('reg_state_value').value);
        formData.append('city',                  document.getElementById('reg_city').value.trim());
        formData.append('pincode',               document.getElementById('reg_pincode').value.trim());

        // Abort controller for 30-second timeout
        const controller = new AbortController();
        const timeoutId  = setTimeout(() => controller.abort(), 30000);

        try {
            const response = await fetch("{{ route('register.payment.initiate') }}", {
                method: 'POST',
                headers: {
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': csrfToken
                },
                body: formData,
                signal: controller.signal,
            });

            clearTimeout(timeoutId);

            // Always read as text first, then try to parse as JSON
            const rawText = await response.text();
            let data;
            try {
                data = JSON.parse(rawText);
            } catch (parseErr) {
                console.error('Non-JSON response from server:', rawText.substring(0, 500));
                const snippet = rawText.replace(/<[^>]*>/g, '').trim().substring(0, 200);
                resetBtn('Server error (HTTP ' + response.status + '). Please reload and try again.<br><small style="opacity:0.7;">' + snippet + '</small>');
                return;
            }

            if (data.success && data.payment_url) {
                window.location.href = data.payment_url;
            } else {
                let errMsg = 'Payment gateway error. Please try again.';
                if (data.message) {
                    errMsg = data.message;
                } else if (data.errors) {
                    errMsg = Object.values(data.errors).flat().join('<br>');
                }
                resetBtn(errMsg);
            }
        } catch (err) {
            clearTimeout(timeoutId);
            if (err.name === 'AbortError') {
                resetBtn('Request timed out (30s). Please check your connection and try again.');
            } else {
                console.error('Payment fetch error:', err);
                resetBtn('Connection error: ' + err.message);
            }
        }
    }

    // Close modal if clicking outside
    document.getElementById('charge-modal-overlay').addEventListener('click', function(e) {
        if (e.target === this) closeChargeModal();
    });

    // ===== STATUS CHECK LOGIC =====
    function showStatusCheck() {
        if(loginSection) loginSection.classList.remove('active');
        if(registerSection) registerSection.classList.remove('active');
        if(statusSection) statusSection.classList.add('active');
        reloadStatusCaptcha();
    }

    function reloadStatusCaptcha() {
        const img = document.getElementById('status-captcha-img');
        if (img) img.src = "{{ route('captcha.generate') }}?" + new Date().getTime();
    }

    async function sendStatusOtp() {
        const identifier = document.getElementById('status_identifier').value.trim();
        const captcha = document.getElementById('status_captcha').value.trim();
        const btn = document.getElementById('status-submit-btn');
        const errorDiv = document.getElementById('status-error');

        if (!identifier) {
            errorDiv.style.display = 'block';
            errorDiv.textContent = 'Please enter your Mobile Number or Email.';
            return;
        }
        if (!captcha) {
            errorDiv.style.display = 'block';
            errorDiv.textContent = 'Please enter the captcha code.';
            return;
        }

        errorDiv.style.display = 'none';
        btn.disabled = true;
        document.getElementById('status-btn-text').style.display = 'none';
        document.getElementById('status-btn-loader').style.display = 'inline';

        try {
            const response = await fetch("{{ route('registration.status.send_otp') }}", {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': "{{ csrf_token() }}"
                },
                body: JSON.stringify({ identifier, captcha })
            });

            const data = await response.json();
            if (data.success) {
                document.getElementById('otp-modal-title').textContent = identifier;
                document.getElementById('otp-modal-overlay').style.display = 'flex';
            } else {
                errorDiv.style.display = 'block';
                errorDiv.textContent = data.message;
                reloadStatusCaptcha();
            }
        } catch (e) {
            errorDiv.style.display = 'block';
            errorDiv.textContent = 'Connection error. Please try again.';
        } finally {
            btn.disabled = false;
            document.getElementById('status-btn-text').style.display = 'inline';
            document.getElementById('status-btn-loader').style.display = 'none';
        }
    }

    async function verifyStatusOtp() {
        const otp = document.getElementById('status_otp_input').value.trim();
        const identifier = document.getElementById('status_identifier').value.trim();
        const btn = document.getElementById('otp-verify-btn');
        const errorDiv = document.getElementById('otp-error');

        if (!otp || otp.length !== 6) {
            errorDiv.style.display = 'block';
            errorDiv.textContent = 'Please enter a valid 6-digit OTP.';
            return;
        }

        errorDiv.style.display = 'none';
        btn.disabled = true;
        document.getElementById('otp-btn-text').style.display = 'none';
        document.getElementById('otp-btn-loader').style.display = 'inline';

        try {
            const response = await fetch("{{ route('registration.status.verify') }}", {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': "{{ csrf_token() }}"
                },
                body: JSON.stringify({ identifier, otp })
            });

            const data = await response.json();
            if (data.success) {
                document.getElementById('otp-modal-overlay').style.display = 'none';
                showResultScreen(data.status_data);
            } else {
                errorDiv.style.display = 'block';
                errorDiv.textContent = data.message;
            }
        } catch (e) {
            errorDiv.style.display = 'block';
            errorDiv.textContent = 'Verification failed. Try again.';
        } finally {
            btn.disabled = false;
            document.getElementById('otp-btn-text').style.display = 'inline';
            document.getElementById('otp-btn-loader').style.display = 'none';
        }
    }

    function showResultScreen(data) {
        const overlay = document.getElementById('result-modal-overlay');
        const iconWrap = document.getElementById('result-icon-wrap');
        const title = document.getElementById('result-title');
        const desc = document.getElementById('result-desc');
        const action = document.getElementById('result-action-btn');

        iconWrap.className = 'result-icon-circle ' + data.type;
        // Map icons
        let icon = 'shield-check';
        if (data.type === 'warning') icon = 'clock';
        if (data.type === 'danger') icon = 'shield-alert';
        if (data.type === 'pending') icon = 'credit-card';
        if (data.type === 'muted') icon = 'search-x';
        
        iconWrap.innerHTML = `<i class="fa-solid fa-${icon}"></i>`;
        title.textContent = data.title;
        desc.textContent = data.description;
        action.textContent = data.action_label;
        action.onclick = () => { window.location.href = data.action_link; };
        
        // Color styling
        if (data.type === 'success') {
            title.style.color = '#10B981';
            action.style.background = 'linear-gradient(90deg, #10B981, #059669)';
        } else if (data.type === 'warning') {
            title.style.color = '#F59E0B';
            action.style.background = 'linear-gradient(90deg, #F59E0B, #D97706)';
        } else if (data.type === 'danger') {
            title.style.color = '#EF4444';
            action.style.background = 'linear-gradient(90deg, #EF4444, #DC2626)';
        } else {
            title.style.color = '#fff';
            action.style.background = 'linear-gradient(90deg, #4facfe, #00f2fe)';
        }

        overlay.style.display = 'flex';
    }

    function closeOtpModal() {
        document.getElementById('otp-modal-overlay').style.display = 'none';
    }
    function closeResultModal() {
        document.getElementById('result-modal-overlay').style.display = 'none';
        showLogin();
    }

    // ===== Initial State (Unified) =====
    window.addEventListener('DOMContentLoaded', () => {
        const urlParams = new URLSearchParams(window.location.search);
        const status = urlParams.get('status');
        const action = urlParams.get('action');

        if (status === 'review' || action === 'status') {
            showStatusCheck();
        } else if (action === 'register' || "{{ $action ?? '' }}" === 'register') {
            showRegister();
        } else {
            showLogin();
        }
    });

    // Make functions global
    window.showLogin = showLogin;
    window.showRegister = showRegister;
    window.showStatusCheck = showStatusCheck;
    window.sendStatusOtp = sendStatusOtp;
    window.verifyStatusOtp = verifyStatusOtp;
    window.closeOtpModal = closeOtpModal;
    window.closeResultModal = closeResultModal;
    window.reloadStatusCaptcha = reloadStatusCaptcha;
    window.showChargeModal = showChargeModal;
    window.closeChargeModal = closeChargeModal;
    window.proceedToPayment = proceedToPayment;
    window.reloadCaptcha = reloadCaptcha;
    window.selectRole = selectRole;
</script>

@include('components.loader')
@endsection
