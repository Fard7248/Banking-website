@extends('layouts.dashboard')

@section('title', 'Transaction Ledger')

@section('content')
<div class="content-card" style="background: white; border-radius: 24px; padding: 35px; box-shadow: var(--card-shadow); border: 1px solid #F1F5F9;">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px;">
        <div>
            <h3 style="font-size: 20px; font-weight: 800; color: #002B49;">Transaction Ledger</h3>
            <p style="color: #64748B; font-size: 14px;">Monitor and filter all financial operations in one place</p>
        </div>
        @if(auth()->user()->role === 'admin')
        <div style="background: rgba(0, 43, 73, 0.05); padding: 8px 15px; border-radius: 12px; font-size: 13px; font-weight: 700; color: #002B49; border: 1px solid rgba(0, 43, 73, 0.1);">
            <i data-lucide="shield" style="width: 14px; margin-right: 5px;"></i> Administrator View
        </div>
        @endif
    </div>

    <!-- Filter Bar -->
    <div style="background: #F8FAFC; border-radius: 20px; padding: 25px; margin-bottom: 30px; border: 1px solid #F1F5F9;">
        <form action="{{ route('reports.transactions') }}" method="GET" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(150px, 1fr)); gap: 15px; align-items: end;">
            <div style="display: flex; flex-direction: column; gap: 8px;">
                <label style="font-size: 11px; font-weight: 800; color: #94A3B8; text-transform: uppercase;">Transaction ID</label>
                <input type="text" name="txid" value="{{ $filters['txid'] ?? '' }}" placeholder="Search ID..." style="border: 1px solid #E2E8F0; padding: 10px 15px; border-radius: 10px; outline: none; font-size: 13px;">
            </div>
            
            <div style="display: flex; flex-direction: column; gap: 8px;">
                <label style="font-size: 11px; font-weight: 800; color: #94A3B8; text-transform: uppercase;">From Date</label>
                <input type="date" name="from_date" value="{{ $filters['from_date'] ?? '' }}" style="border: 1px solid #E2E8F0; padding: 10px 12px; border-radius: 10px; outline: none; font-size: 13px;">
            </div>
            
            <div style="display: flex; flex-direction: column; gap: 8px;">
                <label style="font-size: 11px; font-weight: 800; color: #94A3B8; text-transform: uppercase;">To Date</label>
                <input type="date" name="to_date" value="{{ $filters['to_date'] ?? '' }}" style="border: 1px solid #E2E8F0; padding: 10px 12px; border-radius: 10px; outline: none; font-size: 13px;">
            </div>

            @if($activeTab === 'ledger')
            <div style="display: flex; flex-direction: column; gap: 8px;">
                <label style="font-size: 11px; font-weight: 800; color: #94A3B8; text-transform: uppercase;">Service</label>
                <select name="service" style="border: 1px solid #E2E8F0; padding: 10px 12px; border-radius: 10px; outline: none; font-size: 13px; background: white;">
                    <option value="">All Services</option>
                    @foreach(['aeps', 'dmt', 'bbps', 'recharge', 'insurance', 'payout', 'wallet'] as $type)
                        <option value="{{ $type }}" {{ ($filters['service'] ?? '') === $type ? 'selected' : '' }}>{{ strtoupper($type) }}</option>
                    @endforeach
                </select>
            </div>
            @endif

            <div style="display: flex; flex-direction: column; gap: 8px;">
                <label style="font-size: 11px; font-weight: 800; color: #94A3B8; text-transform: uppercase;">Status</label>
                <select name="status" style="border: 1px solid #E2E8F0; padding: 10px 12px; border-radius: 10px; outline: none; font-size: 13px; background: white;">
                    <option value="">All Status</option>
                    @if($activeTab === 'ledger')
                        <option value="success" {{ ($filters['status'] ?? '') === 'success' ? 'selected' : '' }}>Success</option>
                        <option value="failed" {{ ($filters['status'] ?? '') === 'failed' ? 'selected' : '' }}>Failed</option>
                        <option value="pending" {{ ($filters['status'] ?? '') === 'pending' ? 'selected' : '' }}>Pending</option>
                    @else
                        <option value="pending" {{ ($filters['status'] ?? '') === 'pending' ? 'selected' : '' }}>Pending</option>
                        <option value="verified" {{ ($filters['status'] ?? '') === 'verified' ? 'selected' : '' }}>Verified</option>
                        <option value="rejected" {{ ($filters['status'] ?? '') === 'rejected' ? 'selected' : '' }}>Rejected</option>
                        <option value="under_review" {{ ($filters['status'] ?? '') === 'under_review' ? 'selected' : '' }}>Under Review</option>
                        <option value="expired" {{ ($filters['status'] ?? '') === 'expired' ? 'selected' : '' }}>Expired</option>
                    @endif
                </select>
            </div>

            {{-- Keep the active tab in the form --}}
            <input type="hidden" name="tab" value="{{ $activeTab }}">

            <div style="display: flex; gap: 10px;">
                <button type="submit" style="background: #002B49; color: white; border: none; padding: 10px 20px; border-radius: 10px; font-weight: 700; cursor: pointer; display: flex; align-items: center; gap: 8px; font-size: 13px; flex: 1; justify-content: center;">
                    <i data-lucide="search" style="width: 16px;"></i> Search
                </button>
                <a href="{{ route('reports.transactions') }}" style="background: #E2E8F0; color: #475569; padding: 10px; border-radius: 10px; display: flex; align-items: center; justify-content: center;" title="Reset Filters">
                    <i data-lucide="rotate-ccw" style="width: 16px;"></i>
                </a>
            </div>
        </form>
    </div>

    <!-- Tabs -->
    <div style="display: flex; gap: 20px; border-bottom: 1px solid #E2E8F0; margin-bottom: 25px;">
        <a href="{{ route('reports.transactions', array_merge(request()->all(), ['tab' => 'ledger'])) }}" 
           style="padding: 12px 20px; text-decoration: none; font-size: 14px; font-weight: 700; color: {{ $activeTab === 'ledger' ? '#002B49' : '#94A3B8' }}; border-bottom: 3px solid {{ $activeTab === 'ledger' ? '#002B49' : 'transparent' }}; transition: all 0.3s;">
            Standard Ledger
        </a>
        <a href="{{ route('reports.transactions', array_merge(request()->all(), ['tab' => 'manual'])) }}" 
           style="padding: 12px 20px; text-decoration: none; font-size: 14px; font-weight: 700; color: {{ $activeTab === 'manual' ? '#002B49' : '#94A3B8' }}; border-bottom: 3px solid {{ $activeTab === 'manual' ? '#002B49' : 'transparent' }}; transition: all 0.3s;">
            Manual Requests
            @php $pendingCount = $manualRequests->where('status', 'pending')->count(); @endphp
            @if($pendingCount > 0)
                <span style="background: #EF4444; color: white; font-size: 10px; padding: 2px 6px; border-radius: 20px; margin-left: 5px;">{{ $pendingCount }}</span>
            @endif
        </a>
    </div>

    @if($activeTab === 'ledger')
        @include('reports.partials.transaction_table', ['transactions' => $transactions])
    @else
        @include('reports.partials.manual_request_table', ['manualRequests' => $manualRequests])
    @endif
</div>
@endsection
