@extends('layouts.dashboard')

@section('title', 'Retailer Onboarding Requests')

@section('content')
<div style="max-width: 1200px; margin: 0 auto;">
    <div style="margin-bottom: 35px;">
        <h2 style="font-size: 28px; font-weight: 800; color: #002B49; margin-bottom: 8px;">🏢 Retailer Onboarding Control</h2>
        <p style="color: #64748B; font-weight: 500;">Review and process onboarding requests from distributors.</p>
    </div>

    <div style="background: white; border-radius: 24px; padding: 30px; box-shadow: var(--card-shadow); border: 1px solid #F1F5F9;">
        <table style="width: 100%; border-collapse: separate; border-spacing: 0;">
            <thead>
                <tr>
                    <th style="padding: 15px 20px; text-align: left; font-size: 11px; font-weight: 800; color: #64748B; text-transform: uppercase;">Distributor</th>
                    <th style="padding: 15px 20px; text-align: left; font-size: 11px; font-weight: 800; color: #64748B; text-transform: uppercase;">Retailer Info</th>
                    <th style="padding: 15px 20px; text-align: left; font-size: 11px; font-weight: 800; color: #64748B; text-transform: uppercase;">Fee Paid</th>
                    <th style="padding: 15px 20px; text-align: left; font-size: 11px; font-weight: 800; color: #64748B; text-transform: uppercase;">Status</th>
                    <th style="padding: 15px 20px; text-align: center; font-size: 11px; font-weight: 800; color: #64748B; text-transform: uppercase;">Action</th>
                </tr>
            </thead>
            <tbody>
                @forelse($requests as $req)
                <tr>
                    <td style="padding: 20px; border-bottom: 1px solid #F1F5F9;">
                        <div style="font-weight: 700; color: #002B49;">{{ $req->distributor->name }}</div>
                        <div style="font-size: 11px; color: #64748B;">ID: {{ $req->distributor->customer_id }}</div>
                    </td>
                    <td style="padding: 20px; border-bottom: 1px solid #F1F5F9;">
                        <div style="font-weight: 700; color: #002B49;">{{ $req->name }}</div>
                        <div style="font-size: 12px; color: #64748B;">{{ $req->email }}</div>
                    </td>
                    <td style="padding: 20px; border-bottom: 1px solid #F1F5F9;">
                        <div style="font-weight: 800; color: #10B981;">₹{{ number_format($req->amount_deducted, 2) }}</div>
                    </td>
                    <td style="padding: 20px; border-bottom: 1px solid #F1F5F9;">
                        @if($req->status === 'pending')
                            <span style="background: #FFF7ED; color: #F59E0B; padding: 6px 12px; border-radius: 8px; font-size: 11px; font-weight: 800; border: 1px solid #Fed7AA;">PENDING</span>
                        @elseif($req->status === 'approved')
                            <span style="background: #DCFCE7; color: #10B981; padding: 6px 12px; border-radius: 8px; font-size: 11px; font-weight: 800; border: 1px solid #BBF7D0;">APPROVED</span>
                        @else
                            <span style="background: #FEE2E2; color: #EF4444; padding: 6px 12px; border-radius: 8px; font-size: 11px; font-weight: 800; border: 1px solid #FECACA;">REJECTED</span>
                        @endif
                    </td>
                    <td style="padding: 20px; border-bottom: 1px solid #F1F5F9; text-align: center;">
                        <a href="{{ route('admin.retailer-requests.show', $req->id) }}" style="padding: 8px 16px; background: #F1F5F9; color: #002B49; border-radius: 8px; text-decoration: none; font-size: 12px; font-weight: 700; display: inline-flex; align-items: center; gap: 6px; transition: 0.3s; border: 1px solid #E2E8F0;">
                            <i data-lucide="eye" style="width: 14px;"></i> View & Process
                        </a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" style="padding: 60px; text-align: center; color: #94A3B8;">No requests currently available.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
        <div style="margin-top: 20px;">
            {{ $requests->links() }}
        </div>
    </div>
</div>
@endsection
