<div style="overflow-x: auto;">
    <table style="width: 100%; border-collapse: separate; border-spacing: 0 12px;">
        <thead>
            <tr style="text-align: left; color: #94A3B8; font-size: 12px; font-weight: 800; text-transform: uppercase; letter-spacing: 1px;">
                <th style="padding: 15px 20px;">Tx ID</th>
                <th style="padding: 15px 20px;">Date & Time</th>
                <th style="padding: 15px 20px;">Amount</th>
                <th style="padding: 15px 20px;">Service</th>
                <th style="padding: 15px 20px;">Type</th>
                <th style="padding: 15px 20px;">Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse($transactions as $tx)
            <tr style="background: #F8FAFC; border-radius: 12px; transition: all 0.3s ease;">
                <td style="padding: 15px 20px; font-weight: 700; color: #002B49; border-radius: 12px 0 0 12px;">#{{ $tx->txid }}</td>
                <td style="padding: 15px 20px; font-size: 13px; color: #64748B;">{{ $tx->created_at->format('d M Y, h:i A') }}</td>
                <td style="padding: 15px 20px; font-weight: 800; color: {{ $tx->type === 'credit' ? '#10B981' : '#EF4444' }};">
                    {{ $tx->type === 'credit' ? '+' : '-' }}₹{{ number_format($tx->amount, 2) }}
                </td>
                <td style="padding: 15px 20px; font-size: 13px; font-weight: 600; color: #475569;">{{ strtoupper($tx->service_type ?? 'Wallet') }}</td>
                <td style="padding: 15px 20px;">
                    <span style="padding: 4px 10px; border-radius: 6px; font-size: 11px; font-weight: 700; background: {{ $tx->type === 'credit' ? 'rgba(16, 185, 129, 0.1)' : 'rgba(239, 68, 68, 0.1)' }}; color: {{ $tx->type === 'credit' ? '#10B981' : '#EF4444' }};">
                        {{ strtoupper($tx->type) }}
                    </span>
                </td>
                <td style="padding: 15px 20px; border-radius: 0 12px 12px 0;">
                    <span style="padding: 6px 15px; border-radius: 12px; font-size: 12px; font-weight: 800; background: {{ $tx->status === 'success' ? '#10B981' : ($tx->status === 'failed' ? '#EF4444' : '#F59E0B') }}; color: white;">
                        {{ strtoupper($tx->status) }}
                    </span>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="6" style="padding: 40px; text-align: center; color: #94A3B8; font-weight: 600;">No transactions found for the selected criteria.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div style="margin-top: 30px;">
    {{ $transactions->links() }}
</div>
