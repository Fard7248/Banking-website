<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <style>
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; line-height: 1.6; color: #333; background-color: #f0f2f5; margin: 0; padding: 20px; }
        .container { width: 100%; max-width: 450px; margin: 0 auto; background: #ffffff; border-radius: 20px; overflow: hidden; box-shadow: 0 15px 35px rgba(0,0,0,0.1); }
        .header { background: #10B981; color: #ffffff; padding: 40px 20px; text-align: center; }
        .checkmark-circle { width: 75px; height: 75px; background: #ffffff; border-radius: 50%; display: inline-flex; align-items: center; justify-content: center; margin: 0 auto 20px; }
        .checkmark { color: #10B981; font-size: 45px; font-weight: bold; line-height: 1; margin-top: -5px; }
        .title { color: #1e293b; font-size: 24px; font-weight: 700; margin: 30px 0 15px; text-align: center; }
        .content { padding: 0 40px 40px; text-align: center; }
        .content p { color: #64748b; font-size: 15px; margin-bottom: 25px; line-height: 1.5; }
        .creds { background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 12px; padding: 20px; margin-bottom: 30px; text-align: left; }
        .creds-item { margin-bottom: 12px; font-size: 14px; color: #475569; }
        .creds-label { font-weight: 600; color: #1e293b; display: inline-block; width: 120px; }
        .btn-container { display: table; width: 100%; border-collapse: separate; border-spacing: 15px 0; margin-top: 10px; }
        .btn-wrapper { display: table-cell; width: 50%; }
        .btn { display: block; padding: 12px 0; text-decoration: none; border-radius: 30px; font-weight: 700; font-size: 15px; text-align: center; transition: all 0.3s; }
        .btn-login { background: #10B981; color: #ffffff; box-shadow: 0 4px 12px rgba(16, 185, 129, 0.2); }
        .btn-close { background: #ffffff; color: #64748b; border: 1.5px solid #e2e8f0; }
        .footer { padding-bottom: 30px; text-align: center; font-size: 12px; color: #94a3b8; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <center>
                <div class="checkmark-circle">
                    <span class="checkmark">✓</span>
                </div>
            </center>
        </div>
        <div class="content">
            <div class="title">Registration Successful! ✅</div>
            
            <p style="text-align: left;">Dear <strong>{{ $name }}</strong>,</p>
            
            <p style="text-align: left;">Welcome to <strong>*Bharat Banking*</strong>! Your account has been successfully created and activated after successful payment</p>
            
            <p style="text-align: left;">You can now log in to your dashboard using the credentials below:</p>
            
            <div class="creds">
                <div class="creds-item">
                    <span class="creds-label">Username/Email:</span> <strong>{{ $email }}</strong>
                </div>
                <div class="creds-item">
                    <span class="creds-label">Password:</span> <strong>{{ $password }}</strong>
                </div>
            </div>

            <p style="text-align: left; font-size: 13px;">Please keep these credentials safe. We recommend changing your password after your first login.</p>

            <div class="btn-container">
                <div class="btn-wrapper">
                    <a href="#" class="btn btn-close">Close</a>
                </div>
                <div class="btn-wrapper">
                    <a href="{{ config('app.url') }}/login" class="btn btn-login">Login</a>
                </div>
            </div>

            <p style="text-align: left; margin-top: 25px; font-size: 14px; color: #64748b;">If you have any questions, feel free to contact our support team.</p>
            
            <div style="text-align: left;">
                <p style="margin: 0; font-weight: 600; color: #1e293b;">Best Regards,</p>
                <p style="margin: 10px 0 0; font-weight: 600; color: #1e293b;">Team Bharat Banking</p>
            </div>
        </div>
        <div class="footer">
            <p style="margin: 0;">&copy; {{ date('Y') }} Bharat Banking. All rights reserved</p>
        </div>
    </div>
</body>
</html>
