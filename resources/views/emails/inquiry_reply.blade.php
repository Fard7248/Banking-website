<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Re: {{ $subject }}</title>
</head>
<body style="margin:0;padding:0;background:#f5f7fa;font-family:'Inter','Segoe UI',sans-serif;">
<table width="100%" cellpadding="0" cellspacing="0" style="background:#f5f7fa;padding:40px 0;">
    <tr>
        <td align="center">
            <table width="600" cellpadding="0" cellspacing="0" style="background:white;border-radius:16px;overflow:hidden;box-shadow:0 4px 20px rgba(0,0,0,0.08);">
                <tr>
                    <td style="background:#002B49;padding:28px 34px;">
                        <div style="font-size:22px;font-weight:800;color:white;">{{ $appName }}</div>
                        <div style="font-size:13px;color:rgba(255,255,255,0.6);margin-top:2px;">Premium Banking Services</div>
                    </td>
                </tr>
                <tr>
                    <td style="padding:36px 34px;">
                        <p style="font-size:16px;font-weight:700;color:#002B49;margin:0 0 8px;">Dear {{ $name }},</p>
                        <p style="font-size:14px;color:#64748b;margin:0 0 24px;line-height:1.6;">Thank you for reaching out to us. Here is our response to your inquiry:</p>

                        <div style="background:#f0f9ff;border-left:4px solid #009999;border-radius:8px;padding:20px;margin-bottom:24px;">
                            <div style="font-size:12px;font-weight:700;color:#009999;text-transform:uppercase;letter-spacing:0.5px;margin-bottom:8px;">Regarding: {{ $subject }}</div>
                            <div style="font-size:15px;color:#1a2e40;line-height:1.7;white-space:pre-wrap;">{{ $reply }}</div>
                        </div>

                        <p style="font-size:14px;color:#64748b;line-height:1.6;">If you have any further questions, feel free to reply to this email or visit our website.</p>
                    </td>
                </tr>
                <tr>
                    <td style="background:#f8fafc;padding:20px 34px;border-top:1px solid #e2e8f0;">
                        <p style="font-size:12px;color:#94a3b8;margin:0;">© {{ date('Y') }} {{ $appName }} | All rights reserved</p>
                    </td>
                </tr>
            </table>
        </td>
    </tr>
</table>
</body>
</html>
