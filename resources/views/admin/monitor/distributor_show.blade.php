@extends('layouts.dashboard')

@section('content')
<div style="margin-bottom: 30px;">
    <a href="{{ route('admin.dashboard') }}" style="text-decoration: none; color: #64748B; font-weight: 700; display: flex; align-items: center; gap: 8px; font-size: 14px;">
        <i data-lucide="arrow-left" style="width: 16px;"></i> Back to Dashboard
    </a>
</div>

<div style="display: grid; grid-template-columns: 1fr 2fr; gap: 30px;">
    <!-- Left Column: Basic Info -->
    <div style="display: flex; flex-direction: column; gap: 30px;">
        <div style="background: white; border-radius: 24px; padding: 30px; box-shadow: var(--card-shadow); border: 1px solid #F1F5F9;">
            <div style="text-align: center; margin-bottom: 25px;">
                <div style="width: 80px; height: 80px; border-radius: 20px; background: #EEF2FF; color: #6366F1; display: flex; align-items: center; justify-content: center; font-size: 32px; font-weight: 800; margin: 0 auto 15px;">
                    {{ substr($distributor->name, 0, 1) }}
                </div>
                <h2 style="margin: 0; font-size: 20px; font-weight: 800; color: #002B49;">{{ $distributor->name }}</h2>
                <p style="margin: 5px 0; color: #64748B; font-weight: 600;">{{ $distributor->customer_id }}</p>
                <span class="status-badge-premium {{ $distributor->status }}" style="display: inline-block; margin-top: 10px;">{{ strtoupper($distributor->status) }}</span>
            </div>

            <div style="display: flex; flex-direction: column; gap: 15px;">
                <div style="display: flex; justify-content: space-between; font-size: 14px;">
                    <span style="color: #94A3B8; font-weight: 600;">Mobile</span>
                    <span style="color: #002B49; font-weight: 700;">{{ $distributor->phone }}</span>
                </div>
                <div style="display: flex; justify-content: space-between; font-size: 14px;">
                    <span style="color: #94A3B8; font-weight: 600;">Email</span>
                    <span style="color: #002B49; font-weight: 700;">{{ $distributor->email }}</span>
                </div>
                <div style="display: flex; justify-content: space-between; font-size: 14px;">
                    <span style="color: #94A3B8; font-weight: 600;">Joined</span>
                    <span style="color: #002B49; font-weight: 700;">{{ $distributor->created_at->format('d M, Y') }}</span>
                </div>
                <div style="display: flex; justify-content: space-between; font-size: 14px;">
                    <span style="color: #94A3B8; font-weight: 600;">KYC Status</span>
                    <span style="color: #10B981; font-weight: 700;">{{ $distributor->kyc ? strtoupper($distributor->kyc->status) : 'NOT SUBMITTED' }}</span>
                </div>
            </div>

            <div style="margin-top: 30px; display: grid; grid-template-columns: 1fr 1fr; gap: 12px;">
                <button class="btn-action-premium" style="background: #002B49; color: white; justify-content: center;">Edit Profile</button>
                <button class="btn-action-premium" style="background: #FEE2E2; color: #EF4444; justify-content: center;">Suspend</button>
            </div>
        </div>

        <!-- Wallet Card -->
        <div style="background: #0F172A; border-radius: 24px; padding: 30px; color: white;">
            <p style="margin: 0; opacity: 0.6; font-size: 13px; font-weight: 700;">WALLET BALANCE</p>
            <h2 style="margin: 10px 0 25px; font-size: 32px; font-weight: 800;">₹{{ number_format($distributor->wallet->balance ?? 0, 2) }}</h2>
            <div style="display: flex; gap: 10px;">
                <button class="btn-action-premium" style="background: rgba(255,255,255,0.1); color: white; flex: 1; font-size: 12px;">Adjust Wallet</button>
                <button class="btn-action-premium" style="background: #6366F1; color: white; flex: 1; font-size: 12px;">View Ledger</button>
            </div>
        </div>
    </div>

    <!-- Right Column: Stats & Reports -->
    <div style="display: flex; flex-direction: column; gap: 30px;">
        <!-- Stats Grid -->
        <div style="display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 20px;">
            <div style="background: white; border-radius: 24px; padding: 25px; box-shadow: var(--card-shadow); border: 1px solid #F1F5F9;">
                <div style="color: #64748B; font-size: 12px; font-weight: 700; text-transform: uppercase;">Total Retailers</div>
                <div style="font-size: 28px; font-weight: 800; color: #002B49; margin-top: 10px;">{{ $stats['retailer_stats']['total'] }}</div>
                <div style="margin-top: 10px; font-size: 12px; color: #10B981; font-weight: 700;">{{ $stats['retailer_stats']['active'] }} Active</div>
            </div>
            <div style="background: white; border-radius: 24px; padding: 25px; box-shadow: var(--card-shadow); border: 1px solid #F1F5F9;">
                <div style="color: #64748B; font-size: 12px; font-weight: 700; text-transform: uppercase;">Total Commission</div>
                <div style="font-size: 28px; font-weight: 800; color: #002B49; margin-top: 10px;">₹{{ number_format($stats['financial_stats']['total_commission'], 2) }}</div>
                <div style="margin-top: 10px; font-size: 12px; color: #6366F1; font-weight: 700;">₹{{ number_format($stats['financial_stats']['month_commission'], 2) }} This Month</div>
            </div>
            <div style="background: white; border-radius: 24px; padding: 25px; box-shadow: var(--card-shadow); border: 1px solid #F1F5F9;">
                <div style="color: #64748B; font-size: 12px; font-weight: 700; text-transform: uppercase;">Turnover (MTD)</div>
                <div style="font-size: 28px; font-weight: 800; color: #002B49; margin-top: 10px;">₹{{ number_format($stats['performance']['monthly_turnover'], 0) }}</div>
                <div style="margin-top: 10px; font-size: 12px; color: #F59E0B; font-weight: 700;">₹{{ number_format($stats['performance']['today_amount'], 0) }} Today</div>
            </div>
        </div>

        <!-- Retailers List -->
        <div style="background: white; border-radius: 24px; padding: 30px; box-shadow: var(--card-shadow); border: 1px solid #F1F5F9;">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 25px;">
                <h3 style="margin: 0; font-size: 18px; font-weight: 800; color: #002B49;">Linked Retailers</h3>
                <a href="#" style="color: #6366F1; font-weight: 700; font-size: 13px; text-decoration: none;">View All</a>
            </div>
            <div style="overflow-x: auto;">
                <table style="width: 100%; border-collapse: separate; border-spacing: 0 10px;">
                    <thead>
                        <tr style="text-align: left; color: #94A3B8; font-size: 11px; text-transform: uppercase; letter-spacing: 1px;">
                            <th>Retailer Info</th>
                            <th>Status</th>
                            <th>Wallet</th>
                            <th>Onboarding</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($distributor->retailers->take(5) as $retailer)
                        <tr>
                            <td>
                                <div style="font-weight: 700; color: #002B49; font-size: 14px;">{{ $retailer->name }}</div>
                                <div style="font-size: 12px; color: #64748B;">{{ $retailer->phone }}</div>
                            </td>
                            <td>
                                <span style="font-size: 10px; font-weight: 800; padding: 4px 8px; border-radius: 6px; {{ $retailer->status === 'active' ? 'background: #DCFCE7; color: #10B981;' : 'background: #FEE2E2; color: #EF4444;' }}">
                                    {{ strtoupper($retailer->status) }}
                                </span>
                            </td>
                            <td style="font-weight: 700; color: #002B49;">₹{{ number_format($retailer->wallet->balance ?? 0, 2) }}</td>
                            <td style="color: #64748B; font-size: 12px;">{{ $retailer->created_at->format('d/m/y') }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<style>
    .btn-action-premium {
        padding: 12px 20px;
        border-radius: 14px;
        font-weight: 700;
        font-size: 13px;
        display: flex;
        align-items: center;
        gap: 8px;
        cursor: pointer;
        transition: all 0.3s;
        border: none;
    }
    .status-badge-premium {
        padding: 6px 12px;
        border-radius: 10px;
        font-size: 10px;
        font-weight: 800;
    }
    .status-badge-premium.active { background: #DCFCE7; color: #10B981; }
    .status-badge-premium.suspended { background: #FEE2E2; color: #EF4444; }
</style>
@endsection
