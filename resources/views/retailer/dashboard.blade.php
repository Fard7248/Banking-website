@extends('layouts.dashboard')

@section('title', 'Retailer Dashboard')


@section('content')
<div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)); gap: 25px; margin-bottom: 40px;">
    <!-- Stat Cards -->
    <div class="stat-card" style="background: linear-gradient(135deg, var(--primary), var(--accent)); color: white; padding: 25px; border-radius: 20px; display: flex; align-items: center; gap: 20px; box-shadow: 0 10px 20px rgba(0, 43, 73, 0.15);">
        <div class="icon-box" style="background: rgba(255,255,255,0.2); width: 50px; height: 50px; border-radius: 12px; display: flex; align-items: center; justify-content: center;"><i data-lucide="wallet" style="color: white; width: 24px;"></i></div>
        <div>
            <p style="margin: 0; opacity: 0.8; font-size: 13px; font-weight: 600; text-transform: uppercase; letter-spacing: 0.5px;">Main Balance</p>
            <h2 style="margin: 0; font-size: 24px; font-weight: 800;">₹{{ number_format(auth()->user()->wallet->balance ?? 0, 2) }}</h2>
        </div>
    </div>
    
    <div class="stat-card" style="background: white; color: #002B49; padding: 25px; border-radius: 20px; display: flex; align-items: center; gap: 20px; border: 1px solid #F1F5F9; box-shadow: var(--card-shadow);">
        <div class="icon-box" style="background: #F1F5F9; width: 50px; height: 50px; border-radius: 12px; display: flex; align-items: center; justify-content: center;"><i data-lucide="arrow-down-to-line" style="color: var(--accent); width: 24px;"></i></div>
        <div>
            <p style="margin: 0; color: #64748B; font-size: 13px; font-weight: 600; text-transform: uppercase;">Today's Volume</p>
            <h2 style="margin: 0; font-size: 24px; font-weight: 800;">₹0.00</h2>
        </div>
    </div>

    <div class="stat-card" style="background: white; color: #002B49; padding: 25px; border-radius: 20px; display: flex; align-items: center; gap: 20px; border: 1px solid #F1F5F9; box-shadow: var(--card-shadow);">
        <div class="icon-box" style="background: #F1F5F9; width: 50px; height: 50px; border-radius: 12px; display: flex; align-items: center; justify-content: center;"><i data-lucide="info" style="color: #6366F1; width: 24px;"></i></div>
        <div>
            <p style="margin: 0; color: #64748B; font-size: 13px; font-weight: 600; text-transform: uppercase;">T-Pin Status</p>
            <h2 style="margin: 0; font-size: 24px; font-weight: 800; color: #10B981;">ACTIVE</h2>
        </div>
    </div>
</div>

<!-- Dynamic Services Hub -->
<div style="margin-bottom: 50px;">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 25px;">
        <div>
            <h4 style="margin:0; font-size: 20px; font-weight: 800; color: #002B49;">Banking Ecosystem</h4>
            <p style="margin:5px 0 0; color: #64748B; font-size: 13px;">Instant access to premium banking & utility services</p>
        </div>
        <button onclick="openTopupModal()" style="background: var(--accent); color: white; border: none; padding: 10px 20px; border-radius: 10px; font-weight: 700; cursor: pointer; display: flex; align-items: center; gap: 8px; box-shadow: 0 4px 12px rgba(255, 92, 0, 0.2);">
            <i data-lucide="plus-circle" style="width: 18px;"></i> Load Wallet
        </button>
    </div>

    @foreach($services as $category => $items)
    <div style="margin-bottom: 35px;">
        <h5 style="font-size: 12px; font-weight: 800; color: #94A3B8; text-transform: uppercase; letter-spacing: 1.5px; margin-bottom: 20px; display: flex; align-items: center; gap: 10px;">
            <span style="width: 40px; height: 1px; background: #E2E8F0;"></span>
            {{ $category }}
            <span style="flex-grow: 1; height: 1px; background: #E2E8F0;"></span>
        </h5>
        <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(140px, 1fr)); gap: 20px;">
            @foreach($items as $srv)
            <div onclick="window.location.href='{{ route('service.access', $srv->slug) }}'" class="service-card" title="Click to open {{ $srv->name }}">
                <div class="service-icon">
                    <i data-lucide="{{ $srv->icon ?? 'box' }}"></i>
                </div>
                <div class="service-name">{{ $srv->name }}</div>
                <div class="service-badge">LIVE</div>
            </div>
            @endforeach
        </div>
    </div>
    @endforeach
