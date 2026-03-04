<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <style>
        body { font-family: 'Inter', sans-serif; line-height: 1.6; color: #334155; margin: 0; padding: 0; background-color: #f8fafc; }
        .wrapper { width: 100%; padding: 40px 0; background-color: #f8fafc; }
        .container { max-width: 600px; margin: 0 auto; background: #ffffff; border-radius: 16px; overflow: hidden; box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1); }
        .header { padding: 40px; background: linear-gradient(135deg, #002B49 0%, #001A2C 100%); color: #ffffff; text-align: center; }
        .header h1 { margin: 0; font-size: 24px; font-weight: 800; }
        .content { padding: 40px; }
        .image-box { margin-bottom: 30px; border-radius: 12px; overflow: hidden; }
        .image-box img { width: 100%; display: block; border-radius: 12px; }
        .message-box { font-size: 16px; color: #475569; }
        .footer { padding: 30px; text-align: center; font-size: 13px; color: #94A3B8; background: #fdfdfd; border-top: 1px solid #f1f5f9; }
        .btn { display: inline-block; padding: 14px 28px; background: #FF5C00; color: #ffffff; text-decoration: none; border-radius: 10px; font-weight: 700; margin-top: 20px; }
    </style>
</head>
<body>
    <div class="wrapper">
        <div class="container">
            <div class="header">
                <h1>{{ \App\Models\SystemSetting::get('gen_app_name', 'Bharat Banking') }}</h1>
            </div>
            <div class="content">
                <h2 style="color: #002B49; margin-bottom: 20px;">{{ $notification->title }}</h2>
                
                @if($notification->image)
                <div class="image-box">
                    <img src="{{ $message->embed(storage_path('app/public/' . $notification->image)) }}" alt="Notification Image">
                </div>
                @endif

                <div class="message-box">
                    {!! $notification->message !!}
                </div>

                <a href="{{ url('/notifications') }}" class="btn">View on Dashboard</a>
            </div>
            <div class="footer">
                &copy; {{ date('Y') }} {{ \App\Models\SystemSetting::get('gen_app_name', 'Bharat Banking') }}. All rights reserved.<br>
                You are receiving this because it is an important system update.
            </div>
        </div>
    </div>
</body>
</html>
