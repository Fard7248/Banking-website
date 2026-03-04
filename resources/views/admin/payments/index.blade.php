@extends('layouts.dashboard')

@section('title', 'Refunds & Disputes - Admin')

@section('content')
<div style="margin-bottom: 40px; display: flex; justify-content: space-between; align-items: center;">
    <div style="display: flex; align-items: center; gap: 20px;">
        <div>
            <h1 style="font-size: 28px; font-weight: 800; color: #002B49;">Refunds & Disputes</h1>
            <p style="color: #64748B;">Monitor transaction health and resolve payment issues</p>
        </div>
        <a href="{{ route('admin.payments.gateways') }}" class="u-view-pill-btn" style="background: white; color: #002B49; border: 1px solid #E2E8F0; padding: 10px 20px; font-weight: 800; text-decoration: none;">
            <i data-lucide="settings" style="width: 16px;"></i> Gateway Settings
        </a>
    </div>
    <div style="display: flex; gap: 15px;">
        <div style="background: white; padding: 10px 20px; border-radius: 12px; border: 1px solid #E2E8F0; text-align: center;">
            <p style="font-size: 10px; font-weight: 800; color: #94A3B8; margin: 0;">TOTAL REFUNDED</p>
            <p style="font-size: 18px; font-weight: 800; color: #002B49; margin: 0;">₹0.00</p>
        </div>
        <div style="background: white; padding: 10px 20px; border-radius: 12px; border: 1px solid #E2E8F0; text-align: center;">
            <p style="font-size: 10px; font-weight: 800; color: #94A3B8; margin: 0;">OPEN DISPUTES</p>
            <p style="font-size: 18px; font-weight: 800; color: #EF4444; margin: 0;">0</p>
        </div>
    </div>
</div>

<div class="premium-card" style="padding: 0; overflow: hidden;">
    <table class="u-premium-table">
        <thead>
            <tr>
                <th>TXID</th>
                <th>User</th>
                <th>Amount</th>
                <th>Status</th>
                <th>Date</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($transactions as $txn)
            <tr>
                <td style="font-weight: 800; color: #002B49;">#{{ $txn->txid }}</td>
                <td>{{ $txn->user->name }}</td>
                <td style="font-weight: 700;">₹{{ number_format($txn->amount, 2) }}</td>
                <td>
                    <span class="u-badge u-badge-{{ $txn->status === 'success' ? 'success' : ($txn->status === 'pending' ? 'info' : 'error') }}">
                        {{ strtoupper($txn->status) }}
                    </span>
                </td>
                <td style="color: #64748B; font-size: 11px;">{{ $txn->created_at->format('d M, Y') }}</td>
                <td>
                    <div style="display: flex; gap: 10px;">
                        <form action="{{ route('admin.payments.refund', $txn->id) }}" method="POST">
                            @csrf
                            <button type="submit" class="u-view-pill-btn" style="background: #F1F5F9; color: #002B49; border: 1px solid #E2E8F0;">
                                <i data-lucide="refresh-cw" style="width: 14px;"></i> Refund
                            </button>
                        </form>
                    </div>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="6" style="text-align: center; padding: 40px; color: #94A3B8;">No transactions found to manage.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
    <div style="padding: 20px;">
        {{ $transactions->links() }}
    </div>
</div>
@endsection