</div>

<div style="background: white; border-radius: 24px; padding: 30px; box-shadow: var(--card-shadow); border: 1px solid #F1F5F9;">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 25px;">
        <h4 style="margin: 0; font-size: 18px; font-weight: 800; color: #002B49;">Operational Ledger</h4>
        <a href="#" style="color: var(--accent); text-decoration: none; font-size: 13px; font-weight: 700;">View All History →</a>
    </div>
    <table style="width: 100%; border-collapse: collapse; font-size: 14px;">
        <thead>
            <tr style="text-align: left; border-bottom: 2px solid #F8FAFC; color: #94A3B8;">
                <th style="padding: 15px 0; font-weight: 700; text-transform: uppercase; font-size: 11px;">TXID</th>
                <th style="font-weight: 700; text-transform: uppercase; font-size: 11px;">Service</th>
                <th style="font-weight: 700; text-transform: uppercase; font-size: 11px;">Volume</th>
                <th style="font-weight: 700; text-transform: uppercase; font-size: 11px;">Commission</th>
                <th style="font-weight: 700; text-transform: uppercase; font-size: 11px;">Status</th>
                <th style="font-weight: 700; text-transform: uppercase; font-size: 11px;">Timestamp</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td colspan="6" style="padding: 40px; text-align: center; color: #94A3B8; font-weight: 600;">No transactions recorded today</td>
            </tr>
        </tbody>
    </table>
</div>

@include('retailer.modals.topup')

@endsection

@section('styles')
<style>
    .service-card {
        background: white;
        border: 1px solid #F1F5F9;
        padding: 25px 15px;
        border-radius: 20px;
        text-align: center;
        cursor: pointer;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        position: relative;
        overflow: hidden;
        box-shadow: 0 2px 4px rgba(0,0,0,0.02);
    }
    
    .service-card::before {
        content: '';
        position: absolute;
        top: 0; left: 0; width: 100%; height: 100%;
        background: linear-gradient(135deg, var(--primary), var(--accent));
        opacity: 0;
        transition: opacity 0.3s ease;
        z-index: 1;
    }

    .service-card:hover {
        transform: translateY(-8px);
        box-shadow: 0 15px 30px rgba(0, 43, 73, 0.1);
        border-color: transparent;
    }

    .service-card:hover::before { opacity: 1; }

    .service-icon {
        width: 45px;
        height: 45px;
        background: #F8FAFC;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 15px;
        color: var(--primary);
        position: relative;
        z-index: 2;
        transition: all 0.3s ease;
    }

    .service-card:hover .service-icon {
        background: rgba(255,255,255,0.2);
        color: white;
        transform: scale(1.1);
    }

    .service-name {
        font-size: 13px;
        font-weight: 700;
        color: #1E293B;
        position: relative;
        z-index: 2;
        transition: color 0.3s ease;
    }

    .service-card:hover .service-name { color: white; }

    .service-badge {
        position: absolute;
        top: 10px;
        right: -20px;
        background: #10B981;
        color: white;
        font-size: 8px;
        font-weight: 800;
        padding: 2px 20px;
        transform: rotate(45deg);
        z-index: 3;
        opacity: 0.8;
    }

    .nav-item.active { background: #002B49 !important; box-shadow: 0 8px 16px rgba(0, 43, 73, 0.15) !important; }
</style>

@if(session('show_success_overlay'))
<script>
    document.addEventListener('DOMContentLoaded', function() {
        if (typeof redirectToDashboard === 'function') {
            redirectToDashboard('verified');
        }
    });
</script>
@endif
@endsection
