<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <style>
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; line-height: 1.6; color: #333; background-color: #f0f2f5; margin: 0; padding: 20px; }
        .container { width: 100%; max-width: 400px; margin: 0 auto; background: #ffffff; border-radius: 20px; overflow: hidden; box-shadow: 0 10px 25px rgba(0,0,0,0.05); border: 1px solid #e5e7eb; }
        .content { padding: 40px 30px; text-align: center; }
        .checkmark-circle { width: 80px; height: 80px; background: #10B981; border-radius: 50%; display: inline-flex; align-items: center; justify-content: center; margin-bottom: 25px; }
        .checkmark { color: #ffffff; font-size: 45px; font-weight: bold; line-height: 1; }
        .title { color: #1e293b; font-size: 26px; font-weight: 800; margin-bottom: 30px; letter-spacing: -0.5px; }
        .details-table { width: 100%; margin-bottom: 35px; border-collapse: collapse; }
        .details-table td { padding: 8px 0; font-size: 15px; color: #1e293b; }
        .details-label { font-weight: 700; text-align: left; width: 45%; }
        .details-value { font-weight: 500; text-align: right; color: #4b5563; }
        .btn-done { display: block; width: 100%; padding: 16px 0; background-color: #404040; color: #ffffff; text-decoration: none; border-radius: 8px; font-weight: 700; font-size: 14px; text-transform: uppercase; letter-spacing: 1px; transition: background 0.3s; }
        .footer { padding: 20px; text-align: center; font-size: 12px; color: #9ca3af; }
    </style>
</head>
<body>
    <div style="display:none; color:white;">Payment Confirmed! ✅</div>
    <div class="container">
        <div class="content">
            <div class="checkmark-circle">
                <span class="checkmark">✓</span>
            </div>
            
            <div class="title">Payment Confirmed!</div>
            
            <table class="details-table">
                <tr>
                    <td class="details-label">Amount:</td>
                    <td class="details-value">₹{{ number_format($amount, 2) }}</td>
                </tr>
                <tr>
                    <td class="details-label">Date:</td>
                    <td class="details-value">{{ date('M d, Y') }}</td>
                </tr>
                <tr>
                    <td class="details-label">Transaction ID:</td>
                    <td class="details-value">{{ $txid }}</td>
                </tr>
                @if(isset($new_balance))
                <tr>
                    <td class="details-label">New Balance:</td>
                    <td class="details-value">₹{{ number_format($new_balance, 2) }}</td>
                </tr>
                @endif
            </table>

            <a href="{{ config('app.url') }}" class="btn-done">DONE</a>
        </div>
    </div>
    <div class="footer">
        &copy; {{ date('Y') }} Bharat Banking. All rights reserved.
    </div>
</body>
</html>
