<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registration Successful | Bharat Banking</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://unpkg.com/lucide@latest"></script>
    <style>
        :root {
            --primary-navy: #002B49;
            --accent-green: #10B981;
            --text-main: #1E293B;
            --text-muted: #64748B;
            --bg-blur: rgba(15, 23, 42, 0.95);
        }

        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Plus Jakarta Sans', sans-serif; }
        
        body {
            background-color: #0c1839;
            background: radial-gradient(circle at 50% 50%, #162447 0%, #0c1839 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
        }

        /* --- Lining Loader Overlay --- */
        #loader-overlay {
            position: fixed;
            inset: 0;
            z-index: 99999;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: 20px;
            backdrop-filter: blur(20px);
            background: linear-gradient(135deg, rgba(0, 43, 73, 0.98), rgba(15, 23, 42, 0.98));
            transition: opacity 0.6s ease;
        }

        .pulse-icon {
            width: 100px;
            height: 100px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.1);
            display: flex;
            align-items: center;
            justify-content: center;
            animation: pulseIcon 2s infinite;
        }

        @keyframes pulseIcon {
            0% { transform: scale(1); box-shadow: 0 0 0 0 rgba(255, 255, 255, 0.2); }
            70% { transform: scale(1.05); box-shadow: 0 0 0 20px rgba(255, 255, 255, 0); }
            100% { transform: scale(1); box-shadow: 0 0 0 0 rgba(255, 255, 255, 0); }
        }

        .loader-title { color: white; font-size: 32px; font-weight: 800; letter-spacing: -1px; text-align: center; }
        .loader-subtitle { color: rgba(255, 255, 255, 0.7); font-size: 15px; font-weight: 500; text-align: center; max-width: 80%; }

        .progress-container {
            margin-top: 30px;
            text-align: center;
            width: 320px;
        }

        .progress-label {
            color: rgba(255, 255, 255, 0.5);
            font-size: 11px;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 2px;
            margin-bottom: 12px;
        }

        .progress-bar-wrap {
            width: 100%;
            height: 6px;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 0 20px rgba(0, 0, 0, 0.2);
        }

        .progress-bar-fill {
            width: 0%;
            height: 100%;
            background: linear-gradient(90deg, #FF5C00, #FF8A00);
            border-radius: 10px;
            transition: width 2s cubic-bezier(0.4, 0, 0.2, 1);
            box-shadow: 0 0 15px #FF5C00;
        }

        /* --- Success Card Design --- */
        #success-card {
            display: none;
            width: 100%;
            max-width: 420px;
            background: white;
            border-radius: 30px;
            overflow: hidden;
            box-shadow: 0 40px 100px rgba(0, 0, 0, 0.5);
            animation: cardIn 0.8s cubic-bezier(0.175, 0.885, 0.32, 1.275) forwards;
            position: relative;
            z-index: 10;
        }

        @keyframes cardIn {
            from { opacity: 0; transform: scale(0.9) translateY(40px); }
            to { opacity: 1; transform: scale(1) translateY(0); }
        }

        .card-header {
            background: var(--accent-green);
            padding: 40px 20px;
            text-align: center;
            position: relative;
        }

        .check-icon {
            width: 70px;
            height: 70px;
            background: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--accent-green);
            margin: 0 auto;
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.1);
            animation: checkPop 0.5s cubic-bezier(0.34, 1.56, 0.64, 1) 0.5s forwards;
            transform: scale(0);
        }

        @keyframes checkPop {
            to { transform: scale(1); }
        }

        .card-body { padding: 35px; text-align: center; }
        
        .success-title {
            color: var(--primary-navy);
            font-size: 24px;
            font-weight: 800;
            margin-bottom: 12px;
            letter-spacing: -0.5px;
        }

        .success-desc {
            color: var(--text-muted);
            font-size: 14px;
            line-height: 1.6;
            margin-bottom: 30px;
        }

        .cred-box {
            background: #F8FAFC;
            border: 1px solid #E2E8F0;
            border-radius: 20px;
            padding: 24px;
            margin-bottom: 35px;
            text-align: left;
        }

        .cred-row { margin-bottom: 12px; }
        .cred-row:last-child { margin-bottom: 0; }
        .cred-label { font-size: 10px; font-weight: 800; color: #94A3B8; text-transform: uppercase; letter-spacing: 1px; margin-bottom: 4px; display: block; }
        .cred-value { font-size: 16px; font-weight: 700; color: var(--primary-navy); word-break: break-all; }

        .btn-group { display: flex; gap: 12px; }
        
        .btn-base {
            flex: 1;
            height: 52px;
            border-radius: 14px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 15px;
            font-weight: 700;
            text-decoration: none;
            transition: all 0.3s;
            cursor: pointer;
        }

        .btn-close {
            background: white;
            border: 2px solid #E2E8F0;
            color: #64748B;
        }

        .btn-login {
            background: var(--accent-green);
            border: none;
            color: white;
            box-shadow: 0 10px 20px rgba(16, 185, 129, 0.2);
        }

        .btn-base:hover { transform: translateY(-3px); }
        .btn-login:hover { box-shadow: 0 15px 30px rgba(16, 185, 129, 0.3); }

        .support-text { margin-top: 25px; font-size: 12px; color: var(--text-muted); }
        .support-text a { color: var(--accent-green); text-decoration: none; font-weight: 700; }
    </style>
</head>
<body>
    
    <!-- Step 1: Lining Loading Overlay -->
    <div id="loader-overlay">
        <div class="pulse-icon">
            <i data-lucide="shield-check" style="color: white; width: 45px; height: 45px;"></i>
        </div>
        <div class="loader-title">Account Activated! 🎉</div>
        <div class="loader-subtitle">Your credentials have been generated. Finalizing your secure session...</div>
        
        <div class="progress-container">
            <div class="progress-label">Preparing Dashboard</div>
            <div class="progress-bar-wrap">
                <div id="progress-fill" class="progress-bar-fill"></div>
            </div>
        </div>
    </div>

    <!-- Step 2: Success Card (Popup) -->
    <div id="success-card">
        <div class="card-header">
            <div class="check-icon">
                <i data-lucide="check" style="width: 35px; height: 35px; stroke-width: 3;"></i>
            </div>
        </div>
        
        <div class="card-body">
            <h2 class="success-title">Sign-Up Successfully</h2>
            <p class="success-desc">Dear <b>{{ $name }}</b>, your account is live! Use your credentials to access the platform.</p>

            <div class="cred-box">
                <div class="cred-row">
                    <span class="cred-label">Username / Email</span>
                    <div class="cred-value">{{ $userId }}</div>
                </div>
                <div class="cred-row">
                    <span class="cred-label">Secure Password</span>
                    <div style="display: flex; align-items: center; justify-content: space-between;">
                        <span class="cred-value" style="color: #F59E0B;">{{ $password }}</span>
                        <button onclick="copyPass()" style="background: none; border: none; color: #94A3B8; cursor: pointer;">
                            <i data-lucide="copy" style="width: 18px;"></i>
                        </button>
                    </div>
                </div>
            </div>

            <div class="btn-group">
                <a href="{{ route('home') }}" class="btn-base btn-close">Close</a>
                <a href="{{ route('login') }}" class="btn-base btn-login">Login Now</a>
            </div>

            <p class="support-text">Questions? <a href="#">Contact our support team</a></p>
        </div>
    </div>

    <script>
        lucide.createIcons();

        window.onload = function() {
            const fill = document.getElementById('progress-fill');
            const overlay = document.getElementById('loader-overlay');
            const card = document.getElementById('success-card');

            // 1. Trigger horizontal progress bar (lining loading)
            setTimeout(() => {
                if(fill) fill.style.width = '100%';
            }, 100);

            // 2. Hide loader and show success card after animation completes
            setTimeout(() => {
                overlay.style.opacity = '0';
                setTimeout(() => {
                    overlay.style.display = 'none';
                    card.style.display = 'block';
                    lucide.createIcons(); // Refresh for the check icon in card
                }, 600);
            }, 2500);
        };

        function copyPass() {
            const pass = "{{ $password }}";
            navigator.clipboard.writeText(pass).then(() => {
                alert("Password copied!");
            });
        }
    </script>
</body>
</html>
