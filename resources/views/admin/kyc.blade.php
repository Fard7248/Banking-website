@extends('layouts.dashboard')

@section('content')
<div class="page-header" style="margin-bottom: 30px;">
    <h1 style="font-size: 28px; font-weight: 800; color: #002B49;">KYC & Compliance</h1>
    <p style="color: #64748B; font-weight: 500; font-size: 14px;">Review and manage partner documentation for verification</p>
</div>

<div class="content-card" style="background: white; border-radius: 24px; padding: 0; box-shadow: var(--card-shadow); overflow: hidden;">
    <div style="padding: 25px 30px; border-bottom: 1px solid #F1F5F9; display: flex; justify-content: space-between; align-items: center;">
        <h3 style="font-size: 18px; font-weight: 700; color: #002B49;">Pending Verification</h3>
        <div style="display: flex; gap: 10px;">
             <button style="background: #F1F5F9; border: none; padding: 8px 15px; border-radius: 10px; font-size: 13px; font-weight: 600; color: #64748B; cursor: pointer;">All Submissions</button>
             <button style="background: #F1F5F9; border: none; padding: 8px 15px; border-radius: 10px; font-size: 13px; font-weight: 600; color: #64748B; cursor: pointer;">Filter <i data-lucide="filter" style="width: 14px; vertical-align: middle;"></i></button>
        </div>
    </div>

    <table style="width: 100%; border-collapse: collapse;">
        <thead>
            <tr style="background: #F8FAFC; text-align: left;">
                <th style="padding: 15px 30px; color: #94A3B8; font-size: 12px; font-weight: 700; text-transform: uppercase;">Partner</th>
                <th style="padding: 15px 0; color: #94A3B8; font-size: 12px; font-weight: 700; text-transform: uppercase;">Document Type</th>
                <th style="padding: 15px 0; color: #94A3B8; font-size: 12px; font-weight: 700; text-transform: uppercase;">Doc Number</th>
                <th style="padding: 15px 0; color: #94A3B8; font-size: 12px; font-weight: 700; text-transform: uppercase;">Attachments</th>
                <th style="padding: 15px 0; color: #94A3B8; font-size: 12px; font-weight: 700; text-transform: uppercase;">Status</th>
                <th style="padding: 15px 30px; color: #94A3B8; font-size: 12px; font-weight: 700; text-transform: uppercase; text-align: right;">Action</th>
            </tr>
        </thead>
        <tbody>
            @forelse($kycs as $kyc)
            <tr style="border-bottom: 1px solid #F1F5F9; transition: background 0.2s;" onmouseover="this.style.background='#F8FAFC'" onmouseout="this.style.background='white'">
                <td style="padding: 20px 30px;">
                    <div style="font-weight: 700; color: #002B49; font-size: 14px;">{{ $kyc->user->name }}</div>
                    <div style="font-size: 12px; color: #94A3B8;">{{ $kyc->user->email }}</div>
                </td>
                <td style="padding: 20px 0;">
                    <span style="font-size: 13px; font-weight: 600; color: #475569;">{{ $kyc->document_type }}</span>
                </td>
                <td style="padding: 20px 0; font-family: 'Courier New', Courier, monospace; font-weight: 700; color: #002B49;">
                    {{ $kyc->document_number }}
                </td>
                <td style="padding: 20px 0;">
                    <div style="display: flex; gap: 8px;">
                        @if($kyc->document_front)
                            <a href="#" class="doc-badge">FRONT</a>
                        @endif
                        @if($kyc->document_back)
                            <a href="#" class="doc-badge">BACK</a>
                        @endif
                    </div>
                </td>
                <td style="padding: 20px 0;">
                    @if($kyc->status === 'pending')
                        <span style="background: #FEF9C3; color: #854D0E; padding: 5px 12px; border-radius: 20px; font-size: 11px; font-weight: 700; text-transform: uppercase;">Pending</span>
                    @elseif($kyc->status === 'approved')
                        <span style="background: #DCFCE7; color: #166534; padding: 5px 12px; border-radius: 20px; font-size: 11px; font-weight: 700; text-transform: uppercase;">Approved</span>
                    @else
                        <span style="background: #FEE2E2; color: #991B1B; padding: 5px 12px; border-radius: 20px; font-size: 11px; font-weight: 700; text-transform: uppercase;">Rejected</span>
                    @endif
                </td>
                <td style="padding: 20px 30px; text-align: right;">
                    <div style="display: flex; justify-content: flex-end; gap: 10px;">
                        <button class="btn-action approve"><i data-lucide="check" style="width: 16px;"></i></button>
                        <button class="btn-action reject"><i data-lucide="x" style="width: 16px;"></i></button>
                        <button class="btn-action view"><i data-lucide="eye" style="width: 16px;"></i></button>
                    </div>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="6" style="padding: 60px; text-align: center;">
                    <div style="opacity: 0.1; margin-bottom: 20px;"><i data-lucide="file-text" style="width: 64px; height: 64px;"></i></div>
                    <div style="color: #94A3B8; font-weight: 700;">No pending KYC requests</div>
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

<style>
    .doc-badge {
        background: #F1F5F9;
        color: #002B49;
        padding: 4px 8px;
        border-radius: 6px;
        font-size: 10px;
        font-weight: 800;
        text-decoration: none;
        transition: all 0.2s;
    }
    .doc-badge:hover { background: #002B49; color: white; }
    
    .btn-action {
        width: 35px;
        height: 35px;
        border-radius: 10px;
        border: none;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        transition: all 0.2s;
    }
    .btn-action.approve { background: #DCFCE7; color: #166534; }
    .btn-action.reject { background: #FEE2E2; color: #EF4444; }
    .btn-action.view { background: #F1F5F9; color: #64748B; }
    .btn-action:hover { transform: translateY(-2px); }
</style>
@endsection
