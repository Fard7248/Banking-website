<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>System Maintenance - {{ \App\Models\SystemSetting::get('gen_app_name', 'Bharat Banking') }}</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://unpkg.com/lucide@latest"></script>
    <style>
        body { margin: 0; padding: 0; font-family: 'Plus Jakarta Sans', sans-serif; background: #F8FAFC; color: #1E293B; display: flex; align-items: center; justify-content: center; min-height: 100vh; }
        .card { background: white; padding: 60px; border-radius: 32px; text-align: center; max-width: 500px; width: 90%; box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04); border: 1px solid #F1F5F9; }
        .icon-circle { width: 80px; height: 80px; background: #EEF2FF; color: #6366F1; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 30px; }
        h1 { font-size: 28px; font-weight: 800; color: #002B49; margin-bottom: 20px; }
        p { color: #64748B; line-height: 1.6; font-size: 16px; margin-bottom: 30px; }
        .logo { font-size: 20px; font-weight: 800; color: #002B49; margin-top: 40px; opacity: 0.8; }
        .accent { color: #FF5C00; }
    </style>
</head>
<body>
    <div class="card">
        <div class="icon-circle">
            <i data-lucide="wrench" style="width: 38px; height: 38px;"></i>
        </div>
        <h1>Under Maintenance</h1>
        <p>We're currently performing some critical system upgrades to enhance your banking experience. We'll be back online shortly.</p>
        <div class="logo">
            @php
                $appName = \App\Models\SystemSetting::get('gen_app_name', 'Bharat Banking');
                $parts = explode(' ', $appName, 2);
            @endphp
            <span class="accent">{{ $parts[0] }}</span> {{ $parts[1] ?? '' }}
        </div>
    </div>
    <script>
        lucide.createIcons();
    </script>
</body>
</html>
