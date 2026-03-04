@extends('layouts.dashboard')

@section('title', 'Notification History - ' . \App\Models\SystemSetting::get('gen_app_name', 'Bharat Banking'))

@section('styles')
<style>
    :root {
        --premium-blue: #002B49;
        --premium-glass: rgba(255, 255, 255, 0.9);
        --premium-border: rgba(0, 43, 73, 0.08);
    }

    /* SVG Failsafe - Balanced for larger UI */
    svg {
        max-width: 24px !important;
        max-height: 24px !important;
        display: inline-block;
        vertical-align: middle;
    }
    
    .pagination svg, nav svg {
        width: 18px !important;
        height: 18px !important;
    }

    .premium-container {
        max-width: 1400px;
        margin: 0 auto;
        padding: 20px;
        animation: fadeIn 0.8s cubic-bezier(0.4, 0, 0.2, 1);
    }

    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(10px); }
        to { opacity: 1; transform: translateY(0); }
    }

    .ultra-card {
        background: white;
        border: 1px solid #E2E8F0;
        border-radius: 16px;
        box-shadow: 0 15px 35px rgba(0, 43, 73, 0.05);
        overflow: hidden;
        position: relative;
        transition: all 0.3s ease;
    }
    
    .ultra-card::before {
        content: '';
        position: absolute;
        top: 0; left: 0; right: 0; height: 4px;
        background: linear-gradient(90deg, #002B49, #004D80, #002B49);
    }

    .ultra-table th {
        background: #F8FAFC;
        padding: 16px 20px;
        font-size: 11px;
        font-weight: 800;
        color: #64748B;
        text-transform: uppercase;
        letter-spacing: 1.2px;
        border-bottom: 2px solid #F1F5F9;
    }

    .ultra-table td {
        padding: 16px 20px;
        font-size: 14px;
        color: #1E293B;
        border-bottom: 1px solid #F1F5F9;
        transition: all 0.2s;
    }
    
    .ultra-table tr:hover td {
        background: #F8FAFC;
    }

    .u-badge {
        padding: 6px 12px;
        border-radius: 8px;
        font-size: 10px;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 0.8px;
        display: inline-flex;
        align-items: center;
        gap: 6px;
    }
    
    .u-badge-info { background: #E0F2FE; color: #0369A1; }
    .u-badge-success { background: #DCFCE7; color: #15803D; }
    .u-badge-warning { background: #FEF9C3; color: #854D0E; }

    .u-avatar-box {
        width: 32px;
        height: 32px;
        border-radius: 10px;
        background: linear-gradient(135deg, #002B49 0%, #004D80 100%);
        color: white;
        font-weight: 800;
        font-size: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        box-shadow: 0 4px 6px rgba(0, 43, 73, 0.1);
    }

    .u-action-btn {
        width: 36px;
        height: 36px;
        border-radius: 10px;
        border: 1px solid #E2E8F0;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        color: #64748B;
        background: white;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    }
    
    .u-action-btn:hover {
        border-color: #002B49;
        background: #002B49;
        color: white;
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(0, 43, 73, 0.2);
    }

    .u-view-pill-btn:hover {
        background: #004D80;
        transform: scale(1.05);
        box-shadow: 0 5px 15px rgba(0, 43, 73, 0.2);
    }

    .u-header-title {
        font-size: 28px;
        font-weight: 900;
        background: linear-gradient(135deg, #002B49 0%, #004D80 100%);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        letter-spacing: -1px;
    }

    /* CRITICAL MODAL FIX - Ensure hidden by default if Bootstrap fails */
    .modal:not(.show) {
        display: none !important;
    }
    .modal-backdrop {
        display: none;
    }
    .modal-backdrop.show {
        display: block;
    }
</style>
{{-- Bootstrap 5 CSS for Modals --}}
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
@endsection

@section('content')
<div class="premium-container">
    <div class="page-header-premium" style="margin-bottom: 32px; display: flex; align-items: center; justify-content: space-between;">
        <h1 class="u-header-title">Broadcast History</h1>
        <a href="{{ route('admin.notifications.broadcast') }}" style="background: linear-gradient(135deg, #002B49 0%, #004D80 100%); color: white; padding: 12px 24px; border-radius: 12px; text-decoration: none; font-weight: 800; font-size: 14px; display: flex; align-items: center; gap: 8px; box-shadow: 0 10px 20px rgba(0, 43, 73, 0.15); transition: all 0.3s ease;">
            <i data-lucide="send" style="width: 18px; height: 18px;"></i> Compose Broadcast
        </a>
    </div>

    @if(session('success'))
    <div style="background: #ecfdf5; border-left: 4px solid #10b981; color: #065f46; padding: 16px 24px; border-radius: 12px; margin-bottom: 24px; font-size: 14px; font-weight: 700; display: flex; align-items: center; gap: 12px; box-shadow: 0 4px 6px rgba(16, 185, 129, 0.05);">
        <i data-lucide="check-circle" style="width: 20px; height: 20px;"></i>
        {{ session('success') }}
    </div>
    @endif

    {{-- Premium Filters Area --}}
    <div style="display: grid; grid-template-columns: 2fr 1fr; gap: 24px; margin-bottom: 24px; align-items: start;">
        {{-- Search & Category Filter --}}
        <form action="{{ route('admin.notifications.history') }}" method="GET" style="background: white; padding: 25px; border-radius: 16px; border: 1px solid #E2E8F0; display: flex; align-items: center; gap: 20px; flex-wrap: wrap; box-shadow: 0 10px 25px rgba(0, 0, 0, 0.02); height: 100%;">
            <div style="position: relative; flex: 1; min-width: 200px;">
                <i data-lucide="search" style="position: absolute; left: 14px; top: 50%; transform: translateY(-50%); width: 18px; color: #94A3B8;"></i>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Ex: Alert, Transaction, ID..." style="width: 100%; padding: 12px 14px 12px 45px; border: 1px solid #E2E8F0; border-radius: 10px; font-size: 14px; outline: none; font-weight:600; transition: all 0.3s; background: #F8FAFC;">
            </div>
            <select name="category" onchange="this.form.submit()" style="padding: 12px 20px; border: 1px solid #E2E8F0; border-radius: 10px; background: #F8FAFC; font-weight: 700; font-size: 14px; cursor: pointer; outline: none; min-width: 150px;">
                <option value="">All Categories</option>
                @foreach(['info', 'alert', 'offer', 'transaction'] as $cat)
                    <option value="{{ $cat }}" {{ request('category') == $cat ? 'selected' : '' }}>{{ ucfirst($cat) }}</option>
                @endforeach
            </select>
            <button type="submit" style="background: #002B49; padding: 12px 30px; border-radius: 10px; font-weight: 800; color: white; border: none; font-size: 14px; cursor:pointer; transition: all 0.3s; box-shadow: 0 5px 15px rgba(0, 43, 73, 0.2);">Filter</button>
        </form>

        {{-- Date Filter (As per Screenshot) --}}
        <div style="background: white; padding: 25px; border-radius: 24px; border: 1px solid #E2E8F0; box-shadow: 0 15px 35px rgba(0, 43, 73, 0.05);">
            <div style="display: flex; align-items: center; gap: 12px; margin-bottom: 20px;">
                <div style="width: 32px; height: 32px; border-radius: 8px; background: rgba(255, 107, 0, 0.1); display: flex; align-items: center; justify-content: center;">
                    <i data-lucide="filter" style="width: 18px; color: #FF6B00;"></i>
                </div>
                <h3 style="margin: 0; font-size: 18px; font-weight: 800; color: #002B49;">Filter by Date</h3>
            </div>
            <form action="{{ route('admin.notifications.history') }}" method="GET">
                {{-- Preserve other filters --}}
                @if(request('search')) <input type="hidden" name="search" value="{{ request('search') }}"> @endif
                @if(request('category')) <input type="hidden" name="category" value="{{ request('category') }}"> @endif
                
                <div style="position: relative; margin-bottom: 20px;">
                    <input type="date" name="date" value="{{ request('date') }}" style="width: 100%; padding: 14px 20px; border: 1px solid #E2E8F0; border-radius: 16px; font-size: 15px; font-weight: 600; color: #1E293B; outline: none; background: white; cursor: pointer;">
                </div>
                <button type="submit" style="width: 100%; background: #002B49; color: white; padding: 14px; border-radius: 16px; font-weight: 800; font-size: 16px; border: none; cursor: pointer; transition: all 0.3s; box-shadow: 0 10px 20px rgba(0, 43, 73, 0.1);">
                    Apply Filter
                </button>
            </form>
        </div>
    </div>

    <div class="ultra-card">
        <div class="table-responsive">
            <table class="ultra-table">
                <thead>
                    <tr>
                        <th style="width: 140px;">Timestamp</th>
                        <th style="width: 80px;">ID</th>
                        <th>Notification</th>
                        <th>Detail</th>
                        <th>Recipient</th>
                        <th>Category</th>
                        <th>Status</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($notifications as $notification)
                    <tr>
                        <td>
                            <div style="font-weight: 800; color: #1E293B; font-size: 13px;">{{ $notification->created_at->format('M d, Y') }}</div>
                            <div style="font-size: 11px; color: #94A3B8; font-weight: 700; margin-top: 2px;">{{ $notification->created_at->format('h:i A') }}</div>
                        </td>
                        <td>
                            <span style="font-family: 'Outfit', sans-serif; font-weight: 900; color: #94A3B8; font-size: 12px; background: #F1F5F9; padding: 4px 8px; border-radius: 6px;">#{{ $notification->id }}</span>
                        </td>
                        <td>
                            <div style="font-weight: 900; color: #002B49; font-size: 15px; border-left: 3px solid #002B49; padding-left: 12px;">{{ $notification->title }}</div>
                        </td>
                        <td>
                            <div style="font-size: 14px; color: #64748B; font-weight: 500; display: -webkit-box; -webkit-line-clamp: 1; -webkit-box-orient: vertical; overflow: hidden; max-width: 250px;">
                                {!! strip_tags($notification->message) !!}
                            </div>
                        </td>
                        <td>
                            <div style="display: flex; align-items: center; gap: 10px;">
                                <div class="u-avatar-box">
                                    {{ collect(explode(' ', $notification->user->name ?? 'S'))->map(fn($n) => substr($n, 0, 1))->take(1)->join('') }}
                                </div>
                                <div>
                                    <div style="font-weight: 800; color: #1E293B; font-size: 14px;">{{ $notification->user->name ?? 'System' }}</div>
                                    <div style="font-size: 10px; color: #94A3B8; font-weight: 900; text-transform: uppercase;">{{ $notification->user->role ?? 'User' }}</div>
                                </div>
                            </div>
                        </td>
                        <td>
                            <span class="u-badge u-badge-info">
                                {{ ucfirst($notification->category) }}
                            </span>
                        </td>
                        <td>
                            <span class="u-badge u-badge-{{ $notification->is_read ? 'success' : 'warning' }}">
                                <i data-lucide="{{ $notification->is_read ? 'check-circle' : 'clock' }}" style="width: 14px; height: 14px;"></i>
                                {{ $notification->is_read ? 'Read' : 'Unread' }}
                            </span>
                        </td>
                        <td class="text-end">
                            <div style="display: flex; gap: 8px; justify-content: flex-end; align-items: center;">
                                {{-- Pill shaped View button --}}
                                <button class="u-view-pill-btn" data-bs-toggle="modal" data-bs-target="#viewModal{{ $notification->id }}">
                                    <i data-lucide="eye" style="width: 14px; height: 14px;"></i> View
                                </button>
                                
                                <form action="{{ route('admin.notifications.destroy', $notification->id) }}" method="POST" onsubmit="return confirm('Confirm archive for record #{{ $notification->id }}?')" style="display: inline;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="u-action-btn" style="color: #EF4444;" title="Archive Record">
                                        <i data-lucide="trash-2"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>

                @empty
                    <tr>
                        <td colspan="8">
                            <div class="empty-state">
                                <div style="width: 100px; height: 100px; background: #F8FAFC; border-radius: 40px; display: flex; align-items: center; justify-content: center; margin: 0 auto 24px; transform: rotate(-10deg); border: 2px dashed #CBD5E1;">
                                    <i data-lucide="package-open" style="width: 44px; color: #94A3B8;"></i>
                                </div>
                                <h3 style="font-size: 24px; font-weight: 900; color: #002B49; letter-spacing: -0.5px;">No Records Found</h3>
                                <p style="color: #64748B; font-size: 16px; font-weight: 500; max-width: 400px; margin: 12px auto 0;">Your broadcast universe is currently empty. Start sending notifications to see detailed history here.</p>
                                <a href="{{ route('admin.notifications.broadcast') }}" style="display: inline-flex; align-items: center; gap: 8px; margin-top: 32px; background: #002B49; color: white; padding: 14px 28px; border-radius: 14px; font-weight: 800; text-decoration: none;">
                                    <i data-lucide="send" style="width: 20px;"></i> Dispatch First Broadcast
                                </a>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @foreach($notifications as $notification)
            <!-- Ultra View Modal (Matched to Screenshot) -->
            <div class="modal fade" id="viewModal{{ $notification->id }}" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered modal-lg" style="max-width: 900px;">
                    <div class="modal-content" style="border-radius: 20px; border: none; overflow: hidden; box-shadow: 0 10px 40px rgba(0, 0, 0, 0.1);">
                        <div class="modal-header" style="background: #F8FAFC; border-bottom: 1px solid #F1F5F9; padding: 20px 30px; display: flex; align-items: center; justify-content: space-between;">
                            <div>
                                <h5 style="margin: 0; font-weight: 800; color: #002B49; font-size: 18px; letter-spacing: -0.5px;">Inspection View</h5>
                                <p style="margin: 2px 0 0 0; font-size: 12px; color: #64748B; font-weight: 500;">Full data payload for record ID #{{ $notification->id }}</p>
                            </div>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close" style="font-size: 12px; background-size: 10px;"></button>
                        </div>
                        <div class="modal-body" style="padding: 30px; background: white;">
                            <div style="display: flex; align-items: center; gap: 15px; margin-bottom: 15px;">
                                <span class="u-badge u-badge-info" style="font-size: 10px; padding: 4px 12px; border-radius: 6px; background: #E1F5FE; color: #039BE5; font-weight: 800; text-transform: uppercase;">{{ $notification->category }}</span>
                                <span style="font-size: 12px; color: #94A3B8; font-weight: 600;">{{ $notification->created_at->format('M d, Y | h:i A') }}</span>
                            </div>

                            <h4 style="font-weight: 800; color: #1E293B; margin-bottom: 20px; font-size: 24px;">{{ $notification->title }}</h4>
                            
                            <div style="background: #F8FAFC; padding: 25px; border-radius: 12px; border: 1px solid #F1F5F9; color: #475569; font-size: 14px; line-height: 1.6; font-weight: 600; margin-bottom: 30px; min-height: 80px;">
                                {!! $notification->message !!}
                            </div>

                            <div style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 20px;">
                                {{-- Recipient Column --}}
                                <div style="background: #F8FAFC; padding: 15px 20px; border-radius: 12px; border: 1px solid #F1F5F9;">
                                    <p style="font-size: 10px; font-weight: 800; color: #94A3B8; text-transform: uppercase; margin-bottom: 6px; letter-spacing: 0.5px;">Recipient</p>
                                    <p style="margin: 0; font-weight: 800; color: #002B49; font-size: 14px;">{{ $notification->user->name ?? 'System' }}</p>
                                    <p style="margin: 2px 0 0 0; font-size: 12px; color: #64748B; font-weight: 600;">{{ $notification->user->email ?? 'no-email@bharatbanking.com' }}</p>
                                    <p style="margin: 2px 0 0 0; font-size: 11px; color: #94A3B8; font-weight: 600;">{{ $notification->user->phone ?? '9090909050' }}</p>
                                </div>

                                {{-- Channels Column --}}
                                <div style="background: #F8FAFC; padding: 15px 20px; border-radius: 12px; border: 1px solid #F1F5F9;">
                                    <p style="font-size: 10px; font-weight: 800; color: #94A3B8; text-transform: uppercase; margin-bottom: 6px; letter-spacing: 0.5px;">Channels</p>
                                    <div style="display: flex; gap: 6px; flex-wrap: wrap;">
                                        @foreach($notification->delivery_channels ?? ['email'] as $channel)
                                            <span style="background: white; border: 1px solid #E2E8F0; padding: 2px 10px; border-radius: 6px; font-size: 9px; font-weight: 800; color: #002B49; text-transform: uppercase;">{{ $channel }}</span>
                                        @endforeach
                                    </div>
                                </div>

                                {{-- Status Column --}}
                                <div style="background: #F8FAFC; padding: 15px 20px; border-radius: 12px; border: 1px solid #F1F5F9;">
                                    <p style="font-size: 10px; font-weight: 800; color: #94A3B8; text-transform: uppercase; margin-bottom: 6px; letter-spacing: 0.5px;">Current Status</p>
                                    <span style="background: #FFFDE7; color: #FBC02D; padding: 4px 12px; border-radius: 6px; font-size: 10px; font-weight: 800; text-transform: uppercase;">
                                        {{ $notification->is_read ? 'ALREADY READ' : 'PENDING REVIEW' }}
                                    </span>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer" style="background: #F8FAFC; border-top: 1px solid #F1F5F9; padding: 15px 30px; display: flex; justify-content: flex-start;">
                            <button type="button" style="background: #002B49; color: white; padding: 10px 25px; border-radius: 10px; border: none; font-weight: 800; font-size: 13px; cursor: pointer; transition: all 0.3s;" data-bs-dismiss="modal">Close Inspector</button>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach

        @if($notifications->hasPages())
        <div style="padding: 40px 30px; border-top: 2px solid #F1F5F9; background: rgba(248, 250, 252, 0.5);">
            {{ $notifications->links() }}
        </div>
        @endif
    </div>
</div>

{{-- Bootstrap 5 JS Bundle --}}
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        if (typeof lucide !== 'undefined') {
            lucide.createIcons();
            setTimeout(() => {
                document.querySelectorAll('svg').forEach(svg => {
                    svg.style.width = '18px';
                    svg.style.height = '18px';
                    svg.setAttribute('width', '18');
                    svg.setAttribute('height', '18');
                });
            }, 50);
        }
    });
</script>
@endsection
