@extends('layouts.dashboard')

@section('content')
<div class="page-header" style="margin-bottom: 30px; display: flex; justify-content: space-between; align-items: center;">
    <div>
        <h1 style="font-size: 28px; font-weight: 800; color: #002B49;">Manual Payment Requests</h1>
        <p style="color: #64748B; font-weight: 500; font-size: 14px;">Verify and approve user-submitted top-up requests</p>
    </div>
    <div style="display: flex; gap: 15px;">
        <div style="background: white; padding: 10px 20px; border-radius: 15px; box-shadow: var(--card-shadow); display: flex; align-items: center; gap: 10px;">
            <div style="width: 10px; height: 10px; background: #F59E0B; border-radius: 50%; animate: pulse 2s infinite;"></div>
            <span style="font-weight: 700; color: #002B49; font-size: 14px;">{{ $payments->where('status', 'pending')->count() }} Pending</span>
        </div>
    </div>
</div>

<div class="content-card" style="background: white; border-radius: 24px; padding: 30px; box-shadow: var(--card-shadow);">
    <div style="margin-bottom: 25px; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 20px;">
        <form action="{{ route('admin.finance.manual') }}" method="GET" style="display: flex; gap: 15px; flex-grow: 1; max-width: 600px;">
            <div style="position: relative; flex-grow: 1;">
                <i data-lucide="search" style="position: absolute; left: 15px; top: 50%; transform: translateY(-50%); width: 18px; color: #94A3B8;"></i>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Search by UTR, Name or Email..." 
                    style="width: 100%; padding: 12px 15px 12px 45px; border-radius: 12px; border: 1px solid #E2E8F0; outline: none; transition: all 0.3s; font-size: 14px;">
            </div>
            <select name="status" style="padding: 12px 15px; border-radius: 12px; border: 1px solid #E2E8F0; outline: none; font-size: 14px; color: #64748B;">
                <option value="">All Status</option>
                <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending</option>
                <option value="verified" {{ request('status') == 'verified' ? 'selected' : '' }}>Verified</option>
                <option value="rejected" {{ request('status') == 'rejected' ? 'selected' : '' }}>Rejected</option>
            </select>
            <button type="submit" style="background: #002B49; color: white; border: none; padding: 0 25px; border-radius: 12px; font-weight: 700; cursor: pointer;">Filter</button>
        </form>
    </div>

    <div style="overflow-x: auto;">
        <table style="width: 100%; border-collapse: separate; border-spacing: 0 10px;">
            <thead>
                <tr style="text-align: left; color: #94A3B8; font-size: 12px; text-transform: uppercase; letter-spacing: 1px;">
                    <th style="padding: 10px 20px;">User</th>
                    <th style="padding: 10px 20px;">Amount</th>
                    <th style="padding: 10px 20px;">UTR / Ref No</th>
                    <th style="padding: 10px 20px;">Date</th>
                    <th style="padding: 10px 20px;">Status</th>
                    <th style="padding: 10px 20px; text-align: right;">Action</th>
                </tr>
            </thead>
            <tbody>
                @forelse($payments as $payment)
                <tr style="background: #F8FAFC; transition: all 0.3s;">
                    <td style="padding: 15px 20px; border-radius: 12px 0 0 12px;">
                        <div style="display: flex; align-items: center; gap: 12px;">
                            <div style="width: 35px; height: 35px; border-radius: 50%; background: #002B49; color: white; display: flex; align-items: center; justify-content: center; font-weight: 800; font-size: 12px;">
                                {{ $payment->user ? substr($payment->user->name, 0, 1) : 'G' }}
                            </div>
                            <div>
                                <div style="font-weight: 700; font-size: 14px; color: #002B49;">{{ $payment->user ? $payment->user->name : 'Guest/Registration' }}</div>
                                <div style="font-size: 11px; color: #64748B;">{{ $payment->user ? $payment->user->email : 'Pending Submission...' }}</div>
                            </div>
                        </div>
                    </td>
                    <td style="padding: 15px 20px;">
                        <div style="font-weight: 800; font-size: 14px; color: #002B49;">₹{{ number_format($payment->amount, 2) }}</div>
                        @if($payment->is_high_value)
                            <span style="background: #FEE2E2; color: #B91C1C; font-size: 9px; padding: 2px 6px; border-radius: 4px; font-weight: 900;">HIGH VALUE</span>
                        @endif
                    </td>
                    <td style="padding: 15px 20px;">
                        <div style="font-family: monospace; font-weight: 600; color: #475569;">{{ $payment->utr }}</div>
                    </td>
                    <td style="padding: 15px 20px;">
                        <div style="font-size: 13px; color: #64748B;">{{ date('d M, Y', strtotime($payment->payment_date)) }}</div>
                    </td>
                    <td style="padding: 15px 20px;">
                        @php
                            $statusColors = [
                                'pending' => ['bg' => '#FEF3C7', 'text' => '#92400E'],
                                'verified' => ['bg' => '#D1FAE5', 'text' => '#065F46'],
                                'rejected' => ['bg' => '#FEE2E2', 'text' => '#991B1B'],
                                'under_review' => ['bg' => '#DBEAFE', 'text' => '#1E40AF'],
                                'expired' => ['bg' => '#F1F5F9', 'text' => '#475569'],
                            ];
                            $colors = $statusColors[$payment->status] ?? $statusColors['pending'];
                        @endphp
                        <span style="background: {{ $colors['bg'] }}; color: {{ $colors['text'] }}; padding: 5px 12px; border-radius: 20px; font-size: 11px; font-weight: 800; text-transform: uppercase;">
                            {{ $payment->status }}
                        </span>
                    </td>
                    <td style="padding: 15px 20px; text-align: right; border-radius: 0 12px 12px 0;">
                        <button onclick="viewRequest({{ $payment->id }})" 
                            style="background: white; border: 1px solid #E2E8F0; padding: 8px 15px; border-radius: 10px; font-weight: 700; color: #002B49; cursor: pointer; font-size: 13px; transition: all 0.2s;">
                            View Details
                        </button>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" style="text-align: center; padding: 50px; color: #94A3B8;">
                        <i data-lucide="inbox" style="width: 48px; height: 48px; margin-bottom: 15px; opacity: 0.5;"></i>
                        <p>No manual payment requests found.</p>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div style="margin-top: 30px;">
        {{ $payments->links() }}
    </div>
