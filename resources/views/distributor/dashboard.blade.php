@extends('layouts.dashboard')

@section('title', 'Distributor Dashboard')


@section('content')
<div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 25px; margin-bottom: 40px;">
    <!-- Stat Cards -->
    <div class="stat-card" style="background: linear-gradient(135deg, var(--primary), #1e1b4b); color: white; padding: 25px; border-radius: 24px; display: flex; align-items: center; gap: 20px; box-shadow: 0 20px 40px rgba(0, 43, 73, 0.2); position: relative; overflow: hidden; transition: transform 0.3s;">
        <div style="position: absolute; right: -20px; top: -20px; opacity: 0.1; width: 120px; height: 120px; background: white; border-radius: 50%;"></div>
        <div class="icon-box" style="background: rgba(255,255,255,0.2); width: 60px; height: 60px; border-radius: 16px; display: flex; align-items: center; justify-content: center; backdrop-filter: blur(5px);"><i data-lucide="users" style="color: white; width: 28px;"></i></div>
        <div>
            <p style="margin: 0; opacity: 0.8; font-size: 13px; font-weight: 600; text-transform: uppercase; letter-spacing: 1px;">Direct Retailers</p>
            <h2 style="margin: 0; font-size: 28px; font-weight: 800; letter-spacing: -1px;">{{ number_format($retailerCount) }} <span style="font-size: 14px; font-weight: 500; opacity: 0.7;">Acquired</span></h2>
        </div>
    </div>
    
    <div class="stat-card" style="background: white; color: #002B49; padding: 25px; border-radius: 24px; display: flex; align-items: center; gap: 20px; border: 1px solid #F1F5F9; box-shadow: var(--card-shadow); transition: transform 0.3s;">
        <div class="icon-box" style="background: #F0FDF4; width: 60px; height: 60px; border-radius: 16px; display: flex; align-items: center; justify-content: center;"><i data-lucide="wallet" style="color: #10B981; width: 28px;"></i></div>
        <div>
            <p style="margin: 0; color: #64748B; font-size: 13px; font-weight: 600; text-transform: uppercase; letter-spacing: 1px;">Stock Balance</p>
            <h2 style="margin: 0; font-size: 28px; font-weight: 800; letter-spacing: -1px; color: #002B49;">₹{{ number_format($walletBalance, 2) }}</h2>
        </div>
    </div>

    <div class="stat-card" style="background: white; color: #002B49; padding: 25px; border-radius: 24px; display: flex; align-items: center; gap: 20px; border: 1px solid #F1F5F9; box-shadow: var(--card-shadow); transition: transform 0.3s;">
        <div class="icon-box" style="background: #FFF7ED; width: 60px; height: 60px; border-radius: 16px; display: flex; align-items: center; justify-content: center;"><i data-lucide="trending-up" style="color: #F59E0B; width: 28px;"></i></div>
        <div>
            <p style="margin: 0; color: #64748B; font-size: 13px; font-weight: 600; text-transform: uppercase; letter-spacing: 1px;">Total Turnover</p>
            <h2 style="margin: 0; font-size: 28px; font-weight: 800; letter-spacing: -1px; color: #002B49;">₹{{ number_format($totalTurnover, 2) }}</h2>
        </div>
    </div>
</div>

