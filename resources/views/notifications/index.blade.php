@extends('layouts.dashboard')

@section('title', 'Notifications - ' . \App\Models\SystemSetting::get('gen_app_name', 'Bharat Banking'))

@section('content')
<div style="display: flex; gap: 30px; align-items: flex-start;">
    <!-- Sidebar / Settings (Left side) -->
    <div style="width: 300px; flex-shrink: 0; display: flex; flex-direction: column; gap: 20px;">
        <div style="background: white; border-radius: 20px; padding: 25px; box-shadow: var(--card-shadow); border: 1px solid #f1f5f9;">
            <h6 style="font-size: 14px; font-weight: 800; color: #002B49; margin-bottom: 20px; display: flex; align-items: center; gap: 10px;">
                <i data-lucide="filter" style="width: 18px; color: #FF5C00;"></i> Filter by Date
            </h6>
            <form action="{{ route('notifications.index') }}" method="GET">
                <input type="date" name="date" value="{{ request('date') }}" 
                    style="width: 100%; padding: 12px 15px; border-radius: 12px; border: 1px solid #e2e8f0; font-family: inherit; font-size: 13px; outline: none; margin-bottom: 15px;">
                <button type="submit" style="width: 100%; background: #002B49; color: white; border: none; padding: 12px; border-radius: 12px; font-weight: 700; cursor: pointer; transition: all 0.3s ease; font-size: 13px;">Apply Filter</button>
            </form>
        </div>

        <div style="background: white; border-radius: 20px; padding: 25px; box-shadow: var(--card-shadow); border: 1px solid #f1f5f9;">
            <h6 style="font-size: 14px; font-weight: 800; color: #002B49; margin-bottom: 20px; display: flex; align-items: center; gap: 10px;">
                <i data-lucide="settings" style="width: 18px; color: #FF5C00;"></i> Preferences
            </h6>
            <form action="{{ route('notifications.settings.update') }}" method="POST">
                @csrf
                @php $categories = ['info', 'alert', 'offer', 'transaction']; @endphp
                @foreach($categories as $cat)
                <div style="margin-bottom: 20px;">
                    <label style="font-size: 11px; font-weight: 800; color: #94A3B8; text-transform: uppercase; letter-spacing: 0.5px; display: block; margin-bottom: 10px;">{{ $cat }}</label>
                    <div style="display: flex; flex-direction: column; gap: 8px;">
                        <label style="display: flex; align-items: center; gap: 10px; cursor: pointer; font-size: 13px; color: #64748B;">
                            <input type="checkbox" name="settings[{{ $cat }}][push]" {{ !isset($settings[$cat]) || $settings[$cat]->push_enabled ? 'checked' : '' }} style="accent-color: #002B49;">
                            Push Notification
                        </label>
                        <label style="display: flex; align-items: center; gap: 10px; cursor: pointer; font-size: 13px; color: #64748B;">
                            <input type="checkbox" name="settings[{{ $cat }}][email]" {{ isset($settings[$cat]) && $settings[$cat]->email_enabled ? 'checked' : '' }} style="accent-color: #002B49;">
                            Email Notification
                        </label>
                    </div>
                </div>
                @endforeach
                <button type="submit" style="width: 100%; background: transparent; color: #002B49; border: 2px solid #002B49; padding: 10px; border-radius: 12px; font-weight: 700; cursor: pointer; transition: all 0.3s ease; font-size: 13px;">Save Settings</button>
            </form>
        </div>
    </div>

    <!-- Notification List (Right side) -->
    <div style="flex: 1;">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 25px; background: white; padding: 20px 30px; border-radius: 20px; box-shadow: var(--card-shadow); border: 1px solid #f1f5f9;">
            <div style="display: flex; align-items: center; gap: 20px;">
                <div style="width: 50px; height: 50px; background: rgba(0, 43, 73, 0.05); border-radius: 15px; display: flex; align-items: center; justify-content: center; color: #002B49;">
                    <i data-lucide="bell" style="width: 24px;"></i>
                </div>
                <div>
                    <h1 style="font-size: 22px; font-weight: 800; color: #002B49; margin: 0;">Your Notifications</h1>
                    <p style="color: #64748B; font-size: 13px; margin: 0;">Stay informed about your account activity</p>
                </div>
            </div>
            <div style="display: flex; gap: 10px;">
                <form action="{{ route('notifications.mark-all-read') }}" method="POST">
                    @csrf
                    <button type="submit" style="background: #f1f5f9; color: #002B49; border: none; padding: 10px 18px; border-radius: 10px; font-size: 13px; font-weight: 700; cursor: pointer; display: flex; align-items: center; gap: 8px;">
                        <i data-lucide="check-check" style="width: 16px;"></i> Mark all read
                    </button>
                </form>
                <form action="{{ route('notifications.clear-all') }}" method="POST" onsubmit="return confirm('Are you sure?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" style="background: rgba(239, 68, 68, 0.1); color: #EF4444; border: none; padding: 10px 18px; border-radius: 10px; font-size: 13px; font-weight: 700; cursor: pointer; display: flex; align-items: center; gap: 8px;">
                        <i data-lucide="trash-2" style="width: 16px;"></i> Clear All
                    </button>
                </form>
            </div>
        </div>

        <div style="display: flex; flex-direction: column; gap: 15px;">
            @forelse($notifications as $notif)
            <div class="notif-card {{ !$notif->is_read ? 'unread' : '' }}" 
                style="background: white; border-radius: 20px; padding: 25px; border-left: 6px solid {{ $notif->type == 'error' ? '#EF4444' : ($notif->type == 'warning' ? '#F59E0B' : '#002B49') }}; box-shadow: var(--card-shadow); transition: all 0.3s ease; position: relative;">
                
                <div style="display: flex; gap: 25px; align-items: flex-start;">
                    <div style="width: 45px; height: 45px; border-radius: 14px; flex-shrink: 0; display: flex; align-items: center; justify-content: center; background: {{ $notif->type == 'error' ? 'rgba(239, 68, 68, 0.1)' : ($notif->type == 'warning' ? 'rgba(245, 158, 11, 0.1)' : 'rgba(0, 43, 73, 0.05)') }}; color: {{ $notif->type == 'error' ? '#EF4444' : ($notif->type == 'warning' ? '#F59E0B' : '#002B49') }};">
                        <i data-lucide="{{ $notif->type === 'error' ? 'alert-circle' : ($notif->type === 'warning' ? 'bell' : 'info') }}" style="width: 20px;"></i>
                    </div>
                    
                    <div style="flex: 1;">
                        <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 8px;">
                            <h5 style="font-size: 16px; font-weight: 800; color: #002B49; margin: 0;">{{ $notif->title }}</h5>
                            <span style="font-size: 11px; font-weight: 700; color: #94A3B8; display: flex; align-items: center; gap: 5px;">
                                <i data-lucide="clock" style="width: 12px;"></i> {{ $notif->created_at->diffForHumans() }}
                            </span>
                        </div>
                        
                        <div style="font-size: 14px; color: #64748B; line-height: 1.6;">
                            {!! $notif->message !!}
                        </div>

                        @if($notif->image)
                        <div style="margin-top: 15px; border-radius: 15px; overflow: hidden; border: 1px solid #f1f5f9; display: inline-block;">
                            <img src="{{ asset('storage/' . $notif->image) }}" style="max-width: 100%; max-height: 300px; display: block; object-fit: contain;">
                        </div>
                        @endif

                        <div style="margin-top: 20px; padding-top: 15px; border-top: 1px solid #f1f5f9; display: flex; justify-content: space-between; align-items: center;">
                            <span style="background: #f1f5f9; color: #64748B; font-size: 11px; font-weight: 700; padding: 4px 12px; border-radius: 50px; text-transform: uppercase; letter-spacing: 0.5px;">{{ $notif->category }}</span>
                            
                            @if(!$notif->is_read)
                            <form action="{{ route('notifications.mark-read', $notif->id) }}" method="POST">
                                @csrf
                                <button type="submit" style="background: transparent; border: none; color: #002B49; font-size: 13px; font-weight: 700; cursor: pointer; text-decoration: none;">Mark as read</button>
                            </form>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
            @empty
            <div style="background: white; border-radius: 20px; padding: 80px 40px; text-align: center; box-shadow: var(--card-shadow); border: 1px solid #f1f5f9;">
                <div style="width: 100px; height: 100px; background: #f8fafc; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 25px; color: #cbd5e1;">
                    <i data-lucide="bell-off" style="width: 40px; height: 40px;"></i>
                </div>
                <h4 style="font-size: 20px; font-weight: 800; color: #002B49; margin-bottom: 10px;">No notifications yet</h4>
                <p style="color: #94A3B8; font-size: 14px; max-width: 300px; margin: 0 auto;">We'll let you know when there's an update for you.</p>
                <a href="{{ route('notifications.index') }}" style="display: inline-block; margin-top: 25px; background: #002B49; color: white; padding: 12px 30px; border-radius: 12px; text-decoration: none; font-weight: 700; font-size: 14px;">Refresh Feed</a>
            </div>
            @endforelse

            @if($notifications->hasPages())
                <div style="margin-top: 30px;">
                    {{ $notifications->links() }}
                </div>
            @endif
        </div>
    </div>
</div>

<style>
    .notif-card:hover { 
        transform: translateY(-5px); 
        box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
    }
    .notif-card.unread { 
        background-color: #f0f7ff !important;
        border-color: #cce3ff !important;
    }
</style>

<script>
    // Lucide icons might already be initialized by layout, but we double-check for dynamic content
    document.addEventListener('DOMContentLoaded', function() {
        if(typeof lucide !== 'undefined') {
            lucide.createIcons();
        }
    });
</script>
@endsection