</div>

{{-- Detail Modal --}}
<div id="detailModal" style="display: none; position: fixed; inset: 0; background: rgba(0, 43, 73, 0.4); backdrop-filter: blur(8px); z-index: 9999; align-items: center; justify-content: center; padding: 20px;">
    <div style="background: white; width: 100%; max-width: 900px; border-radius: 30px; overflow: hidden; box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25); animation: zoomIn 0.3s ease;">
        <div style="padding: 25px 40px; border-bottom: 1px solid #F1F5F9; display: flex; justify-content: space-between; align-items: center;">
            <h2 style="font-size: 20px; font-weight: 800; color: #002B49;">Payment Verification Panel</h2>
            <button onclick="closeModal()" style="background: #F1F5F9; border: none; width: 35px; height: 35px; border-radius: 50%; cursor: pointer; color: #64748B;">&times;</button>
        </div>
        <div style="padding: 40px; display: grid; grid-template-columns: 1fr 1fr; gap: 40px;">
            {{-- Left: Screenshot --}}
            <div>
                <h3 style="font-size: 14px; font-weight: 800; color: #64748B; text-transform: uppercase; letter-spacing: 1px; margin-bottom: 15px;">Payment Screenshot</h3>
                <div id="screenshot_container" style="background: #F8FAFC; border-radius: 20px; border: 2px dashed #E2E8F0; height: 400px; display: flex; align-items: center; justify-content: center; overflow: hidden; cursor: pointer;" onclick="zoomScreenshot()">
                    <img id="modal_screenshot" src="" style="width: 100%; height: 100%; object-fit: contain;">
                </div>
                <div style="margin-top: 10px; font-size: 11px; color: #94A3B8; text-align: center;">Click to view full size</div>
            </div>

            {{-- Right: Details & Actions --}}
            <div style="display: flex; flex-direction: column; justify-content: space-between;">
                <div>
                    <h3 style="font-size: 14px; font-weight: 800; color: #64748B; text-transform: uppercase; letter-spacing: 1px; margin-bottom: 20px;">Transaction Information</h3>
                    
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 30px;">
                        <div>
                            <div style="font-size: 11px; color: #94A3B8; font-weight: 700; text-transform: uppercase;">User Name</div>
                            <div id="modal_user_name" style="font-weight: 700; color: #002B49;"></div>
                        </div>
                        <div>
                            <div style="font-size: 11px; color: #94A3B8; font-weight: 700; text-transform: uppercase;">User ID</div>
                            <div id="modal_customer_id" style="font-weight: 700; color: #002B49;"></div>
                        </div>
                        <div>
                            <div style="font-size: 11px; color: #94A3B8; font-weight: 700; text-transform: uppercase;">Amount Provided</div>
                            <div id="modal_amount" style="font-weight: 800; color: #059669; font-size: 18px;"></div>
                        </div>
                        <div>
                            <div style="font-size: 11px; color: #94A3B8; font-weight: 700; text-transform: uppercase;">UTR / Ref No</div>
                            <div id="modal_utr" style="font-family: monospace; font-weight: 700; color: #002B49;"></div>
                        </div>
                    </div>

                    <div style="background: #FDF2F2; border: 1px solid #FEE2E2; padding: 15px; border-radius: 12px; margin-bottom: 30px;">
                        <div style="display: flex; align-items: center; gap: 10px; margin-bottom: 8px;">
                            <i data-lucide="shield-alert" style="width: 16px; color: #B91C1C;"></i>
                            <span style="font-weight: 800; color: #B91C1C; font-size: 12px;">Security Check</span>
                        </div>
                        <div style="font-size: 12px; color: #7F1D1D; line-height: 1.5;">
                            <div id="risk_flag_duplicate" style="display: none;">🚨 Duplicate Screenshot Hash detected! (Already used in another application)</div>
                            <div id="risk_flag_ip">📍 IP Address: <span id="modal_ip"></span></div>
                            <div id="risk_flag_high" style="display: none;">⏳ High Value Request: Requires dual approval.</div>
                        </div>
                    </div>
                </div>

                <div id="modal_actions">
                    <form id="approveForm" method="POST" style="margin-bottom: 12px;">
                        @csrf
                        <div style="margin-bottom: 12px;">
                            <textarea name="remark" placeholder="Verification notes (optional)..." style="width: 100%; padding: 12px; border-radius: 12px; border: 1px solid #E2E8F0; height: 80px; outline: none; font-size: 13px;"></textarea>
                        </div>
                        <button type="submit" style="width: 100%; background: #10B981; color: white; border: none; padding: 15px; border-radius: 15px; font-weight: 800; cursor: pointer; box-shadow: 0 10px 15px -3px rgba(16, 185, 129, 0.2);">
                            ✅ Approve & Credit Wallet
                        </button>
                    </form>
                    <button onclick="showRejectInput()" id="rejectBtn" style="width: 100%; background: white; color: #EF4444; border: 2px solid #FEE2E2; padding: 13px; border-radius: 15px; font-weight: 800; cursor: pointer;">
                        ❌ Reject Payment
                    </button>
                    <form id="rejectForm" method="POST" style="display:none;">
                        @csrf
                        <div style="margin-bottom: 12px;">
                            <textarea name="remark" required placeholder="Reason for rejection (mandatory)..." style="width: 100%; padding: 12px; border-radius: 12px; border: 2px solid #EF4444; height: 80px; outline: none; font-size: 13px;"></textarea>
                        </div>
                        <div style="display: flex; gap: 10px;">
                            <button type="button" onclick="hideRejectInput()" style="flex: 1; background: #F1F5F9; border: none; padding: 12px; border-radius: 12px; font-weight: 700; cursor: pointer;">Cancel</button>
                            <button type="submit" style="flex: 2; background: #EF4444; color: white; border: none; padding: 12px; border-radius: 12px; font-weight: 800; cursor: pointer;">Confirm Reject</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    @keyframes zoomIn { from { opacity: 0; transform: scale(0.95); } to { opacity: 1; transform: scale(1); } }
    @keyframes pulse { 0% { opacity: 1; transform: scale(1); } 50% { opacity: 0.5; transform: scale(1.2); } 100% { opacity: 1; transform: scale(1); } }