<div style="display: grid; grid-template-columns: 2fr 1fr; gap: 25px; margin-bottom: 50px;">
    <!-- Performance Analytics -->
    <div style="background: white; border-radius: 24px; padding: 30px; box-shadow: var(--card-shadow); border: 1px solid #F1F5F9; display: flex; flex-direction: column;">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px;">
            <div>
                <h4 style="margin: 0; font-size: 20px; font-weight: 800; color: #002B49;">Channel Performance</h4>
                <p style="margin: 5px 0 0; color: #64748B; font-size: 13px; font-weight: 500;">Retailer transaction volume over last 6 months</p>
            </div>
            <div style="display: flex; gap: 10px; align-items: center;">
                <span style="font-size: 12px; font-weight: 700; color: #10B981; background: #DCFCE7; padding: 6px 14px; border-radius: 20px; border: 1px solid rgba(16, 185, 129, 0.1);">Growth Trend</span>
            </div>
        </div>
        <div style="flex-grow: 1; min-height: 280px; position: relative;">
            <canvas id="performanceChart"></canvas>
        </div>
    </div>

    <!-- Quick Distributor Actions -->
    <div style="background: white; border-radius: 24px; padding: 30px; box-shadow: var(--card-shadow); border: 1px solid #F1F5F9;">
        <h4 style="margin: 0 0 25px; font-size: 18px; font-weight: 800; color: #002B49;">Operations Hub</h4>
        <div style="display: flex; flex-direction: column; gap: 12px;">
            <button onclick="openTopupModal()" class="dist-action-btn" style="background: linear-gradient(135deg, #10B981, #059669);">
                <i data-lucide="plus-circle" style="width: 18px;"></i> Purchase Wallet Stock
            </button>
            <button onclick="window.location.href='{{ route('distributor.retailer.create') }}'" class="dist-action-btn" style="background: linear-gradient(135deg, var(--primary), #1e1b4b);">
                <i data-lucide="user-plus" style="width: 18px;"></i> Onboard New Retailer
            </button>
            <button class="dist-action-btn" style="background: linear-gradient(135deg, #6366F1, #4F46E5);">
                <i data-lucide="send" style="width: 18px;"></i> Load Retailer Wallet
            </button>
            <button onclick="openMarginModal()" class="dist-action-btn" style="background: #F8FAFC; border: 1px solid #E2E8F0; color: #64748B; box-shadow: none;">
                <i data-lucide="file-text" style="width: 18px; color: #64748B;"></i> View Margin Slab
            </button>
        </div>

        <div style="margin-top: 30px; padding-top: 25px; border-top: 1px dashed #E2E8F0;">
            <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 15px;">
                <span style="font-size: 13px; font-weight: 700; color: #64748B;">Monthly Target</span>
                <span style="font-size: 13px; font-weight: 800; color: #002B49;">75%</span>
            </div>
            <div style="height: 8px; background: #F1F5F9; border-radius: 10px; overflow: hidden;">
                <div style="width: 75%; height: 100%; background: var(--primary); border-radius: 10px;"></div>
            </div>
        </div>
    </div>
</div>

<!-- Global Services Ecosystem -->
<div style="margin-bottom: 50px;">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px;">
        <h4 style="margin: 0; font-size: 22px; font-weight: 800; color: #002B49; display: flex; align-items: center; gap: 12px;">
            <i data-lucide="layers" style="color: var(--primary);"></i> Central Service Command
        </h4>
        <div style="height: 2px; flex-grow: 1; margin: 0 25px; background: linear-gradient(to right, #F1F5F9, transparent);"></div>
    </div>

    @foreach($services as $category => $items)
    <div style="margin-bottom: 40px;">
        <div style="display: flex; align-items: center; gap: 15px; margin-bottom: 25px;">
            <h5 style="font-size: 13px; font-weight: 800; color: #64748B; text-transform: uppercase; letter-spacing: 1.5px; margin: 0;">{{ $category }}</h5>
            <div style="flex-grow: 1; height: 1px; background: #F1F5F9;"></div>
        </div>
        <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(130px, 1fr)); gap: 20px;">
            @foreach($items as $srv)
            <div onclick="window.location.href='{{ route('service.access', $srv->slug) }}'" class="service-card-premium">
                <div class="icon-circle">
                    <i data-lucide="{{ $srv->icon ?? 'box' }}" style="width: 20px;"></i>
                </div>
                <div class="srv-label">{{ $srv->name }}</div>
                <div class="srv-status-badge">ACTIVE</div>
                
                <div class="hover-overlay"></div>
            </div>
            @endforeach
        </div>
    </div>
    @endforeach
</div>

@include('retailer.modals.topup')

