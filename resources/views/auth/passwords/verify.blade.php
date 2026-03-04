@extends('layouts.app', ['hideHeader' => true, 'hideFooter' => true])

@section('styles')
<style>
    @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap');

    :root {
        --bg-color: #0c1839;
        --card-bg: rgba(13, 22, 45, 0.85);
        --input-bg: #121e3d;
        --accent-red: #ff3b3b;
        --accent-orange: #ff7e5f;
        --gradient-btn: linear-gradient(90deg, #ff3b3b, #ff7e5f);
        --text-white: #ffffff;
        --text-muted: #8a9bbd;
    }

    * { box-sizing: border-box; margin: 0; padding: 0; }

    body, html {
        height: 100vh;
        width: 100vw;
        font-family: 'Poppins', sans-serif;
        background-color: var(--bg-color);
        background: radial-gradient(circle at 50% 50%, #162447 0%, #0c1839 100%);
        overflow: hidden;
        display: flex;
        align-items: center;
        justify-content: center;
        position: relative;
    }

    /* 3D Shapes */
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
    .shape-bottom-left {
        bottom: -80px;
        left: -80px;
        width: 250px;
        height: 250px;
        background: linear-gradient(45deg, #ff3b3b, #ff7e5f);
        transform: rotate(30deg);
        border-radius: 40px;
    }

    .login-container {
        position: relative;
        z-index: 10;
        width: 100%;
        max-width: 500px; 
        background: var(--card-bg);
        backdrop-filter: blur(25px);
        -webkit-backdrop-filter: blur(25px);
        border-radius: 40px;
        padding: 40px;
        box-shadow: 0 30px 60px rgba(0,0,0,0.5);
        border: 1px solid rgba(255,255,255,0.08);
        text-align: center;
    }

    .title {
        color: var(--accent-orange);
        font-size: 1.8rem;
        font-weight: 600;
        margin-bottom: 10px;
        text-align: center;
    }

    .subtitle {
        color: var(--text-muted);
        font-size: 0.9rem;
        margin-bottom: 30px;
        text-align: center;
    }

    .input-field {
        width: 100%;
        background: var(--input-bg);
        border: 1px solid rgba(255, 255, 255, 0.05);
        border-radius: 50px;
        padding: 12px 20px 12px 50px;
        color: var(--text-white);
        font-size: 0.95rem;
        box-shadow: inset 2px 2px 8px rgba(0,0,0,0.5), inset -2px -2px 8px rgba(255,255,255,0.05);
        outline: none;
        transition: all 0.3s;
    }

    .input-field:focus {
        box-shadow: inset 2px 2px 5px rgba(0,0,0,0.6), inset -2px -2px 5px rgba(255,255,255,0.1), 0 0 15px rgba(255, 59, 59, 0.2);
        border-color: rgba(255, 59, 59, 0.3);
    }

    .input-group {
        position: relative;
        margin-bottom: 25px;
        text-align: left;
    }

    .input-icon {
        position: absolute;
        left: 20px;
        top: 50%;
        transform: translateY(-50%);
        color: #5a6b8c;
        font-size: 1.1rem;
    }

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
        transition: transform 0.2s, box-shadow 0.2s;
    }

    .btn-primary:hover {
        transform: translateY(-2px);
        box-shadow: 0 15px 25px rgba(255, 59, 59, 0.4);
    }
</style>
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
@endsection

@section('content')
<div class="shape shape-top-right"></div>
<div class="shape shape-bottom-left"></div>

<div class="login-container">
    <div class="title">Verify OTP</div>
    <div class="subtitle">Enter the OTP sent to your {{ session('otp_method') == 'email' ? 'Email' : 'WhatsApp Number' }}.</div>

    @if (session('status'))
        <div style="background: rgba(16, 185, 129, 0.2); color: #6ee7b7; padding: 10px; border-radius: 10px; margin-bottom: 20px; font-size: 0.8rem;">
            {{ session('status') }}
        </div>
    @endif
    @if ($errors->any())
        <div style="background: rgba(239, 68, 68, 0.2); color: #fca5a5; padding: 10px; border-radius: 10px; margin-bottom: 20px; font-size: 0.8rem;">
            {{ $errors->first() }}
        </div>
    @endif

    <form method="POST" action="{{ route('password.update') }}">
        @csrf
        <div class="input-group">
            <i class="fa-solid fa-key input-icon"></i>
            <input type="text" name="otp" class="input-field" placeholder="Enter 6-digit OTP" required>
        </div>

        <div class="input-group">
            <i class="fa-solid fa-lock input-icon"></i>
            <input type="password" name="password" class="input-field" placeholder="New Password" required>
        </div>

        <div class="input-group">
            <i class="fa-solid fa-check-circle input-icon"></i>
            <input type="password" name="password_confirmation" class="input-field" placeholder="Confirm Password" required>
        </div>

        <button type="submit" class="btn-primary">Reset Password</button>
    </form>
</div>
@endsection
