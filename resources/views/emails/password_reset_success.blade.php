<!DOCTYPE html>
<html>
<head>
    <style>
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; line-height: 1.6; color: #333; }
        .container { max-width: 600px; margin: 0 auto; padding: 20px; border: 1px solid #eee; border-radius: 10px; }
        .header { background: #002B49; color: white; padding: 20px; text-align: center; border-radius: 10px 10px 0 0; }
        .content { padding: 30px; }
        .footer { font-size: 12px; color: #777; text-align: center; margin-top: 20px; }
        .alert { background: #f0fdf4; border: 1px solid #22c55e; color: #166534; padding: 15px; border-radius: 8px; margin-bottom: 20px; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>Password Reset Successful</h1>
        </div>
        <div class="content">
            <p>Hello <strong>{{ $name }}</strong>,</p>
            
            <div class="alert">
                <strong>Success!</strong> Your Bharat Banking account password has been successfully changed.
            </div>

            <p>If you did not perform this action, please secure your account immediately by contacting our support team or resetting your password again.</p>
            
            <p>You can now login to your dashboard using your new password.</p>

            <p>Thank you for being a part of Bharat Banking!</p>
        </div>
        <div class="footer">
            <p>&copy; {{ date('Y') }} Bharat Banking. All rights reserved.</p>
        </div>
    </div>
</body>
</html>
