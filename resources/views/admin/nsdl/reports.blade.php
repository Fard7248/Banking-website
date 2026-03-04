@extends('layouts.dashboard')

@section('title', 'NSDL Account Opening Reports')

@section('content')
<div class="page-header" style="margin-bottom: 30px; display: flex; justify-content: space-between; align-items: flex-end;">
    <div>
        <h1 style="font-size: 28px; font-weight: 800; color: #002B49;">NSDL Reports</h1>
        <p style="color: #64748B; font-weight: 500; font-size: 14px;">Monitor all customer account opening requests and agent activities</p>
    </div>
    
    <form action="{{ route('admin.nsdl.reports') }}" method="GET" style="display: flex; gap: 10px;">
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Search ID, Name, Phone..." 
               style="padding: 12px 20px; border-radius: 12px; border: 1px solid #E2E8F0; width: 300px; font-weight: 600; font-size: 14px;">
        <button type="submit" style="background: #002B49; color: white; border: none; padding: 12px 25px; border-radius: 12px; font-weight: 700; cursor: pointer;">Search</button>
    </form>
</div>

<div style="background: white; border-radius: 24px; border: 1px solid #E2E8F0; overflow: hidden; box-shadow: 0 4px 10px rgba(0,0,0,0.02);">
    <div style="overflow-x: auto;">
        <table style="width: 100%; border-collapse: collapse; text-align: left;">
            <thead>
                <tr style="background: #F8FAFC;">
                    <th style="padding: 18px 25px; font-size: 11px; font-weight: 800; color: #94A3B8; text-transform: uppercase;">Request ID & Date</th>
                    <th style="padding: 18px 25px; font-size: 11px; font-weight: 800; color: #94A3B8; text-transform: uppercase;">Agent (BC)</th>
                    <th style="padding: 18px 25px; font-size: 11px; font-weight: 800; color: #94A3B8; text-transform: uppercase;">Customer Details</th>
                    <th style="padding: 18px 25px; font-size: 11px; font-weight: 800; color: #94A3B8; text-transform: uppercase;">Type</th>
                    <th style="padding: 18px 25px; font-size: 11px; font-weight: 800; color: #94A3B8; text-transform: uppercase;">Status</th>
                    <th style="padding: 18px 25px; font-size: 11px; font-weight: 800; color: #94A3B8; text-transform: uppercase;">A/C Number & IFSC</th>
                </tr>
            </thead>
            <tbody style="font-size: 13px; font-weight: 600; color: #1E293B;">
                @forelse($reports as $report)
                    <tr style="border-bottom: 1px solid #F1F5F9;">
                        <td style="padding: 20px 25px;">
                            <span style="font-family: monospace; color: #002B49;">{{ $report->request_id }}</span><br>
                            <span style="font-size: 11px; color: #94A3B8;">{{ $report->created_at->format('d M Y, h:i A') }}</span>
                        </td>
                        <td style="padding: 20px 25px;">
                            {{ $report->user->name ?? 'N/A' }}<br>
                            <span style="font-size: 11px; color: #94A3B8;">ID: {{ $report->user->customer_id ?? 'N/A' }}</span>
                        </td>
                        <td style="padding: 20px 25px;">
                            {{ $report->first_name }} {{ $report->last_name }}<br>
                            <span style="font-size: 11px; color: #94A3B8;">📱 {{ $report->phone }} | 💳 {{ $report->pancard }}</span>
                        </td>
                        <td style="padding: 20px 25px;">
                            <span style="background: #F1F5F9; padding: 4px 10px; border-radius: 6px; font-size: 10px;">{{ strtoupper($report->account_type) }}</span>
                        </td>
                        <td style="padding: 20px 25px;">
                            @php
                                $statusColor = match($report->status) {
                                    'SUCCESS', 'APPROVED' => '#10B981',
                                    'REJECTED', 'FAILED' => '#EF4444',
                                    'SUBMITTED', 'INITIATED' => '#F59E0B',
                                    default => '#64748B'
                                };
                            @endphp
                            <span style="background: {{ $statusColor }}20; color: {{ $statusColor }}; padding: 6px 14px; border-radius: 30px; font-size: 11px; font-weight: 800;">
                                {{ $report->status }}
                            </span>
                            @if($report->rejection_reason)
                                <div style="font-size: 10px; color: #EF4444; margin-top: 5px; max-width: 150px; line-height: 1.2;">
                                    Reason: {{ $report->rejection_reason }}
                                </div>
                            @endif
                        </td>
                        <td style="padding: 20px 25px;">
                            @if($report->account_number)
                                <span style="font-size: 14px; color: #002B49;">{{ $report->account_number }}</span><br>
                                <span style="font-size: 11px; color: #94A3B8;">IFSC: {{ $report->ifsc_code }}</span>
                            @else
                                <span style="color: #94A3B8; font-style: italic;">Processing...</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" style="padding: 60px; text-align: center; color: #94A3B8;">
                            <i data-lucide="folder-open" style="width: 45px; height: 45px; margin-bottom: 15px; opacity: 0.5;"></i>
                            <p style="font-size: 16px; font-weight: 700;">No records found matching your criteria</p>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    
    @if($reports->hasPages())
        <div style="padding: 20px 25px; background: #F8FAFC; border-top: 1px solid #F1F5F9;">
            {{ $reports->links() }}
        </div>
    @endif
</div>
@endsection
