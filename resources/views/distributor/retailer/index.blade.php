@extends('layouts.dashboard')

@section('title', 'Onboarding Requests')

@section('content')
<div style="max-width: 1100px; margin: 0 auto;">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 35px;">
        <div>
            <h2 style="font-size: 28px; font-weight: 800; color: #002B49; margin-bottom: 8px;">📋 Onboarding Requests</h2>
            <p style="color: #64748B; font-weight: 500;">History of retailers you've submitted for onboarding.</p>
        </div>
        <a href="{{ route('distributor.retailer.create') }}" style="text-decoration: none; padding: 12px 24px; background: #002B49; color: white; border-radius: 12px; font-weight: 700; font-size: 14px; box-shadow: 0 10px 15px -3px rgba(0, 43, 73, 0.2); display: flex; align-items: center; gap: 8px;">
            <i data-lucide="plus"></i> Onboard New
        </a>
    </div>

    <div style="background: white; border-radius: 24px; padding: 30px; box-shadow: var(--card-shadow); border: 1px solid #F1F5F9;">
        <table style="width: 100%; border-collapse: separate; border-spacing: 0;">
            <thead>
                <tr>
                    <th style="padding: 15px 20px; text-align: left; font-size: 11px; font-weight: 800; color: #64748B; text-transform: uppercase; border-bottom: 2px solid #F1F5F9;">Retailer Details</th>
                    <th style="padding: 15px 20px; text-align: left; font-size: 11px; font-weight: 800; color: #64748B; text-transform: uppercase; border-bottom: 2px solid #F1F5F9;">Aadhar / PAN</th>
                    <th style="padding: 15px 20px; text-align: left; font-size: 11px; font-weight: 800; color: #64748B; text-transform: uppercase; border-bottom: 2px solid #F1F5F9;">Fees</th>
                    <th style="padding: 15px 20px; text-align: left; font-size: 11px; font-weight: 800; color: #64748B; text-transform: uppercase; border-bottom: 2px solid #F1F5F9;">Status</th>
                    <th style="padding: 15px 20px; text-align: left; font-size: 11px; font-weight: 800; color: #64748B; text-transform: uppercase; border-bottom: 2px solid #F1F5F9;">Submitted On</th>
                </tr>
            </thead>
            <tbody>
                @forelse($requests as $req)
                <tr>
                    <td style="padding: 20px; border-bottom: 1px solid #F1F5F9;">
                        <div style="font-weight: 700; color: #002B49; font-size: 14px;">{{ $req->name }}</div>
                        <div style="font-size: 12px; color: #64748B;">{{ $req->shop_name }} | {{ $req->phone }}</div>
                    </td>
                    <td style="padding: 20px; border-bottom: 1px solid #F1F5F9;">
                        <div style="font-size: 12px; font-weight: 600; color: #002B49;">PAN: {{ $req->pan_number }}</div>
                        <div style="font-size: 12px; color: #64748B;">UIDAI: {{ substr($req->aadhaar_number, 0, 4) }}-XXXX-{{ substr($req->aadhaar_number, -4) }}</div>
                    </td>
                    <td style="padding: 20px; border-bottom: 1px solid #F1F5F9;">
                        <div style="font-weight: 800; color: #EF4444; font-size: 14px;">₹{{ number_format($req->amount_deducted, 2) }}</div>
                        <div style="font-size: 10px; color: #64748B;">PREPAID</div>
                    </td>
                    <td style="padding: 20px; border-bottom: 1px solid #F1F5F9;">
                        @if($req->status === 'pending')
                            <span style="background: #FFF7ED; color: #F59E0B; padding: 6px 12px; border-radius: 8px; font-size: 11px; font-weight: 800; border: 1px solid #Fed7AA;">PENDING</span>
                        @elseif($req->status === 'approved')
                            <span style="background: #DCFCE7; color: #10B981; padding: 6px 12px; border-radius: 8px; font-size: 11px; font-weight: 800; border: 1px solid #BBF7D0;">APPROVED</span>
                        @else
                            <span style="background: #FEE2E2; color: #EF4444; padding: 6px 12px; border-radius: 8px; font-size: 11px; font-weight: 800; border: 1px solid #FECACA;">REJECTED</span>
                        @endif
                        
                        @if($req->admin_remark)
                            <div style="font-size: 10px; color: #94A3B8; margin-top: 5px; max-width: 200px;">"{{ $req->admin_remark }}"</div>
                        @endif
                    </td>
                    <td style="padding: 20px; border-bottom: 1px solid #F1F5F9;">
                        <div style="font-size: 13px; font-weight: 600; color: #64748B;">{{ $req->created_at->format('d M, Y') }}</div>
                        <div style="font-size: 10px; color: #94A3B8;">{{ $req->created_at->format('h:i A') }}</div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" style="padding: 60px; text-align: center; color: #94A3B8;">
                        <i data-lucide="clipboard-x" style="width: 40px; height: 40px; margin-bottom: 15px; opacity: 0.5;"></i>
                        <p style="font-weight: 600;">No onboarding requests found.</p>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
        
        <div style="margin-top: 30px;">
            {{ $requests->links() }}
        </div>
    </div>
</div>
@endsection
