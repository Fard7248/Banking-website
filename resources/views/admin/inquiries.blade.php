@extends('layouts.dashboard')

@section('content')
<div class="page-header" style="margin-bottom:30px;display:flex;justify-content:space-between;align-items:center;">
    <div>
        <h1 style="font-size:28px;font-weight:800;color:#002B49;">
            📬 Help Inquiries
            @if($newCount > 0)
                <span style="background:#ef4444;color:white;font-size:13px;padding:3px 10px;border-radius:50px;margin-left:8px;">{{ $newCount }} New</span>
            @endif
        </h1>
        <p style="color:#64748B;font-size:14px;margin-top:4px;">Help requests submitted from the public home page</p>
    </div>
    <div style="display: flex; gap: 10px; align-items: center;">
        <a href="{{ route('admin.notifications.broadcast') }}" style="background: linear-gradient(135deg, #002B49 0%, #001A2C 100%); color: white; padding: 14px 28px; border-radius: 16px; text-decoration: none; font-weight: 800; font-size: 14px; box-shadow: 0 10px 20px rgba(0, 43, 73, 0.2); display: flex; align-items: center; gap: 10px; transition: all 0.3s ease;" onmouseover="this.style.transform='translateY(-2px)';this.style.boxShadow='0 15px 30px rgba(0, 43, 73, 0.3)'" onmouseout="this.style.transform='none';this.style.boxShadow='0 10px 20px rgba(0, 43, 73, 0.2)'">
            <i data-lucide="send" style="width: 18px; height: 18px;"></i> Broadcast Notification
        </a>
    </div>
</div>

@if(session('success'))
<div style="background:#f0fdf4;border:1px solid #86efac;color:#166534;padding:14px 20px;border-radius:12px;margin-bottom:20px;font-size:14px;font-weight:600;">
    ✅ {{ session('success') }}
</div>
@endif

{{-- Filters --}}
<form method="GET" action="{{ route('admin.inquiries') }}" style="display:flex;gap:12px;margin-bottom:24px;flex-wrap:wrap;">
    <input type="text" name="search" value="{{ request('search') }}" placeholder="Search by name, email, subject..." 
        style="padding:10px 16px;border:1px solid #e2e8f0;border-radius:10px;font-size:14px;min-width:260px;outline:none;font-family:inherit;">
    <select name="status" style="padding:10px 16px;border:1px solid #e2e8f0;border-radius:10px;font-size:14px;background:white;font-family:inherit;outline:none;">
        <option value="">All Statuses</option>
        <option value="new" {{ request('status')==='new' ? 'selected' : '' }}>🔴 New</option>
        <option value="read" {{ request('status')==='read' ? 'selected' : '' }}>🟡 Read</option>
        <option value="replied" {{ request('status')==='replied' ? 'selected' : '' }}>🟢 Replied</option>
        <option value="closed" {{ request('status')==='closed' ? 'selected' : '' }}>⚫ Closed</option>
    </select>
    <button type="submit" style="background:#002B49;color:white;padding:10px 22px;border:none;border-radius:10px;font-weight:600;font-size:14px;cursor:pointer;">
        Filter
    </button>
    @if(request('search') || request('status'))
    <a href="{{ route('admin.inquiries') }}" style="background:#f1f5f9;color:#64748b;padding:10px 18px;border-radius:10px;text-decoration:none;font-size:14px;font-weight:600;display:inline-flex;align-items:center;">
        ✕ Clear
    </a>
    @endif
</form>

