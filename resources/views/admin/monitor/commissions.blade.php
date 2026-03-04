@extends('layouts.dashboard')

@section('content')
<div style="margin-bottom: 30px; display: flex; justify-content: space-between; align-items: center;">
    <div>
        <h1 style="font-size: 28px; font-weight: 800; color: #002B49; margin: 0;">Commission Control Center</h1>
        <p style="color: #64748B; font-weight: 500;">Monitor margins, payouts, and company revenue</p>
    </div>
    <div style="display: flex; gap: 12px;">
        <button class="btn-action-premium" style="background: #002B49; color: white;">
            <i data-lucide="plus" style="width: 18px;"></i> Manual Commission Add
        </button>
        <button class="btn-action-premium" style="background: #EEF2FF; color: #6366F1; border: 1px solid #E0E7FF;">
            <i data-lucide="file-text" style="width: 18px;"></i> Export Excel
        </button>
    </div>
</div>

<!-- Commission Summary Table -->
<div style="background: white; border-radius: 24px; padding: 30px; box-shadow: var(--card-shadow); border: 1px solid #F1F5F9; margin-bottom: 40px;">
    <h3 style="margin: 0 0 20px; font-size: 18px; font-weight: 800; color: #002B49;">Network Commission Summary</h3>
    <div style="overflow-x: auto;">
        <table style="width: 100%; border-collapse: separate; border-spacing: 0 10px;">
            <thead>
                <tr style="text-align: left; color: #94A3B8; font-size: 11px; text-transform: uppercase;">
                    <th style="padding-left: 15px;">Distributor</th>
                    <th>Retailers</th>
                    <th>Total Business</th>
                    <th>Dist. Commission</th>
                    <th>Company Margin</th>
                    <th style="text-align: right; padding-right: 15px;">Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($summary as $row)
                <tr style="background: #F8FAFC; border-radius: 12px;">
                    <td style="padding: 15px; border-radius: 12px 0 0 12px; font-weight: 700; color: #002B49;">{{ $row['distributor'] }}</td>
                    <td style="font-weight: 600; color: #64748B;">{{ $row['retailer_count'] }}</td>
                    <td style="font-weight: 800; color: #002B49;">₹{{ number_format($row['total_business'], 2) }}</td>
                    <td style="font-weight: 800; color: #6366F1;">₹{{ number_format($row['dist_commission'], 2) }}</td>
                    <td style="font-weight: 800; color: #10B981;">₹{{ number_format($row['company_margin'], 2) }}</td>
                    <td style="text-align: right; padding-right: 15px; border-radius: 0 12px 12px 0;">
                        <button style="border: none; background: none; color: #6366F1; font-weight: 700; cursor: pointer;">Reset Slab</button>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

<!-- Commission Ledger -->
<div style="background: white; border-radius: 24px; padding: 30px; box-shadow: var(--card-shadow); border: 1px solid #F1F5F9;">
    <h3 style="margin: 0 0 20px; font-size: 18px; font-weight: 800; color: #002B49;">Real-time Commission Ledger</h3>
    <div style="overflow-x: auto;">
        <table style="width: 100%; border-collapse: separate; border-spacing: 0 5px;">
            <thead>
                <tr style="text-align: left; color: #94A3B8; font-size: 11px; text-transform: uppercase;">
                    <th style="padding-left: 15px;">Date</th>
                    <th>User</th>
                    <th>Role</th>
                    <th>Service</th>
                    <th>Amount</th>
                    <th>Description</th>
                </tr>
            </thead>
            <tbody>
                @foreach($ledgers as $ledger)
                <tr style="border-bottom: 1px solid #F1F5F9;">
                    <td style="padding: 12px 15px; font-size: 13px; color: #64748B;">{{ $ledger->created_at->format('d M H:i') }}</td>
                    <td style="font-weight: 700; color: #002B49; font-size: 14px;">{{ $ledger->user->name }}</td>
                    <td>
                        <span style="font-size: 9px; font-weight: 800; padding: 3px 8px; border-radius: 5px; {{ $ledger->user_role === 'distributor' ? 'background: #E0E7FF; color: #4338CA;' : 'background: #F1F5F9; color: #64748B;' }}">
                            {{ strtoupper($ledger->user_role) }}
                        </span>
                    </td>
                    <td style="font-weight: 600; color: #64748B; font-size: 13px;">{{ strtoupper($ledger->service_type) }}</td>
                    <td style="font-weight: 800; color: #10B981; font-size: 14px;">₹{{ number_format($ledger->amount, 2) }}</td>
                    <td style="color: #94A3B8; font-size: 12px;">{{ $ledger->description }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <div style="margin-top: 20px;">
        {{ $ledgers->links() }}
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
</style>
@endsection
