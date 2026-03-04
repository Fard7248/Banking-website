@extends('layouts.dashboard')

@section('title', 'Fast Checkout - ' . \App\Models\SystemSetting::get('gen_app_name', 'Bharat Banking'))

@section('styles')
<style>
    .checkout-card {
        background: rgba(255, 255, 255, 0.95);
        backdrop-filter: blur(20px);
        border-radius: 30px;
        padding: 50px;
        box-shadow: 0 30px 60px rgba(0, 43, 73, 0.1);
        border: 1px solid rgba(255, 255, 255, 0.8);
        max-width: 800px;
        margin: 0 auto;
    }

    .payment-method-btn {
        background: #F8FAFC;
        border: 2px solid #E2E8F0;
        border-radius: 20px;
        padding: 25px;
        cursor: pointer;
        transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 15px;
        position: relative;
        overflow: hidden;
    }

    .payment-method-btn:hover {
        transform: translateY(-8px);
        border-color: #002B49;
        background: white;
        box-shadow: 0 15px 30px rgba(0, 43, 73, 0.08);
    }

    .payment-method-btn.active {
        border-color: #002B49;
        background: #002B49;
        color: white;
    }

    .method-icon {
        width: 60px;
        height: 60px;
        background: white;
        border-radius: 18px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #64748B;
        box-shadow: 0 8px 16px rgba(0,0,0,0.05);
        transition: all 0.3s ease;
    }

    .active .method-icon {
        background: rgba(255,255,255,0.1);
        color: white;
    }

    .amount-display {
        background: linear-gradient(135deg, #002B49 0%, #001A2C 100%);
        color: white;
        padding: 30px;
        border-radius: 20px;
        text-align: center;
        margin-bottom: 40px;
    }

    .qr-container {
        display: none;
        text-align: center;
        padding: 30px;
        background: white;
        border-radius: 20px;
        margin-top: 30px;
    }

    .upi-apps-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 20px;
        margin-top: 30px;
    }
</style>
@endsection

@section('content')
<div class="checkout-card">
    <div class="amount-display">
        <p style="font-size: 13px; font-weight: 700; opacity: 0.7; text-transform: uppercase;">Total Amount Payable</p>
        <h1 style="font-size: 48px; font-weight: 900; margin: 5px 0;">₹{{ number_format($amount, 2) }}</h1>
    </div>

    <h3 style="font-weight: 800; color: #002B49; margin-bottom: 25px;">Select Payment Method</h3>

    <div class="upi-apps-grid">
        <div class="payment-method-btn active" onclick="selectMethod('intent')">
            <div class="method-icon"><i data-lucide="smartphone" style="width: 30px; height: 30px;"></i></div>
            <span style="font-weight: 800; font-size: 15px;">UPI Intent</span>
            <span style="font-size: 11px; opacity: 0.7;">Instant Pay via Apps</span>
        </div>

        <div class="payment-method-btn" onclick="selectMethod('qr')">
            <div class="method-icon"><i data-lucide="qr-code" style="width: 30px; height: 30px;"></i></div>
            <span style="font-weight: 800; font-size: 15px;">Dynamic QR</span>
            <span style="font-size: 11px; opacity: 0.7;">Scan and Pay</span>
        </div>

        <div class="payment-method-btn" onclick="selectMethod('collect')">
            <div class="method-icon"><i data-lucide="mail" style="width: 30px; height: 30px;"></i></div>
            <span style="font-weight: 800; font-size: 15px;">UPI Collect</span>
            <span style="font-size: 11px; opacity: 0.7;">Pay via VPA ID</span>
        </div>
    </div>

    <div id="intent-section" style="margin-top: 40px;">
        <button onclick="payViaIntent()" class="btn-ultra" style="width: 100%; justify-content: center; padding: 22px;">
            <i data-lucide="zap"></i> Pay with UPI App
        </button>
    </div>

    <div id="qr-section" class="qr-container">
        <img id="dynamic-qr" src="" style="width: 200px; height: 200px; margin-bottom: 20px;">
        <p style="font-weight: 800; color: #002B49;">Scan with GPay, PhonePe, Paytm</p>
    </div>
</div>

<script>
    function selectMethod(method) {
        document.querySelectorAll('.payment-method-btn').forEach(btn => btn.classList.remove('active'));
        event.currentTarget.classList.add('active');
        
        // Toggle visibility
        document.getElementById('intent-section').style.display = (method === 'intent') ? 'block' : 'none';
        document.getElementById('qr-section').style.display = (method === 'qr') ? 'block' : 'none';
    }

    async function payViaIntent() {
        showGlobalLoader();
        try {
            const response = await fetch('{{ route("payment.pay.intent") }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({ amount: {{ $amount }} })
            });
            const data = await response.json();
            if (data.success && data.intent_url) {
                window.location.href = data.intent_url;
            } else {
                alert(data.message || 'Payment initiation failed');
            }
        } catch (error) {
            alert('Something went wrong');
        } finally {
            hideGlobalLoader();
        }
    }
</script>
@endsection
