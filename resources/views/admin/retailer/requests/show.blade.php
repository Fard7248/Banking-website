@extends('layouts.dashboard')

@section('title', 'Retailer Request - ' . $request->name)

@section('content')
<div style="max-width: 1000px; margin: 0 auto;">
    <a href="{{ route('admin.retailer-requests.index') }}" style="text-decoration: none; color: #64748B; font-weight: 700; font-size: 13px; display: inline-flex; align-items: center; gap: 6px; margin-bottom: 25px;">
        <i data-lucide="arrow-left" style="width: 16px;"></i> Back to All Requests
    </a>

    {{-- Header --}}
    <div style="background: linear-gradient(135deg, #002B49, #1e1b4b); border-radius: 24px; padding: 35px; color: white; margin-bottom: 30px; position: relative; overflow: hidden;">
        <div style="position: absolute; top: -30px; right: -30px; width: 150px; height: 150px; background: rgba(255,255,255,0.05); border-radius: 50%;"></div>
        <div style="position: absolute; bottom: -50px; right: 50px; width: 200px; height: 200px; background: rgba(255,92,0,0.08); border-radius: 50%;"></div>
        <div style="position: relative; z-index: 1; display: flex; justify-content: space-between; align-items: center;">
            <div>
                <div style="font-size: 11px; font-weight: 800; color: rgba(255,255,255,0.5); text-transform: uppercase; letter-spacing: 1.5px; margin-bottom: 8px;">Retailer Onboarding Request</div>
                <h2 style="font-size: 28px; font-weight: 800; margin-bottom: 5px;">{{ $request->name }}</h2>
                <div style="font-size: 14px; opacity: 0.7;">{{ $request->shop_name }} — {{ $request->city }}, {{ $request->state }}</div>
            </div>
            <div style="text-align: right;">
                @if($request->status === 'pending')
                    <span style="background: rgba(245,158,11,0.2); color: #FCD34D; padding: 8px 20px; border-radius: 30px; font-size: 12px; font-weight: 800; border: 1px solid rgba(245,158,11,0.3);">⏳ PENDING REVIEW</span>
                @elseif($request->status === 'approved')
                    <span style="background: rgba(16,185,129,0.2); color: #6EE7B7; padding: 8px 20px; border-radius: 30px; font-size: 12px; font-weight: 800; border: 1px solid rgba(16,185,129,0.3);">✅ APPROVED</span>
                @else
                    <span style="background: rgba(239,68,68,0.2); color: #FCA5A5; padding: 8px 20px; border-radius: 30px; font-size: 12px; font-weight: 800; border: 1px solid rgba(239,68,68,0.3);">❌ REJECTED</span>
                @endif
                <div style="font-size: 12px; opacity: 0.5; margin-top: 8px;">Submitted {{ $request->created_at->format('d M, Y h:i A') }}</div>
            </div>
        </div>
    </div>

    <div style="display: grid; grid-template-columns: 1.4fr 1fr; gap: 25px;">
        {{-- Details Card --}}
        <div style="background: white; border-radius: 24px; padding: 35px; box-shadow: var(--card-shadow); border: 1px solid #F1F5F9;">
            <h4 style="font-size: 16px; font-weight: 800; color: #002B49; margin-bottom: 25px; display: flex; align-items: center; gap: 10px;">
                <i data-lucide="user" style="width: 20px; color: #FF5C00;"></i> Retailer Details
            </h4>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
                <div class="detail-item">
                    <div class="detail-label">Full Name</div>
                    <div class="detail-value">{{ $request->name }}</div>
                </div>
                <div class="detail-item">
                    <div class="detail-label">Email</div>
                    <div class="detail-value">{{ $request->email }}</div>
                </div>
                <div class="detail-item">
                    <div class="detail-label">Phone</div>
                    <div class="detail-value">{{ $request->phone }}</div>
                </div>
                <div class="detail-item">
                    <div class="detail-label">Shop Name</div>
                    <div class="detail-value">{{ $request->shop_name }}</div>
                </div>
                <div class="detail-item">
                    <div class="detail-label">PAN Number</div>
                    <div class="detail-value" style="font-family: monospace; font-size: 15px;">{{ $request->pan_number }}</div>
                </div>
                <div class="detail-item">
                    <div class="detail-label">Aadhaar Number</div>
                    <div class="detail-value" style="font-family: monospace; font-size: 15px;">{{ substr($request->aadhaar_number,0,4) }}-XXXX-{{ substr($request->aadhaar_number,-4) }}</div>
                </div>
                <div class="detail-item" style="grid-column: 1 / -1;">
                    <div class="detail-label">Address</div>
                    <div class="detail-value">{{ $request->address }}, {{ $request->city }}, {{ $request->state }} - {{ $request->pincode }}</div>
                </div>
            </div>

            <div style="margin-top: 25px; padding-top: 25px; border-top: 1px solid #F1F5F9;">
                <h4 style="font-size: 16px; font-weight: 800; color: #002B49; margin-bottom: 15px; display: flex; align-items: center; gap: 10px;">
                    <i data-lucide="briefcase" style="width: 20px; color: #FF5C00;"></i> Distributor Info
                </h4>
                <div style="display: flex; align-items: center; gap: 15px; background: #F8FAFC; border-radius: 14px; padding: 18px;">
                    <div style="width: 45px; height: 45px; background: #002B49; color: white; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-weight: 800; font-size: 14px;">
                        {{ strtoupper(substr($request->distributor->name, 0, 2)) }}
                    </div>
                    <div>
                        <div style="font-weight: 700; color: #002B49; font-size: 15px;">{{ $request->distributor->name }}</div>
                        <div style="font-size: 12px; color: #64748B;">{{ $request->distributor->customer_id }} · {{ $request->distributor->email }}</div>
                    </div>
                    <div style="margin-left: auto; font-weight: 800; color: #10B981; font-size: 14px;">₹{{ number_format($request->amount_deducted, 2) }} PAID</div>
                </div>
            </div>
        </div>

        {{-- Action Panel --}}
        <div>
            @if($request->status === 'pending')
            <div style="background: white; border-radius: 24px; padding: 30px; box-shadow: var(--card-shadow); border: 1px solid #F1F5F9; margin-bottom: 25px;">
                <h4 style="font-size: 16px; font-weight: 800; color: #002B49; margin-bottom: 25px; display: flex; align-items: center; gap: 10px;">
                    <i data-lucide="shield-check" style="width: 20px; color: #10B981;"></i> Admin Actions
                </h4>

                {{-- Approve Form --}}
                <form action="{{ route('admin.retailer-requests.approve', $request->id) }}" method="POST" style="margin-bottom: 15px;">
                    @csrf
                    <textarea name="admin_remark" placeholder="Admin remark (optional)..." style="width: 100%; padding: 14px; border-radius: 12px; border: 1px solid #E2E8F0; font-family: inherit; font-size: 13px; resize: none; min-height: 80px; margin-bottom: 15px; outline: none;"></textarea>
                    <button type="submit" class="admin-action-btn" style="background: linear-gradient(135deg, #10B981, #059669); width: 100%;">
                        <i data-lucide="check-circle" style="width: 18px;"></i> Approve & Create Retailer ID
                    </button>
                </form>

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 10px; margin-bottom: 15px;">
                    <button onclick="document.getElementById('generateIdPreview').style.display='flex'" class="admin-action-btn" style="background: #002B49;">
                        <i data-lucide="hash" style="width: 16px;"></i> Generate ID
                    </button>
                    <button onclick="document.getElementById('generatePwdPreview').style.display='flex'" class="admin-action-btn" style="background: #6366F1;">
                        <i data-lucide="key" style="width: 16px;"></i> Generate Password
                    </button>
                </div>

                {{-- Reject Form --}}
                <form action="{{ route('admin.retailer-requests.reject', $request->id) }}" method="POST" id="rejectForm" style="display: none;">
                    @csrf
                    <textarea name="admin_remark" required placeholder="Rejection reason..." style="width: 100%; padding: 14px; border-radius: 12px; border: 1px solid #FECACA; font-family: inherit; font-size: 13px; resize: none; min-height: 70px; margin-bottom: 10px; outline: none; background: #FEF2F2;"></textarea>
                    <button type="submit" class="admin-action-btn" style="background: #EF4444; width: 100%;">
                        <i data-lucide="x-circle" style="width: 18px;"></i> Confirm Reject
                    </button>
                </form>
                <button onclick="document.getElementById('rejectForm').style.display = document.getElementById('rejectForm').style.display === 'none' ? 'block' : 'none'" class="admin-action-btn" style="background: white; color: #EF4444; border: 2px solid #FECACA; width: 100%;">
                    <i data-lucide="x-circle" style="width: 18px;"></i> Reject Request
                </button>
            </div>
            @endif

            {{-- Preview Boxes --}}
            <div id="generateIdPreview" style="display: none; background: white; border-radius: 24px; padding: 25px; box-shadow: var(--card-shadow); border: 1px solid #F1F5F9; margin-bottom: 20px; flex-direction: column; align-items: center; gap: 10px;">
                <div style="font-size: 11px; font-weight: 800; color: #64748B; text-transform: uppercase;">Generated Customer ID</div>
                <div style="font-size: 22px; font-weight: 800; color: #002B49; font-family: monospace; background: #F8FAFC; padding: 12px 30px; border-radius: 12px;">BB-{{ strtoupper(substr(uniqid(), -8)) }}</div>
                <div style="font-size: 10px; color: #94A3B8;">Auto-assigned on approval</div>
            </div>

            <div id="generatePwdPreview" style="display: none; background: white; border-radius: 24px; padding: 25px; box-shadow: var(--card-shadow); border: 1px solid #F1F5F9; margin-bottom: 20px; flex-direction: column; align-items: center; gap: 10px;">
                <div style="font-size: 11px; font-weight: 800; color: #64748B; text-transform: uppercase;">Generated Password</div>
                <div style="font-size: 22px; font-weight: 800; color: #6366F1; font-family: monospace; background: #F8FAFC; padding: 12px 30px; border-radius: 12px;">{{ \Illuminate\Support\Str::random(10) }}</div>
                <div style="font-size: 10px; color: #94A3B8;">Auto-generated on approval</div>
            </div>

            {{-- Status Info --}}
            @if($request->status !== 'pending')
            <div style="background: white; border-radius: 24px; padding: 25px; box-shadow: var(--card-shadow); border: 1px solid #F1F5F9;">
                <h4 style="font-size: 14px; font-weight: 800; color: #002B49; margin-bottom: 15px;">Processing Details</h4>
                <div class="detail-item" style="margin-bottom: 10px;">
                    <div class="detail-label">Processed At</div>
                    <div class="detail-value">{{ $request->processed_at ? $request->processed_at->format('d M, Y h:i A') : '-' }}</div>
                </div>
                <div class="detail-item">
                    <div class="detail-label">Admin Remark</div>
                    <div class="detail-value">{{ $request->admin_remark ?? 'N/A' }}</div>
                </div>
            </div>
            @endif
        </div>
    </div>
</div>
@endsection

@section('styles')
<style>
    .detail-label {
        font-size: 11px; font-weight: 800; color: #94A3B8; text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 5px;
    }
    .detail-value {
        font-size: 14px; font-weight: 700; color: #002B49;
    }
    .admin-action-btn {
        color: white; border: none; padding: 14px 20px; border-radius: 12px; font-weight: 700; font-size: 13px;
        cursor: pointer; display: flex; align-items: center; justify-content: center; gap: 8px;
        transition: all 0.3s; font-family: inherit;
    }
    .admin-action-btn:hover {
        transform: translateY(-2px); box-shadow: 0 8px 15px rgba(0,0,0,0.15); filter: brightness(1.1);
    }
</style>
@endsection
