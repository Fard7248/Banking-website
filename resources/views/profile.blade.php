@extends('layouts.dashboard')

@section('styles')
<style>
    :root {
        --premium-bg: #0f172a;
        --pro-orange: #f97316;
        --glass-bg: rgba(255, 255, 255, 0.03);
        --glass-border: rgba(255, 255, 255, 0.08);
        --accent-glow: 0 0 30px rgba(249, 115, 22, 0.15);
    }

    .profile-hero {
        background: linear-gradient(135deg, #002B49 0%, #001524 100%);
        border-radius: 30px;
        padding: 50px;
        position: relative;
        overflow: hidden;
        border: 1px solid var(--glass-border);
        box-shadow: var(--card-shadow);
        margin-bottom: 40px;
    }

    .profile-hero::before {
        content: '';
        position: absolute;
        top: -50%;
        right: -10%;
        width: 400px;
        height: 400px;
        background: radial-gradient(circle, rgba(255, 92, 0, 0.1) 0%, transparent 70%);
        pointer-events: none;
    }

    .glass-card {
        background: white;
        backdrop-filter: blur(10px);
        border: 1px solid #f1f5f9;
        border-radius: 24px;
        padding: 40px;
        transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.02);
    }

    .glass-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.05);
    }

    .form-label {
        color: #64748B;
        font-size: 11px;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 1px;
        margin-bottom: 10px;
        display: block;
    }

    .pro-input {
        width: 100%;
        background: #F8FAFC;
        border: 2px solid #F1F5F9;
        border-radius: 16px;
        padding: 15px 20px;
        font-size: 15px;
        color: #0F172A;
        font-weight: 600;
        transition: all 0.3s;
        outline: none;
    }

    .pro-input:focus {
        border-color: #FF5C00;
        background: white;
        box-shadow: 0 0 0 4px rgba(255, 92, 0, 0.1);
    }

    .pro-btn {
        background: #002B49;
        color: white;
        border: none;
        padding: 16px 32px;
        border-radius: 16px;
        font-weight: 800;
        font-size: 14px;
        display: flex;
        align-items: center;
        gap: 12px;
        cursor: pointer;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        box-shadow: 0 10px 15px -3px rgba(0, 43, 73, 0.2);
    }

    .pro-btn:hover {
        background: #001a2c;
        transform: scale(1.02);
        box-shadow: 0 15px 25px -5px rgba(0, 43, 73, 0.3);
    }

    /* Professional Toggle Switch */
    .otp-toggle-container {
        display: flex;
        align-items: center;
        justify-content: space-between;
        background: #F8FAFC;
        padding: 24px;
        border-radius: 20px;
        border: 1px solid #F1F5F9;
    }

    .switch-pro {
        position: relative;
        display: inline-block;
        width: 60px;
        height: 32px;
    }

    .switch-pro input { opacity: 0; width: 0; height: 0; }

    .slider-pro {
        position: absolute;
        cursor: pointer;
        top: 0; left: 0; right: 0; bottom: 0;
        background-color: #E2E8F0;
        transition: .4s;
        border-radius: 34px;
    }

    .slider-pro:before {
        position: absolute;
        content: "";
        height: 24px;
        width: 24px;
        left: 4px;
        bottom: 4px;
        background-color: white;
        transition: .4s;
        border-radius: 50%;
        box-shadow: 0 2px 4px rgba(0,0,0,0.1);
    }

    input:checked + .slider-pro { background-color: #FF5C00; }
    input:checked + .slider-pro:before { transform: translateX(28px); }

    .toast-pro {
        position: fixed;
        bottom: 30px;
        right: 30px;
        background: #002B49;
        color: white;
        padding: 16px 30px;
        border-radius: 16px;
        font-weight: 700;
        font-size: 14px;
        display: none;
        align-items: center;
        gap: 12px;
        z-index: 10000;
        animation: slideUp 0.4s ease-out;
        box-shadow: 0 20px 25px -5px rgba(0,0,0,0.2);
    }

    @keyframes slideUp { from { transform: translateY(100px); opacity: 0; } to { transform: translateY(0); opacity: 1; } }

    .avatar-wrapper {
        position: relative;
        width: 140px;
        height: 140px;
        border-radius: 50%;
        border: 4px solid white;
        box-shadow: 0 10px 20px rgba(0,0,0,0.1);
        z-index: 2;
        background: white;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .avatar-wrapper img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        border-radius: 50%;
    }

    .initials-large {
        font-size: 48px;
        font-weight: 800;
        color: #FF5C00;
    }

    .profile-info h1 {
        font-size: 32px;
        font-weight: 800;
        color: white;
        margin-bottom: 8px;
    }

    .profile-info p {
        color: rgba(255,255,255,0.6);
        font-weight: 600;
        font-size: 15px;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .security-badge {
        background: rgba(16, 185, 129, 0.15);
        color: #10B981;
        padding: 6px 12px;
        border-radius: 12px;
        font-size: 12px;
        font-weight: 800;
        border: 1px solid rgba(16, 185, 129, 0.2);
    }
</style>
@endsection

@section('content')
<!-- Hero Section -->
<div class="profile-hero">
    <div style="display: flex; align-items: center; gap: 40px; position: relative; z-index: 2;">
        <div class="avatar-wrapper">
            @if($user->profile_pic)
                <img src="{{ asset('storage/' . $user->profile_pic) }}" alt="Avatar">
            @else
                @php $initials = collect(explode(' ', $user->name))->map(fn($n) => substr($n, 0, 1))->take(2)->join(''); @endphp
                <span class="initials-large">{{ $initials }}</span>
            @endif
        </div>
        <div class="profile-info">
            <h1>{{ $user->name }}</h1>
            <p>
                <i data-lucide="shield-check" style="width: 18px; color: #FF5C00;"></i>
                {{ strtoupper($user->role) }} Account
            </p>
            <div style="margin-top: 20px; display: flex; gap: 12px;">
                <span class="security-badge">
                    <i data-lucide="verified" style="width: 14px; margin-right: 4px;"></i> Verified Partner
                </span>
                <span class="security-badge" style="background: rgba(255,92,0,0.1); color: #FF5C00; border-color: rgba(255,92,0,0.2);">
                    <i data-lucide="zap" style="width: 14px; margin-right: 4px;"></i> Premium Access
                </span>
            </div>
        </div>
    </div>
</div>

<div style="display: grid; grid-template-columns: 1fr 400px; gap: 40px;">
    <!-- Main Settings -->
    <div style="display: flex; flex-direction: column; gap: 40px;">
        
        <!-- Personal Info -->
        <div class="glass-card">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 35px;">
                <h3 style="font-size: 20px; font-weight: 800; color: #002B49; display: flex; align-items: center; gap: 12px;">
                    <i data-lucide="user-circle" style="width: 24px; color: #FF5C00;"></i> Account Identity
                </h3>
            </div>
            
            <form action="{{ route('profile.update') }}" method="POST">
                @csrf
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 25px;">
                    <div class="form-group">
                        <label class="form-label">Full Legal Name</label>
                        <input type="text" name="name" value="{{ $user->name }}" class="pro-input">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Primary Email</label>
                        <input type="email" name="email" value="{{ $user->email }}" class="pro-input">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Mobile Contact</label>
                        <input type="text" name="phone" value="{{ $user->phone }}" class="pro-input">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Authentication Role</label>
                        <input type="text" value="{{ ucfirst($user->role) }}" class="pro-input" readonly style="background: #F1F5F9; cursor: not-allowed; border-color: #E2E8F0; color: #64748B;">
                    </div>
                </div>
                <div style="margin-top: 35px; display: flex; justify-content: flex-end;">
                    <button type="submit" class="pro-btn">
                        <i data-lucide="refresh-cw" style="width: 18px;"></i> Update Identity
                    </button>
                </div>
            </form>
        </div>

        <!-- Security -->
        <div class="glass-card">
            <h3 style="font-size: 20px; font-weight: 800; color: #002B49; margin-bottom: 35px; display: flex; align-items: center; gap: 12px;">
                <i data-lucide="lock" style="width: 24px; color: #EF4444;"></i> Zero-Trust Security
            </h3>
            
            <form action="{{ route('profile.password') }}" method="POST">
                @csrf
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 25px;">
                    <div class="form-group" style="grid-column: span 2;">
                        <label class="form-label">Current Master Password</label>
                        <input type="password" name="current_password" class="pro-input" placeholder="Verify your current identity">
                    </div>
                    <div class="form-group">
                        <label class="form-label">New Secure Password</label>
                        <input type="password" name="password" class="pro-input" placeholder="Strong characters requested">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Confirm New Password</label>
                        <input type="password" name="password_confirmation" class="pro-input" placeholder="Repeat for security">
                    </div>
                </div>
                <div style="margin-top: 35px; display: flex; justify-content: flex-end;">
                    <button type="submit" class="pro-btn" style="background: #EF4444; box-shadow: 0 10px 15px -3px rgba(239, 68, 68, 0.2);">
                        <i data-lucide="shield-alert" style="width: 18px;"></i> Rotate Master Key
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Features & Sidebar -->
    <div style="display: flex; flex-direction: column; gap: 40px;">
        
        <!-- OTP Login Feature -->
        <div class="glass-card" style="border-top: 5px solid #FF5C00;">
            <div style="text-align: center; margin-bottom: 30px;">
                <div style="width: 60px; height: 60px; background: rgba(255,92,0,0.1); border-radius: 20px; display: flex; align-items: center; justify-content: center; margin: 0 auto 20px;">
                    <i data-lucide="smartphone" style="width: 30px; color: #FF5C00;"></i>
                </div>
                <h4 style="font-size: 18px; font-weight: 800; color: #002B49;">OTP Login Flow</h4>
                <p style="font-size: 13px; color: #64748B; font-weight: 600; margin-top: 8px;">Skip passwords. Login securely with a dynamic OTP sent to your registered device.</p>
            </div>

            <div class="otp-toggle-container">
                <div>
                    <div style="font-weight: 800; color: #002B49; font-size: 14px;">Enable OTP Login</div>
                    <div style="font-size: 11px; color: #94A3B8; font-weight: 700;">Recommended for Pro users</div>
                </div>
                <label class="switch-pro">
                    <input type="checkbox" id="otp-toggle" {{ $user->otp_login_enabled ? 'checked' : '' }}>
                    <span class="slider-pro"></span>
                </label>
            </div>
            
            <div style="margin-top: 25px; padding: 15px; background: #F1F5F9; border-radius: 12px; font-size: 12px; color: #64748B; font-weight: 600;">
                <i data-lucide="info" style="width: 14px; margin-right: 6px; vertical-align: middle;"></i>
                When enabled, traditional password login will be replaced by a secure OTP flow for enhanced protection.
            </div>
        </div>

        <!-- Avatar Upload -->
        <div class="glass-card" style="text-align: center;">
            <h4 style="font-size: 16px; font-weight: 800; color: #002B49; margin-bottom: 25px;">Avatar Identity</h4>
            <div style="width: 100px; height: 100px; border-radius: 50%; background: #F1F5F9; margin: 0 auto 25px; display: flex; align-items: center; justify-content: center; overflow: hidden; border: 2px solid #FF5C00;">
                @if($user->profile_pic)
                    <img src="{{ asset('storage/' . $user->profile_pic) }}" style="width: 100%; height: 100%; object-fit: cover;">
                @else
                    <i data-lucide="image" style="width: 30px; color: #94A3B8;"></i>
                @endif
            </div>
            <form action="{{ route('profile.avatar') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <label for="avatar-input" class="pro-btn" style="width: 100%; justify-content: center; background: white; color: #002B49; border: 2px solid #F1F5F9; box-shadow: none;">
                    <i data-lucide="camera" style="width: 18px;"></i> Upload New Snapshot
                </label>
                <input type="file" name="avatar" id="avatar-input" style="display: none;" onchange="this.form.submit()">
            </form>
        </div>

        <!-- System Intelligence -->
        <div class="glass-card" style="background: linear-gradient(135deg, #002B49 0%, #001524 100%); border: none;">
            <h4 style="font-size: 14px; font-weight: 800; color: white; margin-bottom: 25px; opacity: 0.8; text-transform: uppercase; letter-spacing: 1px;">System Insights</h4>
            <div style="display: flex; flex-direction: column; gap: 20px;">
                <div style="display: flex; justify-content: space-between;">
                    <span style="color: rgba(255,255,255,0.5); font-size: 13px; font-weight: 600;">Trust Level</span>
                    <span style="color: #10B981; font-size: 13px; font-weight: 800;">Grade A+</span>
                </div>
                <div style="display: flex; justify-content: space-between;">
                    <span style="color: rgba(255,255,255,0.5); font-size: 13px; font-weight: 600;">Risk Index</span>
                    <span style="color: white; font-size: 13px; font-weight: 800;">Low / 0.02</span>
                </div>
                <div style="display: flex; justify-content: space-between;">
                    <span style="color: rgba(255,255,255,0.5); font-size: 13px; font-weight: 600;">Membership</span>
                    <span style="color: #FF5C00; font-size: 13px; font-weight: 800;">Legendary</span>
                </div>
            </div>
        </div>
    </div>
</div>

<div id="pro-toast" class="toast-pro">
    <i data-lucide="check-circle" style="width: 20px; color: #10B981;"></i>
    <span id="toast-message">Configuration updated.</span>
</div>
@endsection

@section('scripts')
<script>
    document.getElementById('otp-toggle').addEventListener('change', async function() {
        const enabled = this.checked;
        const toast = document.getElementById('pro-toast');
        const message = document.getElementById('toast-message');

        try {
            const response = await fetch("{{ route('profile.otp.toggle') }}", {
                method: "POST",
                headers: {
                    "Content-Type": "application/json",
                    "X-CSRF-TOKEN": "{{ csrf_token() }}"
                },
                body: JSON.stringify({ enabled: enabled.toString() })
            });

            const data = await response.json();
            
            message.innerText = data.success ? data.message : "Error updating flow.";
            toast.style.display = 'flex';
            
            setTimeout(() => {
                toast.style.display = 'none';
            }, 3000);
        } catch (error) {
            console.error(error);
            message.innerText = "System connection failure.";
            toast.style.display = 'flex';
        }
    });
</script>
@endsection