{{-- Table --}}
<div style="background:white;border-radius:20px;box-shadow:0 4px 20px rgba(0,0,0,0.06);border:1px solid #f1f5f9;overflow:hidden;">
    <table style="width:100%;border-collapse:collapse;">
        <thead>
            <tr style="background:#f8fafc;border-bottom:1px solid #e2e8f0;">
                <th style="padding:14px 20px;text-align:left;font-size:12px;font-weight:700;color:#64748b;text-transform:uppercase;letter-spacing:0.5px;">#</th>
                <th style="padding:14px 20px;text-align:left;font-size:12px;font-weight:700;color:#64748b;text-transform:uppercase;letter-spacing:0.5px;">From</th>
                <th style="padding:14px 20px;text-align:left;font-size:12px;font-weight:700;color:#64748b;text-transform:uppercase;letter-spacing:0.5px;">Subject</th>
                <th style="padding:14px 20px;text-align:left;font-size:12px;font-weight:700;color:#64748b;text-transform:uppercase;letter-spacing:0.5px;">Status</th>
                <th style="padding:14px 20px;text-align:left;font-size:12px;font-weight:700;color:#64748b;text-transform:uppercase;letter-spacing:0.5px;">Date</th>
                <th style="padding:14px 20px;text-align:left;font-size:12px;font-weight:700;color:#64748b;text-transform:uppercase;letter-spacing:0.5px;">Action</th>
            </tr>
        </thead>
        <tbody>
            @forelse($inquiries as $inq)
            <tr style="border-bottom:1px solid #f1f5f9;{{ $inq->status === 'new' ? 'background:#fffbeb;' : '' }}transition:background 0.15s;" onmouseover="this.style.background='#f8fafc'" onmouseout="this.style.background='{{ $inq->status === 'new' ? '#fffbeb' : '#fff' }}'">
                <td style="padding:16px 20px;font-size:13px;color:#94a3b8;font-weight:600;">{{ $inq->id }}</td>
                <td style="padding:16px 20px;">
                    <div style="font-weight:700;color:#002B49;font-size:14px;">{{ $inq->name }}</div>
                    <div style="font-size:12px;color:#64748b;">{{ $inq->email }}</div>
                    @if($inq->phone)
                    <div style="font-size:12px;color:#94a3b8;">📞 {{ $inq->phone }}</div>
                    @endif
                </td>
                <td style="padding:16px 20px;">
                    <div style="font-size:14px;color:#002B49;font-weight:600;max-width:260px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;">{{ $inq->subject }}</div>
                    <div style="font-size:12px;color:#94a3b8;margin-top:2px;max-width:260px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;">{{ Str::limit($inq->message, 80) }}</div>
                </td>
                <td style="padding:16px 20px;">
                    @php
                        $statusMap = [
                            'new'     => ['label' => '🔴 New',     'bg' => '#fef2f2', 'color' => '#dc2626'],
                            'read'    => ['label' => '🟡 Read',    'bg' => '#fffbeb', 'color' => '#d97706'],
                            'replied' => ['label' => '🟢 Replied', 'bg' => '#f0fdf4', 'color' => '#16a34a'],
                            'closed'  => ['label' => '⚫ Closed',  'bg' => '#f8fafc', 'color' => '#64748b'],
                        ];
                        $s = $statusMap[$inq->status] ?? $statusMap['new'];
                    @endphp
                    <span style="background:{{ $s['bg'] }};color:{{ $s['color'] }};padding:4px 12px;border-radius:50px;font-size:12px;font-weight:700;">{{ $s['label'] }}</span>
                </td>
                <td style="padding:16px 20px;font-size:13px;color:#64748b;">{{ $inq->created_at->format('d M Y') }}<br><span style="font-size:11px;color:#94a3b8;">{{ $inq->created_at->format('h:i A') }}</span></td>
                <td style="padding:16px 20px;">
                    <a href="{{ route('admin.inquiry.show', $inq->id) }}" 
                       style="background:#002B49;color:white;padding:7px 16px;border-radius:8px;text-decoration:none;font-size:13px;font-weight:600;display:inline-flex;align-items:center;gap:5px;">
                        <i data-lucide="eye" style="width:13px;height:13px;"></i> View
                    </a>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="6" style="text-align:center;padding:50px;color:#94a3b8;">
                    <div style="font-size:40px;margin-bottom:10px;">📭</div>
                    <div style="font-weight:600;color:#64748b;">No inquiries found</div>
                    <div style="font-size:13px;margin-top:4px;">Help requests from the home page will appear here</div>
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

{{-- Pagination --}}
@if($inquiries->hasPages())
<div style="margin-top:20px;display:flex;justify-content:center;">
    {{ $inquiries->links() }}
</div>
@endif

@endsection