<!-- Premium Margin Slab Modal -->
<div id="marginSlabModal" class="premium-modal-overlay">
    <div class="premium-modal-container">
        <div class="premium-modal-header">
            <div>
                <h3 style="margin: 0; font-size: 22px; font-weight: 800; color: #002B49;">Commission Structure</h3>
                <p style="margin: 5px 0 0; color: #64748B; font-size: 13px;">View your service-wise margin slabs</p>
            </div>
            <button onclick="closeMarginModal()" class="close-modal-btn">
                <i data-lucide="x" style="width: 20px;"></i>
            </button>
        </div>

        <div class="premium-modal-body">
            <div class="slab-search-container">
                <i data-lucide="search" style="width: 18px; color: #94A3B8;"></i>
                <input type="text" id="slabSearch" placeholder="Search service or range..." onkeyup="filterSlabs()">
            </div>

            <div class="slab-grid-scroll">
                @foreach($commissionSlabs as $serviceName => $slabs)
                <div class="service-slab-group" data-service="{{ strtolower($serviceName) }}">
                    <div class="service-slab-header">
                        <i data-lucide="shield-check" style="width: 16px; color: var(--primary);"></i>
                        <span>{{ $serviceName }}</span>
                    </div>
                    <table class="premium-slab-table">
                        <thead>
                            <tr>
                                <th>Range</th>
                                <th>Distributor</th>
                                <th>Retailer</th>
                                <th>Type</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($slabs as $slab)
                            <tr>
                                <td style="font-weight: 700;">₹{{ number_format($slab->min_range) }} - ₹{{ number_format($slab->max_range) }}</td>
                                <td style="color: var(--primary); font-weight: 800;">{{ $slab->distributor_comm }}{{ $slab->comm_type == 'percentage' ? '%' : '' }}</td>
                                <td style="color: #10B981; font-weight: 800;">{{ $slab->retailer_comm }}{{ $slab->comm_type == 'percentage' ? '%' : '' }}</td>
                                <td><span class="slab-type-tag {{ $slab->comm_type }}">{{ strtoupper($slab->comm_type) }}</span></td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                @endforeach
            </div>
        </div>
    </div>
</div>

@endsection

@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    function openMarginModal() {
        document.getElementById('marginSlabModal').classList.add('active');
        document.body.style.overflow = 'hidden';
    }

    function closeMarginModal() {
        document.getElementById('marginSlabModal').classList.remove('active');
        document.body.style.overflow = 'auto';
    }

    function filterSlabs() {
        const input = document.getElementById('slabSearch').value.toLowerCase();
        const groups = document.querySelectorAll('.service-slab-group');
        
        groups.forEach(group => {
            const text = group.innerText.toLowerCase();
            group.style.display = text.includes(input) ? 'block' : 'none';
        });
    }

    document.addEventListener('DOMContentLoaded', function() {
        const ctx = document.getElementById('performanceChart').getContext('2d');
        
        // Gradient for bars
        const gradient = ctx.createLinearGradient(0, 0, 0, 300);
        gradient.addColorStop(0, '#00C6FF');
        gradient.addColorStop(1, '#0072FF');

        new Chart(ctx, {
            type: 'bar',
            data: {
                labels: {!! json_encode($months) !!},
                datasets: [{
                    label: 'Transaction Volume',
                    data: {!! json_encode($volumes) !!},
                    backgroundColor: gradient,
                    borderRadius: 8,
                    maxBarThickness: 35,
                    borderSkipped: false,
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        backgroundColor: '#002B49',
                        padding: 12,
                        titleFont: { size: 14, weight: '800' },
                        bodyFont: { size: 12 },
                        displayColors: false,
                        callbacks: {
                            label: function(context) {
                                return ' ₹' + context.parsed.y.toLocaleString();
                            }
                        }
                    }
                },
                scales: {
                    x: {
                        grid: { display: false },
                        ticks: { 
                            font: { weight: '600', family: 'Inter' },
                            color: '#64748B'
                        }
                    },
                    y: {
                        beginAtZero: true,
                        grid: {
                            color: '#F1F5F9',
                            drawBorder: false
                        },
                        ticks: {
                            font: { weight: '600', family: 'Inter' },
                            color: '#B4BCC7',
                            callback: function(value) {
                                if (value >= 1000) return '₹' + (value/1000) + 'k';
                                return '₹' + value;
                            }
                        }
                    }
                }
            }
        });
    });
</script>
@endsection