</style>

@endsection

@section('scripts')
<script>
    function closeModal() {
        document.getElementById('detailModal').style.display = 'none';
        hideRejectInput();
    }

    function showRejectInput() {
        document.getElementById('rejectBtn').style.display = 'none';
        document.getElementById('rejectForm').style.display = 'block';
        document.getElementById('approveForm').style.display = 'none';
    }

    function hideRejectInput() {
        document.getElementById('rejectBtn').style.display = 'block';
        document.getElementById('rejectForm').style.display = 'none';
        document.getElementById('approveForm').style.display = 'block';
    }

    async function viewRequest(id) {
        showGlobalLoader();
        try {
            const resp = await fetch(`{{ url('admin/finance/manual-payments') }}/${id}`);
            const payment = await resp.json();
            
            document.getElementById('modal_screenshot').src = `{{ asset('storage') }}/${payment.screenshot}`;
            document.getElementById('modal_user_name').textContent = payment.user ? payment.user.name : 'Guest User';
            document.getElementById('modal_customer_id').textContent = payment.user ? payment.user.customer_id : 'N/A';
            document.getElementById('modal_amount').textContent = `₹${new Intl.NumberFormat().format(payment.amount)}`;
            document.getElementById('modal_utr').textContent = payment.utr;
            document.getElementById('modal_ip').textContent = payment.ip_address || 'Unknown';
            
            document.getElementById('risk_flag_high').style.display = payment.is_high_value ? 'block' : 'none';
            
            // Set form actions
            document.getElementById('approveForm').action = `{{ url('admin/finance/manual-payments') }}/${id}/approve`;
            document.getElementById('rejectForm').action = `{{ url('admin/finance/manual-payments') }}/${id}/reject`;
            
            // Hide actions if already processed
            if (payment.status !== 'pending' && payment.status !== 'under_review') {
                document.getElementById('modal_actions').style.display = 'none';
            } else {
                document.getElementById('modal_actions').style.display = 'block';
            }

            document.getElementById('detailModal').style.display = 'flex';
        } catch (e) {
            alert('Failed to load payment details.');
        }
        hideGlobalLoader();
    }

    function zoomScreenshot() {
        const src = document.getElementById('modal_screenshot').src;
        window.open(src, '_blank');
    }

    window.onclick = function(event) {
        const modal = document.getElementById('detailModal');
        if (event.target == modal) closeModal();
    }
</script>
@endsection
