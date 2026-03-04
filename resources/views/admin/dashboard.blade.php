@extends('layouts.dashboard')

@section('content')
<div style="padding: 10px 0;">
    <div style="margin-bottom: 30px;">
        <h1 style="font-size: 28px; font-weight: 800; color: #002B49; margin: 0;">Dashboard</h1>
    </div>

    <!-- Top Summary Cards -->
    <div style="display: grid; grid-template-columns: repeat(4, 1fr); gap: 20px; margin-bottom: 35px;">
        <!-- Card 1: Total Retailers -->
        <div class="summary-card" style="background: linear-gradient(135deg, #6366F1, #818CF8); padding: 25px; border-radius: 12px; color: white; box-shadow: 0 10px 20px rgba(99, 102, 241, 0.2);">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 15px;">
                <div style="display: flex; align-items: center; gap: 10px;">
                    <div style="background: rgba(255,255,255,0.15); width: 32px; height: 32px; border-radius: 8px; display: flex; align-items: center; justify-content: center;">
                        <i data-lucide="users" style="width: 16px;"></i>
                    </div>
                    <span style="font-size: 12px; font-weight: 600; text-transform: uppercase; letter-spacing: 0.5px;">Total Retailers</span>
                </div>
            </div>
            <h2 style="font-size: 32px; font-weight: 800; margin: 0 0 15px;">{{ number_format($stats['total_retailers']) }}</h2>
            <div style="width: 100%; height: 6px; background: rgba(255,255,255,0.2); border-radius: 3px; margin-bottom: 10px; overflow: hidden;">
                <div style="width: 70%; height: 100%; background: white; border-radius: 3px;"></div>
            </div>
            <div style="font-size: 11px; opacity: 0.9; font-weight: 600;">70% Increase in 28 Days</div>
        </div>

        <!-- Card 2: Total Distributors -->
        <div class="summary-card" style="background: linear-gradient(135deg, #8B5CF6, #A78BFA); padding: 25px; border-radius: 12px; color: white; box-shadow: 0 10px 20px rgba(139, 92, 246, 0.2);">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 15px;">
                <div style="display: flex; align-items: center; gap: 10px;">
                    <div style="background: rgba(255,255,255,0.15); width: 32px; height: 32px; border-radius: 8px; display: flex; align-items: center; justify-content: center;">
                        <i data-lucide="user-check" style="width: 16px;"></i>
                    </div>
                    <span style="font-size: 12px; font-weight: 600; text-transform: uppercase; letter-spacing: 0.5px;">Total Districts</span>
                </div>
            </div>
            <h2 style="font-size: 32px; font-weight: 800; margin: 0 0 15px;">{{ number_format($stats['total_distributors']) }}</h2>
            <div style="width: 100%; height: 6px; background: rgba(255,255,255,0.2); border-radius: 3px; margin-bottom: 10px; overflow: hidden;">
                <div style="width: 55%; height: 100%; background: white; border-radius: 3px;"></div>
            </div>
            <div style="font-size: 11px; opacity: 0.9; font-weight: 600;">55% Increase in 28 Days</div>
        </div>

        <!-- Card 3: Pending Activity -->
        <div class="summary-card" style="background: linear-gradient(135deg, #F59E0B, #FBBF24); padding: 25px; border-radius: 12px; color: white; box-shadow: 0 10px 20px rgba(245, 158, 11, 0.2);">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 15px;">
                <div style="display: flex; align-items: center; gap: 10px;">
                    <div style="background: rgba(255,255,255,0.15); width: 32px; height: 32px; border-radius: 8px; display: flex; align-items: center; justify-content: center;">
                        <i data-lucide="clock" style="width: 16px;"></i>
                    </div>
                    <span style="font-size: 12px; font-weight: 600; text-transform: uppercase; letter-spacing: 0.5px;">Pending Requests</span>
                </div>
            </div>
            <h2 style="font-size: 32px; font-weight: 800; margin: 0 0 15px;">{{ number_format($stats['pending_requests']) }}</h2>
            <div style="width: 100%; height: 6px; background: rgba(255,255,255,0.2); border-radius: 3px; margin-bottom: 10px; overflow: hidden;">
                <div style="width: 40%; height: 100%; background: white; border-radius: 3px;"></div>
            </div>
            <div style="font-size: 11px; opacity: 0.9; font-weight: 600;">Awaiting Admin Review</div>
        </div>

        <!-- Card 4: Company Revenue -->
        <div class="summary-card" style="background: linear-gradient(135deg, #10B981, #34D399); padding: 25px; border-radius: 12px; color: white; box-shadow: 0 10px 20px rgba(16, 185, 129, 0.2);">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 15px;">
                <div style="display: flex; align-items: center; gap: 10px;">
                    <div style="background: rgba(255,255,255,0.15); width: 32px; height: 32px; border-radius: 8px; display: flex; align-items: center; justify-content: center;">
                        <i data-lucide="trending-up" style="width: 16px;"></i>
                    </div>
                    <span style="font-size: 12px; font-weight: 600; text-transform: uppercase; letter-spacing: 0.5px;">Company Revenue</span>
                </div>
            </div>
            <h2 style="font-size: 32px; font-weight: 800; margin: 0 0 15px;">₹{{ number_format($stats['company_revenue'], 0) }}</h2>
            <div style="width: 100%; height: 6px; background: rgba(255,255,255,0.2); border-radius: 3px; margin-bottom: 10px; overflow: hidden;">
                <div style="width: 65%; height: 100%; background: white; border-radius: 3px;"></div>
            </div>
            <div style="font-size: 11px; opacity: 0.9; font-weight: 600;">65% Growth this month</div>
        </div>
    </div>

    <!-- Second Row: Charts -->
    <div style="display: grid; grid-template-columns: 2fr 1fr; gap: 30px; margin-bottom: 35px;">
        <!-- Earning History -->
        <div style="background: white; border-radius: 25px; padding: 30px; box-shadow: 0 10px 30px rgba(0,0,0,0.03);">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px;">
                <h3 style="margin: 0; font-size: 18px; font-weight: 800; color: #002B49;">Business Growth</h3>
                <div style="display: flex; gap: 15px; font-size: 12px; font-weight: 700;">
                    <div style="display: flex; align-items: center; gap: 6px; color: #6366F1;">
                        <div style="width: 12px; height: 6px; border-radius: 3px; background: #6366F1;"></div> Success
                    </div>
                    <div style="display: flex; align-items: center; gap: 6px; color: #10B981;">
                        <div style="width: 12px; height: 6px; border-radius: 3px; background: #10B981;"></div> Revenue
                    </div>
                </div>
            </div>
            <canvas id="earningHistoryChart" style="max-height: 350px;"></canvas>
        </div>

        <!-- Sale Donut -->
        <div style="background: white; border-radius: 25px; padding: 30px; box-shadow: 0 10px 30px rgba(0,0,0,0.03); display: flex; flex-direction: column;">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
                <h3 style="margin: 0; font-size: 18px; font-weight: 800; color: #002B49;">Monthly Target</h3>
                <i data-lucide="more-vertical" style="width: 20px; color: #94A3B8; cursor: pointer;"></i>
            </div>
            
            <div style="position: relative; margin: 20px auto; width: 200px; height: 200px;">
                <canvas id="saleChart"></canvas>
                <div style="position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%); text-align: center;">
                    <div style="font-size: 24px; font-weight: 800; color: #002B49;">₹{{ number_format($saleStats['total_sale'] / 1000, 1) }}k</div>
                    <div style="font-size: 11px; color: #94A3B8; font-weight: 600;">Monthly Sale</div>
                </div>
            </div>

            <div style="margin-top: auto; display: flex; flex-direction: column; gap: 20px;">
                <div style="display: flex; flex-direction: column; gap: 8px;">
                    <div style="display: flex; justify-content: space-between; align-items: center;">
                        <span style="font-size: 13px; color: #64748B; font-weight: 600;">Current Month</span>
                        <div style="display: flex; align-items: center; gap: 8px;">
                            <span style="font-size: 14px; color: #002B49; font-weight: 800;">₹{{ number_format($saleStats['current_week'] / 1000, 1) }}k</span>
                            <span style="font-size: 11px; color: #10B981; font-weight: 800; background: #DCFCE7; padding: 2px 8px; border-radius: 6px;">+0.4%</span>
                        </div>
                    </div>
                </div>
                <div style="display: flex; flex-direction: column; gap: 8px;">
                    <div style="display: flex; justify-content: space-between; align-items: center;">
                        <span style="font-size: 13px; color: #64748B; font-weight: 600;">Last Month</span>
                        <div style="display: flex; align-items: center; gap: 8px;">
                            <span style="font-size: 14px; color: #002B49; font-weight: 800;">₹{{ number_format($saleStats['last_week'] / 1000, 1) }}k</span>
                            <span style="font-size: 11px; color: #10B981; font-weight: 800; background: #DCFCE7; padding: 2px 8px; border-radius: 6px;">+0.4%</span>
                        </div>
                    </div>
                </div>
                <div style="display: flex; flex-direction: column; gap: 8px;">
                    <div style="display: flex; justify-content: space-between; align-items: center;">
                        <span style="font-size: 13px; color: #64748B; font-weight: 600;">Total Sale</span>
                        <div style="display: flex; align-items: center; gap: 8px;">
                            <span style="font-size: 14px; color: #002B49; font-weight: 800;">{{ number_format($saleStats['this_month'] / 1000, 1) }}k</span>
                            <span style="font-size: 11px; color: #EF4444; font-weight: 800; background: #FEE2E2; padding: 2px 8px; border-radius: 6px;">-0.3%</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Third Row -->
    <div style="display: grid; grid-template-columns: 1fr 1fr 2fr; gap: 30px; margin-bottom: 35px;">
        <!-- Commission Payouts -->
        <div style="background: white; border-radius: 25px; padding: 30px; box-shadow: 0 10px 30px rgba(0,0,0,0.03); text-align: center;">
            <div style="text-align: left; margin-bottom: 25px;">
                <div style="font-size: 14px; font-weight: 700; color: #64748B; margin-bottom: 5px;">Total Payouts</div>
                <div style="font-size: 28px; font-weight: 800; color: #002B49;">₹{{ number_format($stats['total_commission_paid'], 0) }}</div>
            </div>
            <div style="position: relative; width: 160px; height: 160px; margin: 0 auto;">
                <canvas id="incomeMeter"></canvas>
                <div style="position: absolute; top: 55%; left: 50%; transform: translate(-50%, -50%); font-size: 22px; font-weight: 800; color: #10B981;">+75%</div>
            </div>
        </div>

        <!-- Wallet Balance -->
        <div style="background: white; border-radius: 25px; padding: 30px; box-shadow: 0 10px 30px rgba(0,0,0,0.03); text-align: center;">
            <div style="text-align: left; margin-bottom: 25px;">
                <div style="font-size: 14px; font-weight: 700; color: #64748B; margin-bottom: 5px;">User Float</div>
                <div style="font-size: 28px; font-weight: 800; color: #002B49;">₹{{ number_format($stats['total_wallet_balance'], 0) }}</div>
            </div>
            <div style="position: relative; width: 160px; height: 160px; margin: 0 auto;">
                <canvas id="withdrawMeter"></canvas>
                <div style="position: absolute; top: 55%; left: 50%; transform: translate(-50%, -50%); font-size: 22px; font-weight: 800; color: #EF4444;">+56%</div>
            </div>
        </div>

        <!-- Working Activity Area Chart -->
        <div style="background: white; border-radius: 25px; padding: 30px; box-shadow: 0 10px 30px rgba(0,0,0,0.03);">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
                <h3 style="margin: 0; font-size: 18px; font-weight: 800; color: #002B49;">Working activity</h3>
                <div style="display: flex; align-items: center; gap: 8px; background: #F8FAFC; padding: 6px 15px; border-radius: 10px; border: 1px solid #E2E8F0; font-size: 12px; font-weight: 700; color: #64748B; cursor: pointer;">
                    Last Week <i data-lucide="chevron-down" style="width: 14px;"></i>
                </div>
            </div>
            <canvas id="activityChart" style="max-height: 220px;"></canvas>
        </div>
    </div>

    <!-- Final Row -->
    <div style="display: grid; grid-template-columns: 2fr 1fr; gap: 30px;">
        <!-- New Distributors -->
        <div style="background: white; border-radius: 25px; padding: 30px; box-shadow: 0 10px 30px rgba(0,0,0,0.03);">
            <h3 style="margin: 0 0 25px; font-size: 18px; font-weight: 800; color: #002B49;">Recent Partners</h3>
            <table style="width: 100%; border-collapse: collapse;">
                <thead>
                    <tr style="text-align: left; border-bottom: 1px solid #F1F5F9;">
                        <th style="padding: 15px 10px; font-size: 11px; color: #94A3B8; text-transform: uppercase; font-weight: 700;">No</th>
                        <th style="padding: 15px 10px; font-size: 11px; color: #94A3B8; text-transform: uppercase; font-weight: 700;">Name</th>
                        <th style="padding: 15px 10px; font-size: 11px; color: #94A3B8; text-transform: uppercase; font-weight: 700;">Role</th>
                        <th style="padding: 15px 10px; font-size: 11px; color: #94A3B8; text-transform: uppercase; font-weight: 700;">Joining Date</th>
                        <th style="padding: 15px 10px; font-size: 11px; color: #94A3B8; text-transform: uppercase; font-weight: 700;">Status</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($distributors->take(5) as $index => $dist)
                    <tr style="border-bottom: 1px solid #F8FAFC;">
                        <td style="padding: 20px 10px; font-weight: 700; color: #64748B; font-size: 14px;">{{ str_pad($index + 1, 2, '0', STR_PAD_LEFT) }}</td>
                        <td style="padding: 20px 10px;">
                            <div style="font-weight: 800; color: #002B49; font-size: 14px;">{{ $dist['name'] }}</div>
                        </td>
                        <td style="padding: 20px 10px; font-weight: 600; color: #64748B; font-size: 14px;">Distributor</td>
                        <td style="padding: 20px 10px; font-weight: 700; color: #002B49; font-size: 14px;">{{ $dist['created_at'] ? date('d M Y', strtotime($dist['created_at'])) : '02 Mar 2026' }}</td>
                        <td style="padding: 20px 10px;">
                            <span style="font-size: 11px; font-weight: 800; background: #DCFCE7; color: #10B981; padding: 6px 12px; border-radius: 8px;">{{ strtoupper($dist['status']) }}</span>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <!-- Recent Activity / Queries -->
        <div style="background: white; border-radius: 25px; padding: 30px; box-shadow: 0 10px 30px rgba(0,0,0,0.03);">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 25px;">
                <h3 style="margin: 0; font-size: 18px; font-weight: 800; color: #002B49;">System Inquiries</h3>
                <i data-lucide="more-vertical" style="width: 20px; color: #94A3B8; cursor: pointer;"></i>
            </div>
            <div style="display: flex; flex-direction: column; gap: 20px;">
                @php
                    $queries = [
                        ['title' => 'KYC Verification Pending', 'user' => 'Rajesh Kumar', 'time' => '2 mins ago', 'color' => '#6366F1'],
                        ['title' => 'Payout Failure Report', 'user' => 'Suman Traders', 'time' => '15 mins ago', 'color' => '#EF4444'],
                        ['title' => 'New Distributor Inquiry', 'user' => 'Amit Sharma', 'time' => '1 hour ago', 'color' => '#F59E0B'],
                    ];
                @endphp
                @foreach($queries as $q)
                <div style="display: flex; justify-content: space-between; align-items: center;">
                    <div style="display: flex; gap: 15px; align-items: center;">
                        <div style="width: 45px; height: 45px; border-radius: 12px; background: #F1F5F9; display: flex; align-items: center; justify-content: center; overflow: hidden;">
                            <img src="https://ui-avatars.com/api/?name={{ urlencode($q['user']) }}&background={{ str_replace('#', '', $q['color']) }}&color=fff" style="width: 100%; height: 100%; object-fit: cover;">
                        </div>
                        <div>
                            <div style="font-weight: 800; color: #002B49; font-size: 14px;">{{ $q['title'] }}</div>
                            <div style="font-size: 12px; color: #94A3B8; font-weight: 600;">{{ $q['time'] }}</div>
                        </div>
                    </div>
                    <button style="border: none; background: #002B49; color: white; padding: 8px 18px; border-radius: 10px; font-size: 12px; font-weight: 700; cursor: pointer;">View</button>
                </div>
                @endforeach
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    // Lucide Icons
    lucide.createIcons();

    // Earning History Chart
    const ctxHistory = document.getElementById('earningHistoryChart');
    new Chart(ctxHistory, {
        type: 'bar',
        data: {
            labels: @json($earnings->pluck('month')),
            datasets: [
                {
                    label: 'Success Txns',
                    data: @json($earnings->pluck('count')),
                    backgroundColor: '#4F46E5',
                    borderRadius: 20,
                    barThickness: 8,
                    maxBarThickness: 10,
                },
                {
                    label: 'Revenue',
                    data: @json($earnings->pluck('total')->map(fn($v) => $v / 100)),
                    backgroundColor: '#10B981',
                    borderRadius: 20,
                    barThickness: 8,
                    maxBarThickness: 10,
                }
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: { 
                legend: { display: false },
                tooltip: { 
                    backgroundColor: '#002B49',
                    titleFont: { size: 14, weight: 'bold' },
                    bodyFont: { size: 13 },
                    padding: 12,
                    displayColors: false,
                    borderRadius: 10
                }
            },
            scales: {
                y: { 
                    grid: { color: '#F1F5F9', drawBorder: false }, 
                    ticks: { color: '#94A3B8', font: { size: 11, weight: '600' } } 
                },
                x: { 
                    grid: { display: false }, 
                    ticks: { color: '#94A3B8', font: { size: 11, weight: '600' } } 
                }
            }
        }
    });

    // Sale Donut Chart
    const ctxSale = document.getElementById('saleChart');
    new Chart(ctxSale, {
        type: 'doughnut',
        data: {
            datasets: [{
                data: [65, 20, 15],
                backgroundColor: ['#4F46E5', '#10B981', '#F59E0B'],
                borderWidth: 0,
                cutout: '85%',
                borderRadius: 10,
            }]
        },
        options: { responsive: true, maintainAspectRatio: false, plugins: { legend: { display: false } } }
    });

    // Income semi-circle
    const ctxIncome = document.getElementById('incomeMeter');
    new Chart(ctxIncome, {
        type: 'doughnut',
        data: {
            datasets: [{
                data: [75, 25],
                backgroundColor: ['#10B981', '#F1F5F9'],
                borderWidth: 0,
                circumference: 220,
                rotation: 250,
                cutout: '88%',
                borderRadius: 20,
            }]
        },
        options: { responsive: true, maintainAspectRatio: false, plugins: { legend: { display: false } } }
    });

    // Withdraw semi-circle
    const ctxWithdraw = document.getElementById('withdrawMeter');
    new Chart(ctxWithdraw, {
        type: 'doughnut',
        data: {
            datasets: [{
                data: [56, 44],
                backgroundColor: ['#EF4444', '#F1F5F9'],
                borderWidth: 0,
                circumference: 220,
                rotation: 250,
                cutout: '88%',
                borderRadius: 20,
            }]
        },
        options: { responsive: true, maintainAspectRatio: false, plugins: { legend: { display: false } } }
    });

    // Activity Area Chart
    const ctxActivity = document.getElementById('activityChart');
    new Chart(ctxActivity, {
        type: 'line',
        data: {
            labels: @json($activity->pluck('day')),
            datasets: [{
                data: @json($activity->pluck('total')),
                borderColor: '#4F46E5',
                backgroundColor: (context) => {
                    const chart = context.chart;
                    const {ctx, chartArea} = chart;
                    if (!chartArea) return null;
                    const gradient = ctx.createLinearGradient(0, chartArea.top, 0, chartArea.bottom);
                    gradient.addColorStop(0, 'rgba(79, 70, 229, 0.2)');
                    gradient.addColorStop(1, 'rgba(79, 70, 229, 0)');
                    return gradient;
                },
                fill: true,
                tension: 0.5,
                borderWidth: 4,
                pointRadius: 6,
                pointBackgroundColor: '#fff',
                pointBorderColor: '#4F46E5',
                pointBorderWidth: 3,
                pointHoverRadius: 8,
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: { legend: { display: false } },
            scales: {
                x: { grid: { color: '#F1F5F9' }, ticks: { color: '#94A3B8', font: { weight: '600' } } },
                y: { grid: { color: '#F1F5F9' }, ticks: { color: '#94A3B8', font: { weight: '600' } } }
            }
        }
    });
</script>

<style>
    .summary-card {
        transition: transform 0.3s ease;
        cursor: pointer;
    }
    .summary-card:hover { transform: translateY(-10px); }
</style>
@endsection

