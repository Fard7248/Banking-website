<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Email Verification | Bharat Banking</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://unpkg.com/lucide@latest"></script>
    <style>
        :root {
            --primary-bg: #0B0E14;
            --card-bg: #141820;
            --accent-gradient: linear-gradient(90deg, #8B5CF6 0%, #F59E0B 100%);
            --input-bg: rgba(255, 255, 255, 0.05);
            --text-secondary: #94A3B8;
        }

        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Plus Jakarta Sans', sans-serif; }
        
        body {
            background-color: var(--primary-bg);
            background-image: 
                radial-gradient(circle at 10% 20%, rgba(139, 92, 246, 0.15) 0%, transparent 40%),
                radial-gradient(circle at 90% 80%, rgba(245, 158, 11, 0.1) 0%, transparent 40%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
        }

        .glass-card {
            width: 100%;
            max-width: 520px;
            background: var(--card-bg);
            border-radius: 24px;
            padding: 48px;
            position: relative;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5);
            border: 1px solid rgba(255, 255, 255, 0.1);
            animation: fadeIn 0.6s ease-out;
        }

        /* Gradient Border effect */
        .glass-card::before {
            content: '';
            position: absolute;
            inset: -1px;
            padding: 1px;
            border-radius: 24px;
            background: linear-gradient(135deg, rgba(139, 92, 246, 0.5), rgba(245, 158, 11, 0.5), rgba(139, 92, 246, 0.5));
            -webkit-mask: linear-gradient(#fff 0 0) content-box, linear-gradient(#fff 0 0);
            mask: linear-gradient(#fff 0 0) content-box, linear-gradient(#fff 0 0);
            -webkit-mask-composite: xor;
            mask-composite: exclude;
            pointer-events: none;
        }

        @keyframes fadeIn { from { opacity: 0; transform: scale(0.95); } to { opacity: 1; transform: scale(1); } }

        .close-btn {
            position: absolute;
            top: 24px;
            right: 24px;
            color: var(--text-secondary);
            cursor: pointer;
            transition: color 0.3s;
        }
        .close-btn:hover { color: white; }

        .header { display: flex; align-items: center; gap: 12px; margin-bottom: 12px; }
        .header-icon {
            width: 32px; height: 32px;
            background: rgba(139, 92, 246, 0.2);
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #A78BFA;
        }
        h1 { font-size: 24px; font-weight: 700; }

        p.subtitle { color: var(--text-secondary); font-size: 14px; margin-bottom: 40px; }

        .form-label { font-size: 13px; font-weight: 600; color: var(--text-secondary); margin-bottom: 20px; display: block; }

        .otp-group {
            display: flex;
            gap: 12px;
            justify-content: space-between;
            margin-bottom: 40px;
        }

        .otp-input {
            width: 58px;
            height: 64px;
            background: var(--input-bg);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 12px;
            text-align: center;
            font-size: 24px;
            font-weight: 700;
            color: white;
            transition: all 0.3s;
        }

        .otp-input:focus {
            outline: none;
            border-color: #8B5CF6;
            background: rgba(139, 92, 246, 0.05);
            box-shadow: 0 0 0 4px rgba(139, 92, 246, 0.1);
        }

        .btn-verify {
            width: 100%;
            height: 56px;
            background: var(--accent-gradient);
            border: none;
            border-radius: 12px;
            color: white;
            font-size: 15px;
            font-weight: 700;
            cursor: pointer;
            margin-bottom: 16px;
            transition: transform 0.2s, opacity 0.2s;
        }
        .btn-verify:hover { opacity: 0.9; transform: translateY(-1px); }
        .btn-verify:active { transform: translateY(0); }

        .btn-resend {
            width: 100%;
            height: 56px;
            background: rgba(255, 255, 255, 0.03);
            border: 1px solid rgba(255, 255, 255, 0.05);
            border-radius: 12px;
            color: var(--text-secondary);
            font-size: 15px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
        }
        .btn-resend:hover { background: rgba(255, 255, 255, 0.05); color: white; }

        .tip {
            margin-top: 40px;
            font-size: 12px;
            color: var(--text-secondary);
            text-align: left;
        }

        /* Toast Styling */
        #pro-toast {
            position: fixed; top: 30px; left: 50%; transform: translateX(-50%) translateY(-100px);
            background: #F59E0B; color: white; padding: 16px 32px; border-radius: 16px;
            font-weight: 700; box-shadow: 0 15px 35px rgba(245, 158, 11, 0.3); z-index: 10000;
            display: flex; align-items: center; gap: 12px;
            transition: all 0.5s cubic-bezier(0.175, 0.885, 0.32, 1.275); opacity: 0;
            font-size: 14px;
        }

        .countdown-text {
            font-size: 14px;
            color: var(--text-secondary);
            margin-top: 12px;
            display: block;
        }
    </style>
</head>
<body>
    <div class="glass-card">
        <div class="close-btn" onclick="window.history.back()">
            <i data-lucide="x" style="width: 20px;"></i>
        </div>

        <div class="header">
            <div class="header-icon">
                <i data-lucide="sparkles" style="width: 18px;"></i>
            </div>
            <h1>Secure Verification</h1>
        </div>
        
        <p class="subtitle">A 6-digit secure code has been sent to your registered <b>WhatsApp</b> and <b>Email</b>. Enter it below to continue.</p>

        @if($errors->any())
            <div style="background: rgba(239, 68, 68, 0.1); color: #F87171; padding: 12px; border-radius: 12px; font-size: 13px; font-weight: 600; margin-bottom: 24px; border: 1px solid rgba(239, 68, 68, 0.2);">
                {{ $errors->first() }}
            </div>
        @endif

        <form action="{{ url('/login/otp-verify') }}" method="POST">
            @csrf
            <span class="form-label">6-digit code</span>
            <div class="otp-group">
                <input type="text" name="otp_digits[]" class="otp-input" maxlength="1" oninput="moveToNext(this, 1)" onkeydown="handleBackspace(this, 0)" autocomplete="off">
                <input type="text" name="otp_digits[]" class="otp-input" maxlength="1" oninput="moveToNext(this, 2)" onkeydown="handleBackspace(this, 1)" autocomplete="off">
                <input type="text" name="otp_digits[]" class="otp-input" maxlength="1" oninput="moveToNext(this, 3)" onkeydown="handleBackspace(this, 2)" autocomplete="off">
                <input type="text" name="otp_digits[]" class="otp-input" maxlength="1" oninput="moveToNext(this, 4)" onkeydown="handleBackspace(this, 3)" autocomplete="off">
                <input type="text" name="otp_digits[]" class="otp-input" maxlength="1" oninput="moveToNext(this, 5)" onkeydown="handleBackspace(this, 4)" autocomplete="off">
                <input type="text" name="otp_digits[]" class="otp-input" maxlength="1" oninput="updateHidden(this)" onkeydown="handleBackspace(this, 5)" autocomplete="off">
            </div>

            <input type="hidden" name="otp" id="final-otp">

            <button type="submit" class="btn-verify">Verify</button>
            <button type="button" class="btn-resend" id="resend-btn" onclick="handleResend()">Resend code</button>
            
            <span id="countdown-timer" class="countdown-text" style="display: none; text-align: center;">
                Resend available in <b id="seconds">30</b>s
            </span>
        </form>

        <p class="tip">Tip: Check your WhatsApp messages and Email (including spam folder) for the code.</p>
    </div>

    <!-- Include Global Loader -->
    @include('components.loader')

    <!-- Toast Notification -->
    <div id="pro-toast">
        <i data-lucide="check-circle" style="width: 20px;"></i>
        <span id="toast-msg">Resend OTP Successfully Sent</span>
    </div>

    <script>
        lucide.createIcons();

        // Show Loader on Form Submit
        document.querySelector('form').addEventListener('submit', function() {
            showGlobalLoader();
        });

        const inputs = document.querySelectorAll('.otp-input');
        const finalOtp = document.getElementById('final-otp');

        function moveToNext(el, nextIdx) {
            if (el.value.length === 1 && nextIdx < 6) {
                inputs[nextIdx].focus();
            }
            updateHidden();
        }

        function handleBackspace(el, idx) {
            if (event.key === 'Backspace' && !el.value && idx > 0) {
                inputs[idx - 1].focus();
            }
        }

        function updateHidden() {
            let code = '';
            inputs.forEach(i => code += i.value);
            finalOtp.value = code;
        }

        function showToast(msg) {
            const toast = document.getElementById('pro-toast');
            document.getElementById('toast-msg').innerText = msg;
            toast.style.opacity = '1';
            toast.style.transform = 'translateX(-50%) translateY(0)';
            
            setTimeout(() => {
                toast.style.opacity = '0';
                toast.style.transform = 'translateX(-50%) translateY(-100px)';
            }, 4000);
        }

        function handleResend() {
            const btn = document.getElementById('resend-btn');
            const countdown = document.getElementById('countdown-timer');
            const secondsSpan = document.getElementById('seconds');
            
            btn.style.pointerEvents = 'none';
            btn.style.opacity = '0.5';

            fetch('{{ route("login.otp.resend") }}', {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Content-Type': 'application/json'
                }
            })
            .then(response => response.json())
            .then(data => {
                if(data.success) {
                    showToast("Resend OTP Successfully Sent");
                    
                    btn.style.display = 'none';
                    countdown.style.display = 'block';
                    let timeLeft = 30;
                    
                    const interval = setInterval(() => {
                        timeLeft--;
                        secondsSpan.innerText = timeLeft;
                        if(timeLeft <= 0) {
                            clearInterval(interval);
                            btn.style.display = 'block';
                            btn.style.pointerEvents = 'auto';
                            btn.style.opacity = '1';
                            countdown.style.display = 'none';
                        }
                    }, 1000);
                } else {
                    showToast(data.message);
                    btn.style.pointerEvents = 'auto';
                    btn.style.opacity = '1';
                }
            })
            .catch(error => {
                console.error('Error:', error);
                btn.style.pointerEvents = 'auto';
                btn.style.opacity = '1';
            });
        }
    </script>
</body>
</html>
