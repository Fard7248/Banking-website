@extends('layouts.dashboard')

@section('title', 'NSDL Service Dashboard')

@section('content')
<div class="service-container" style="max-width: 1200px; margin: 0 auto; padding-top: 20px;">
    
    <!-- Agent Profile Header -->
    <div style="background: white; border-radius: 24px; padding: 30px; border: 1px solid #E2E8F0; display: flex; align-items: center; justify-content: space-between; margin-bottom: 30px; box-shadow: 0 4px 10px rgba(0,0,0,0.02);">
        <div style="display: flex; align-items: center; gap: 20px;">
            <div style="width: 70px; height: 70px; background: #F0F7FF; border-radius: 18px; display: flex; align-items: center; justify-content: center; color: #002B49;">
                <i data-lucide="user-check" style="width: 35px; height: 35px;"></i>
            </div>
            <div>
                <h2 style="font-size: 20px; font-weight: 800; color: #002B49; margin-bottom: 4px;">{{ $agent->shop_name }}</h2>
                <div style="display: flex; align-items: center; gap: 10px;">
                    <span style="background: #E0FFE5; color: #10B981; font-size: 11px; padding: 3px 10px; border-radius: 6px; font-weight: 800;">ACTIVE BC AGENT</span>
                    <span style="color: #64748B; font-size: 13px; font-weight: 600;">ID: {{ $agent->bc_agentid }}</span>
                </div>
            </div>
        </div>
        <div>
            <a href="{{ route('nsdl.create') }}" style="background: #002B49; color: white; padding: 14px 25px; border-radius: 12px; font-weight: 700; text-decoration: none; display: flex; align-items: center; gap: 10px; transition: all 0.3s;">
                <i data-lucide="plus-circle" style="width: 18px;"></i> Open New Account
            </a>
        </div>
    </div>

    <!-- Stats & History -->
    <div style="display: grid; grid-template-columns: 1fr; gap: 30px;">
        
        <!-- Recent Requests -->
        <div style="background: white; border-radius: 24px; border: 1px solid #E2E8F0; overflow: hidden; box-shadow: 0 4px 10px rgba(0,0,0,0.02);">
            <div style="padding: 25px; border-bottom: 1px solid #F1F5F9; display: flex; justify-content: space-between; align-items: center;">
                <h3 style="font-size: 16px; font-weight: 800; color: #002B49;">Recent Account Requests</h3>
                <span style="font-size: 12px; color: #64748B; font-weight: 700;">Showing last 20 requests</span>
            </div>

            <div style="overflow-x: auto;">
                <table style="width: 100%; border-collapse: collapse; text-align: left;">
                    <thead>
                        <tr style="background: #F8FAFC;">
                            <th style="padding: 15px 25px; font-size: 11px; font-weight: 800; color: #94A3B8; text-transform: uppercase;">Customer Name</th>
                            <th style="padding: 15px 25px; font-size: 11px; font-weight: 800; color: #94A3B8; text-transform: uppercase;">Type</th>
                            <th style="padding: 15px 25px; font-size: 11px; font-weight: 800; color: #94A3B8; text-transform: uppercase;">Request ID</th>
                            <th style="padding: 15px 25px; font-size: 11px; font-weight: 800; color: #94A3B8; text-transform: uppercase;">Status</th>
                            <th style="padding: 15px 25px; font-size: 11px; font-weight: 800; color: #94A3B8; text-transform: uppercase;">AC/IFSC</th>
                            <th style="padding: 15px 25px; font-size: 11px; font-weight: 800; color: #94A3B8; text-transform: uppercase;">Action</th>
                        </tr>
                    </thead>
                    <tbody style="font-size: 13px; font-weight: 600; color: #1E293B;">
                        @forelse($accounts as $account)
                            <tr style="border-bottom: 1px solid #F1F5F9;">
                                <td style="padding: 18px 25px;">
                                    {{ $account->first_name }} {{ $account->last_name }}<br>
                                    <span style="font-size: 11px; color: #94A3B8;">{{ $account->phone }}</span>
                                </td>
                                <td style="padding: 18px 25px;">
                                    <span style="background: #F1F5F9; padding: 4px 10px; border-radius: 6px; font-size: 10px;">{{ strtoupper($account->account_type) }}</span>
                                </td>
                                <td style="padding: 18px 25px; font-family: monospace; font-size: 12px;">{{ $account->request_id }}</td>
                                <td style="padding: 18px 25px;">
                                    @php
                                        $statusColor = match($account->status) {
                                            'SUCCESS', 'APPROVED' => '#10B981',
                                            'REJECTED', 'FAILED' => '#EF4444',
                                            'SUBMITTED', 'INITIATED' => '#F59E0B',
                                            default => '#64748B'
                                        };
                                    @endphp
                                    <span style="color: {{ $statusColor }}; display: flex; align-items: center; gap: 6px;">
                                        <div style="width: 6px; height: 6px; border-radius: 50%; background: {{ $statusColor }};"></div>
                                        {{ $account->status }}
                                    </span>
                                </td>
                                <td style="padding: 18px 25px;">
                                    @if($account->account_number)
                                        {{ $account->account_number }}<br>
                                        <span style="font-size: 11px; color: #94A3B8;">{{ $account->ifsc_code }}</span>
                                    @else
                                        <span style="color: #94A3B8;">N/A</span>
                                    @endif
                                </td>
                                <td style="padding: 18px 25px;">
                                    <a href="{{ route('nsdl.status.check', $account->request_id) }}" style="color: #002B49; display: flex; align-items: center; gap: 5px; text-decoration: none;">
                                        <i data-lucide="refresh-cw" style="width: 14px;"></i> Update
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" style="padding: 50px; text-align: center; color: #94A3B8;">
                                    <i data-lucide="search-x" style="width: 40px; height: 40px; margin-bottom: 15px;"></i>
                                    <p>No account requests found.</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
