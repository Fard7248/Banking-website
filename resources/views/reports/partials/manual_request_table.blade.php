<div style="overflow-x: auto;">
    <table style="width: 100%; border-collapse: separate; border-spacing: 0 12px;">
        <thead>
            <tr style="text-align: left; color: #94A3B8; font-size: 12px; font-weight: 800; text-transform: uppercase; letter-spacing: 1px;">
                <th style="padding: 15px 20px;">UTR / REF</th>
                <th style="padding: 15px 20px;">Request Date</th>
                <th style="padding: 15px 20px;">Amount</th>
                <th style="padding: 15px 20px;">Proof</th>
                <th style="padding: 15px 20px;">Status</th>
                <th style="padding: 15px 20px;">Remark</th>
            </tr>
        </thead>
        <tbody>
            @forelse($manualRequests as $req)
            <tr style="background: #F8FAFC; border-radius: 12px; transition: all 0.3s ease;">
                <td style="padding: 15px 20px; font-weight: 700; color: #002B49; border-radius: 12px 0 0 12px;">
                    <div style="display: flex; flex-direction: column;">
                        <span>{{ $req->utr }}</span>
                        <small style="font-size: 10px; color: #94A3B8; font-weight: 500;">MANUAL TOPUP</small>
                    </div>
                </td>
                <td style="padding: 15px 20px; font-size: 13px; color: #64748B;">
                    <div style="display: flex; flex-direction: column;">
                        <span>{{ $req->created_at->format('d M Y') }}</span>
                        <small style="font-size: 11px; color: #94A3B8;">{{ $req->created_at->format('h:i A') }}</small>
                    </div>
                </td>
                <td style="padding: 15px 20px; font-weight: 800; color: #002B49;">
                    ₹{{ number_format($req->amount, 2) }}
                </td>
                <td style="padding: 15px 20px;">
                    @if($req->screenshot)
                        <a href="{{ asset('storage/'.$req->screenshot) }}" target="_blank" style="display: flex; align-items: center; gap: 5px; color: #3B82F6; text-decoration: none; font-size: 12px; font-weight: 700;">
                            <i data-lucide="image" style="width: 14px;"></i> View Proof
                        </a>
                    @else
                        <span style="color: #94A3B8; font-size: 12px;">No proof</span>
                    @endif
                </td>
                <td style="padding: 15px 20px;">
                    @php
                        $statusColors = [
                            'pending' => ['bg' => '#F59E0B', 'text' => '#FFFFFF'],
                            'verified' => ['bg' => '#10B981', 'text' => '#FFFFFF'],
                            'rejected' => ['bg' => '#EF4444', 'text' => '#FFFFFF'],
                            'under_review' => ['bg' => '#6366F1', 'text' => '#FFFFFF'],
                            'expired' => ['bg' => '#94A3B8', 'text' => '#FFFFFF'],
                        ];
                        $colors = $statusColors[$req->status] ?? $statusColors['pending'];
                    @endphp
                    <span style="padding: 6px 15px; border-radius: 12px; font-size: 11px; font-weight: 800; background: {{ $colors['bg'] }}; color: {{ $colors['text'] }}; text-transform: uppercase;">
                        {{ str_replace('_', ' ', $req->status) }}
                    </span>
                </td>
                <td style="padding: 15px 20px; border-radius: 0 12px 12px 0; font-size: 12px; color: #64748B; max-width: 150px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;">
                    {{ $req->admin_remark ?: 'No remark' }}
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="6" style="padding: 40px; text-align: center; color: #94A3B8; font-weight: 600;">No manual requests found.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div style="margin-top: 30px;">
    {{ $manualRequests->appends(request()->except('manual_page'))->links() }}
</div>