@section('styles')
<style>
    .dist-action-btn {
        width: 100%;
        color: white;
        border: none;
        padding: 18px;
        border-radius: 12px;
        font-weight: 700;
        font-size: 14px;
        cursor: pointer;
        display: flex;
        align-items: center;
        gap: 12px;
        transition: all 0.3s;
        box-shadow: 0 4px 10px rgba(0,0,0,0.1);
    }
    .dist-action-btn:hover {
        transform: scale(1.02);
        box-shadow: 0 8px 15px rgba(0,0,0,0.15);
        filter: brightness(1.1);
    }

    .service-card-premium {
        background: white;
        border: 1px solid #F1F5F9;
        padding: 25px 15px;
        border-radius: 24px;
        text-align: center;
        cursor: pointer;
        transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        position: relative;
        overflow: hidden;
        z-index: 1;
    }
    .service-card-premium:hover {
        border-color: var(--primary);
        transform: translateY(-8px);
        box-shadow: 0 15px 30px rgba(0,43,73,0.08);
    }
    
    .hover-overlay {
        position: absolute;
        top: 0; left: 0; width: 100%; height: 100%;
        background: linear-gradient(135deg, rgba(0,198,255,0.05), rgba(0,114,255,0.05));
        opacity: 0;
        transition: opacity 0.3s;
        z-index: -1;
    }
    .service-card-premium:hover .hover-overlay {
        opacity: 1;
    }

    .icon-circle {
        width: 48px;
        height: 48px;
        background: #F8FAFC;
        border-radius: 16px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 15px;
        color: var(--primary);
        transition: all 0.3s;
    }
    .service-card-premium:hover .icon-circle {
        background: var(--primary);
        color: white;
        transform: rotate(5deg);
    }

    .srv-label {
        font-size: 13px;
        font-weight: 800;
        color: #1E293B;
        margin-bottom: 8px;
    }

    .srv-status-badge {
        display: inline-block;
        font-size: 9px;
        font-weight: 800;
        color: #10B981;
        background: #F0FDF4;
        padding: 2px 8px;
        border-radius: 10px;
        letter-spacing: 0.5px;
    }

    .stat-card:hover {
        transform: translateY(-5px);
    }

    /* Premium Modal Styles */
    .premium-modal-overlay {
        position: fixed;
        top: 0; left: 0; width: 100%; height: 100%;
        background: rgba(0, 43, 73, 0.4);
        backdrop-filter: blur(8px);
        display: none;
        align-items: center;
        justify-content: center;
        z-index: 9999;
        opacity: 0;
        transition: opacity 0.3s;
    }
    .premium-modal-overlay.active {
        display: flex;
        opacity: 1;
    }
    .premium-modal-container {
        background: white;
        width: 100%;
        max-width: 700px;
        border-radius: 32px;
        box-shadow: 0 40px 100px rgba(0,0,0,0.2);
        max-height: 90vh;
        display: flex;
        flex-direction: column;
        transform: scale(0.9);
        transition: transform 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275);
    }
    .premium-modal-overlay.active .premium-modal-container {
        transform: scale(1);
    }
    .premium-modal-header {
        padding: 30px;
        border-bottom: 1px solid #F1F5F9;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }
    .close-modal-btn {
        background: #F8FAFC;
        border: none; width: 40px; height: 40px;
        border-radius: 50%; display: flex;
        align-items: center; justify-content: center;
        cursor: pointer; transition: all 0.3s;
    }
    .close-modal-btn:hover {
        background: #FEE2E2; color: #EF4444;
    }
    .premium-modal-body {
        padding: 30px;
        overflow-y: auto;
    }
    .slab-search-container {
        background: #F8FAFC;
        border: 1px solid #E2E8F0;
        border-radius: 16px;
        padding: 12px 20px;
        display: flex;
        align-items: center;
        gap: 12px;
        margin-bottom: 25px;
    }
    .slab-search-container input {
        border: none; background: transparent;
        width: 100%; outline: none;
        font-weight: 600; color: #002B49;
    }
    .slab-grid-scroll {
        display: flex; flex-direction: column; gap: 25px;
    }
    .service-slab-group {
        border: 1px solid #F1F5F9;
        border-radius: 20px;
        padding: 20px;
    }
    .service-slab-header {
        display: flex; align-items: center; gap: 10px;
        font-size: 14px; font-weight: 800; color: #002B49;
        margin-bottom: 15px; text-transform: uppercase; letter-spacing: 0.5px;
    }
    .premium-slab-table {
        width: 100%; border-collapse: collapse;
    }
    .premium-slab-table th {
        text-align: left; font-size: 11px; font-weight: 700;
        color: #94A3B8; padding: 10px; border-bottom: 1px solid #F1F5F9;
        text-transform: uppercase;
    }
    .premium-slab-table td {
        padding: 12px 10px; font-size: 13px; color: #1E293B;
        border-bottom: 1px solid #F8FAFC;
    }
    .slab-type-tag {
        font-size: 9px; font-weight: 800; padding: 4px 8px;
        border-radius: 6px;
    }
    .slab-type-tag.flat { background: #E0E7FF; color: #4338CA; }
    .slab-type-tag.percentage { background: #FEF3C7; color: #92400E; }
</style>
@endsection
