@extends('layouts.dashboard')

@section('content')
<div style="margin-bottom:24px;">
    <a href="{{ route('admin.inquiries') }}" style="color:#009999;text-decoration:none;font-size:14px;font-weight:600;display:inline-flex;align-items:center;gap:6px;">
        <i data-lucide="arrow-left" style="width:14px;"></i> Back to Inquiries
    </a>
</div>

@if(session('success'))
<div style="background:#f0fdf4;border:1px solid #86efac;color:#166534;padding:14px 20px;border-radius:12px;margin-bottom:20px;font-size:14px;font-weight:600;">
    ✅ {{ session('success') }}
</div>
@endif

<div style="display:grid;grid-template-columns:1fr 380px;gap:24px;align-items:start;">

    {{-- Main detail card --}}
    <div style="background:white;border-radius:20px;box-shadow:0 4px 20px rgba(0,0,0,0.06);border:1px solid #f1f5f9;overflow:hidden;">

        {{-- Header --}}
        <div style="background:#002B49;padding:28px 30px;">
            <div style="display:flex;justify-content:space-between;align-items:flex-start;">
                <div>
                    <div style="font-size:11px;font-weight:700;color:rgba(255,255,255,0.5);text-transform:uppercase;letter-spacing:1px;margin-bottom:8px;">Help Inquiry #{{ $inquiry->id }}</div>
                    <h2 style="font-size:20px;font-weight:800;color:white;margin:0;">{{ $inquiry->subject }}</h2>
                </div>
                @php
                    $statusMap = ['new'=>['🔴 New','#fef2f2','#dc2626'],'read'=>['🟡 Read','#fffbeb','#d97706'],'replied'=>['🟢 Replied','#f0fdf4','#16a34a'],'closed'=>['⚫ Closed','#f8fafc','#64748b']];
                    [$label,$bg,$color] = $statusMap[$inquiry->status] ?? $statusMap['new'];
                @endphp
                <span style="background:{{ $bg }};color:{{ $color }};padding:6px 16px;border-radius:50px;font-size:13px;font-weight:700;flex-shrink:0;">{{ $label }}</span>
            </div>
        </div>

        {{-- Sender info bar --}}
        <div style="background:#f8fafc;border-bottom:1px solid #e2e8f0;padding:16px 30px;display:flex;gap:40px;flex-wrap:wrap;">
            <div>
                <div style="font-size:11px;font-weight:700;color:#94a3b8;text-transform:uppercase;letter-spacing:0.5px;margin-bottom:4px;">From</div>
                <div style="font-size:15px;font-weight:700;color:#002B49;">{{ $inquiry->name }}</div>
            </div>
            <div>
                <div style="font-size:11px;font-weight:700;color:#94a3b8;text-transform:uppercase;letter-spacing:0.5px;margin-bottom:4px;">Email</div>
                <a href="mailto:{{ $inquiry->email }}" style="font-size:14px;font-weight:600;color:#009999;text-decoration:none;">{{ $inquiry->email }}</a>
            </div>
            @if($inquiry->phone)
            <div>
                <div style="font-size:11px;font-weight:700;color:#94a3b8;text-transform:uppercase;letter-spacing:0.5px;margin-bottom:4px;">Phone</div>
                <div style="font-size:14px;font-weight:600;color:#002B49;">{{ $inquiry->phone }}</div>
            </div>
            @endif
            <div>
                <div style="font-size:11px;font-weight:700;color:#94a3b8;text-transform:uppercase;letter-spacing:0.5px;margin-bottom:4px;">Received</div>
                <div style="font-size:14px;font-weight:600;color:#002B49;">{{ $inquiry->created_at->format('d M Y, h:i A') }}</div>
            </div>
        </div>

        {{-- Message --}}
        <div style="padding:30px;">
            <div style="font-size:12px;font-weight:700;color:#94a3b8;text-transform:uppercase;letter-spacing:0.5px;margin-bottom:12px;">Message</div>
            <div style="background:#f8fafc;border-radius:14px;padding:22px;font-size:15px;color:#1a2e40;line-height:1.75;white-space:pre-wrap;border:1px solid #e2e8f0;">{{ $inquiry->message }}</div>
        </div>

        {{-- Previous reply --}}
        @if($inquiry->admin_reply)
        <div style="padding:0 30px 30px;">
            <div style="font-size:12px;font-weight:700;color:#94a3b8;text-transform:uppercase;letter-spacing:0.5px;margin-bottom:12px;">Your Previous Reply <span style="font-size:11px;color:#94a3b8;font-weight:500;">– sent {{ $inquiry->replied_at?->format('d M Y, h:i A') }}</span></div>
            <div style="background:#f0fdf4;border-radius:14px;padding:22px;font-size:14px;color:#166534;line-height:1.75;white-space:pre-wrap;border:1px solid #86efac;">{{ $inquiry->admin_reply }}</div>
        </div>
        @endif

        {{-- Reply form --}}
        <div style="padding:0 30px 30px;border-top:1px solid #f1f5f9;">
            <div style="font-size:15px;font-weight:700;color:#002B49;margin:24px 0 16px;">✉️ Send Reply</div>
            <form action="{{ route('admin.inquiry.reply', $inquiry->id) }}" method="POST">
                @csrf
                @error('reply')<div style="background:#fef2f2;color:#dc2626;padding:10px 16px;border-radius:8px;font-size:13px;margin-bottom:12px;">{{ $message }}</div>@enderror
                <textarea name="reply" rows="5" required placeholder="Type your reply here..."
                    style="width:100%;padding:14px 16px;border:1px solid #e2e8f0;border-radius:12px;font-size:14px;color:#002B49;outline:none;font-family:inherit;resize:vertical;line-height:1.6;transition:border-color 0.2s;"
                    onfocus="this.style.borderColor='#009999'" onblur="this.style.borderColor='#e2e8f0'">{{ old('reply', $inquiry->admin_reply) }}</textarea>
                <button type="submit" style="margin-top:14px;background:linear-gradient(135deg,#002B49,#009999);color:white;padding:12px 28px;border:none;border-radius:10px;font-weight:700;cursor:pointer;font-size:14px;display:inline-flex;align-items:center;gap:8px;">
                    <i data-lucide="send" style="width:15px;"></i> Send Reply
                </button>
            </form>
        </div>
    </div>

    {{-- Sidebar --}}
    <div style="display:flex;flex-direction:column;gap:20px;">

        {{-- Change Status --}}
        <div style="background:white;border-radius:20px;padding:24px;box-shadow:0 4px 20px rgba(0,0,0,0.06);border:1px solid #f1f5f9;">
            <div style="font-size:15px;font-weight:700;color:#002B49;margin-bottom:16px;">🔄 Update Status</div>
            <form action="{{ route('admin.inquiry.status', $inquiry->id) }}" method="POST">
                @csrf
                <select name="status" style="width:100%;padding:10px 14px;border:1px solid #e2e8f0;border-radius:10px;font-size:14px;background:white;outline:none;margin-bottom:12px;font-family:inherit;">
                    <option value="new"     {{ $inquiry->status==='new'     ? 'selected':'' }}>🔴 New</option>
                    <option value="read"    {{ $inquiry->status==='read'    ? 'selected':'' }}>🟡 Read</option>
                    <option value="replied" {{ $inquiry->status==='replied' ? 'selected':'' }}>🟢 Replied</option>
                    <option value="closed"  {{ $inquiry->status==='closed'  ? 'selected':'' }}>⚫ Closed</option>
                </select>
                <button type="submit" style="width:100%;background:#f1f5f9;color:#002B49;padding:10px;border:none;border-radius:10px;font-weight:700;cursor:pointer;font-size:14px;">
                    Update Status
                </button>
            </form>
        </div>

        {{-- Meta Info --}}
        <div style="background:white;border-radius:20px;padding:24px;box-shadow:0 4px 20px rgba(0,0,0,0.06);border:1px solid #f1f5f9;">
            <div style="font-size:15px;font-weight:700;color:#002B49;margin-bottom:16px;">ℹ️ Details</div>
            <div style="display:flex;flex-direction:column;gap:12px;">
                <div style="display:flex;justify-content:space-between;font-size:13px;"><span style="color:#94a3b8;">IP Address</span><span style="color:#002B49;font-weight:600;">{{ $inquiry->ip_address ?? 'N/A' }}</span></div>
                <div style="display:flex;justify-content:space-between;font-size:13px;"><span style="color:#94a3b8;">Received</span><span style="color:#002B49;font-weight:600;">{{ $inquiry->created_at->diffForHumans() }}</span></div>
                @if($inquiry->replied_at)
                <div style="display:flex;justify-content:space-between;font-size:13px;"><span style="color:#94a3b8;">Replied</span><span style="color:#16a34a;font-weight:600;">{{ $inquiry->replied_at->diffForHumans() }}</span></div>
                @endif
            </div>
        </div>

    </div>
</div>
@endsection
