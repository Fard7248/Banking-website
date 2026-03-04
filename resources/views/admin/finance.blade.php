@extends('layouts.dashboard')

@section('content')
@if(session('success'))
    <div style="background:#D1FAE5;border:1px solid #A7F3D0;color:#065F46;padding:15px 20px;border-radius:12px;margin-bottom:20px;font-weight:600;font-size:14px;">
        ✅ {{ session('success') }}
    </div>
@endif

<div class="page-header" style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px;">
    <div>
        <h1 style="font-size: 28px; font-weight: 800; color: #002B49;">Wallet & Finance</h1>
        <p style="color: #64748B; font-weight: 500; font-size: 14px;">Manage liquidity, margins, and transaction ledgers</p>
    </div>
    <div style="display: flex; gap: 15px;">
        <a href="{{ route('admin.finance.export') }}" style="background: white; color: #64748B; border: 1px solid #E2E8F0; padding: 12px 20px; border-radius: 12px; font-weight: 700; display: flex; align-items: center; gap: 10px; cursor: pointer; box-shadow: var(--card-shadow); text-decoration: none;">
            <i data-lucide="download" style="width: 18px;"></i>
            Export Ledger
        </a>
        <button onclick="openCreditModal()" style="background: #002B49; color: white; border: none; padding: 12px 25px; border-radius: 12px; font-weight: 700; display: flex; align-items: center; gap: 10px; cursor: pointer; box-shadow: 0 10px 20px rgba(0,43,73,0.1);">
            <i data-lucide="plus-circle" style="width: 18px;"></i>
            Manual Credit
        </button>
    </div>
</div>

<div class="content-card" style="background: white; border-radius: 24px; padding: 0; box-shadow: var(--card-shadow); overflow: hidden;">
    <div style="padding: 25px 30px; border-bottom: 1px solid #F1F5F9; display: flex; justify-content: space-between; align-items: center;">
        <h3 style="font-size: 18px; font-weight: 700; color: #002B49;">Transaction Ledger</h3>
        <div style="display: flex; gap: 15px; align-items: center;">
             <form action="{{ route('admin.finance') }}" method="GET" style="display: flex; gap: 10px;">
                <div style="position: relative;">
                    <i data-lucide="search" style="position: absolute; left: 12px; top: 50%; transform: translateY(-50%); width: 16px; color: #94A3B8;"></i>
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Search TXID, User or Mobile..." 
                           style="background: #F8FAFC; border: 1px solid #E2E8F0; padding: 8px 15px 8px 38px; border-radius: 10px; font-size: 13px; outline: none; width: 250px;">
                </div>
                <button type="submit" style="background: #002B49; color: white; border: none; padding: 8px 15px; border-radius: 10px; font-size: 13px; font-weight: 600; cursor: pointer;">Search</button>
                @if(request('search'))
                    <a href="{{ route('admin.finance') }}" style="background: #F1F5F9; color: #64748B; padding: 8px 15px; border-radius: 10px; font-size: 13px; font-weight: 600; text-decoration: none;">Clear</a>
                @endif
             </form>
             <button style="background: #F1F5F9; border: none; padding: 8px 15px; border-radius: 10px; font-size: 13px; font-weight: 600; color: #64748B; cursor: pointer;">Filter <i data-lucide="chevron-down" style="width: 14px; vertical-align: middle;"></i></button>
        </div>
    </div>

    <table style="width: 100%; border-collapse: collapse;">
        <thead>
            <tr style="background: #F8FAFC; text-align: left;">
                <th style="padding: 15px 30px; color: #94A3B8; font-size: 12px; font-weight: 700; text-transform: uppercase;">Transaction ID</th>
                <th style="padding: 15px 0; color: #94A3B8; font-size: 12px; font-weight: 700; text-transform: uppercase;">User / Partner</th>
                <th style="padding: 15px 0; color: #94A3B8; font-size: 12px; font-weight: 700; text-transform: uppercase;">Amount</th>
                <th style="padding: 15px 0; color: #94A3B8; font-size: 12px; font-weight: 700; text-transform: uppercase;">Balance After</th>
                <th style="padding: 15px 0; color: #94A3B8; font-size: 12px; font-weight: 700; text-transform: uppercase;">Status</th>
                <th style="padding: 15px 30px; color: #94A3B8; font-size: 12px; font-weight: 700; text-transform: uppercase; text-align: right;">Date</th>
            </tr>
        </thead>
        <tbody>
            @forelse($transactions as $txn)
            <tr style="border-bottom: 1px solid #F1F5F9; transition: background 0.2s;" onmouseover="this.style.background='#F8FAFC'" onmouseout="this.style.background='white'">
                <td style="padding: 20px 30px;">
                    <div style="font-family: 'Courier New', Courier, monospace; font-weight: 700; color: #002B49; font-size: 14px;">#{{ $txn->txid }}</div>
                    <div style="font-size: 11px; color: #2563EB; font-weight: 700; text-transform: uppercase; margin-top: 4px;">{{ $txn->service_type ?? 'GENERAL' }}</div>
                </td>
                <td style="padding: 20px 0;">
                    <div style="font-weight: 700; color: #002B49; font-size: 14px;">{{ $txn->user->name }}</div>
                    <div style="font-size: 11px; color: #64748B; font-weight: 600; margin-top: 2px;">{{ $txn->user->phone }}</div>
                    <div style="font-size: 10px; color: #94A3B8; font-weight: 600; margin-top: 2px;">{{ $txn->description }}</div>
                </td>
                <td style="padding: 20px 0;">
                    <div style="font-weight: 800; font-size: 15px; color: {{ $txn->type === 'credit' ? '#10B981' : '#EF4444' }}">
                        {{ $txn->type === 'credit' ? '+' : '-' }}₹{{ number_format($txn->amount, 2) }}
                    </div>
                </td>
                <td style="padding: 20px 0; color: #64748B; font-weight: 600; font-size: 14px;">
                    ₹{{ number_format($txn->after_balance, 2) }}
                </td>
                <td style="padding: 20px 0;">
                    @php
                        $statusColor = match($txn->status) {
                            'success' => ['bg' => '#DCFCE7', 'text' => '#166534'],
                            'failed'  => ['bg' => '#FEE2E2', 'text' => '#991B1B'],
                            'pending' => ['bg' => '#FEF3C7', 'text' => '#92400E'],
                            default   => ['bg' => '#F1F5F9', 'text' => '#64748B'],
                        };
                    @endphp
                    <span style="background: {{ $statusColor['bg'] }}; color: {{ $statusColor['text'] }}; padding: 5px 12px; border-radius: 20px; font-size: 11px; font-weight: 700; text-transform: uppercase;">
                        {{ $txn->status ?? 'Success' }}
                    </span>
                </td>
                <td style="padding: 20px 30px; text-align: right; color: #94A3B8; font-size: 13px; font-weight: 600;">
                    {{ $txn->created_at->format('d M, Y • H:i') }}
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="6" style="padding: 60px; text-align: center;">
                    <div style="opacity: 0.1; margin-bottom: 20px;"><i data-lucide="receipt" style="width: 64px; height: 64px;"></i></div>
                    <div style="color: #94A3B8; font-weight: 700;">No transactions found</div>
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
    <div style="padding: 20px 30px; background: #F8FAFC; border-top: 1px solid #F1F5F9;">
        {{ $transactions->appends(request()->query())->links() }}
    </div>
</div>

<!-- Manual Credit Modal -->
<div id="creditModal" style="display: none; position: fixed; z-index: 1000; left: 0; top: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); backdrop-filter: blur(5px);">
    <div style="background: white; margin: 5% auto; padding: 40px; border-radius: 24px; width: 500px; box-shadow: 0 25px 50px rgba(0,0,0,0.2);">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 25px;">
            <h2 style="font-size: 24px; font-weight: 800; color: #002B49;">Manual Credit</h2>
            <button onclick="closeModal()" style="background: none; border: none; cursor: pointer; color: #94A3B8;"><i data-lucide="x"></i></button>
        </div>
        <form action="{{ route('admin.finance.credit') }}" method="POST">
            @csrf
            <div style="margin-bottom: 25px; position: relative;" id="partnerSelectionContainer">
                <label style="display: block; font-size: 13px; font-weight: 700; color: #002B49; margin-bottom: 10px;">Select Partner</label>
                
                <!-- Searchable Display -->
                <div onclick="toggleDropdown()" style="display: flex; align-items: center; justify-content: space-between; background: #F8FAFC; border: 2px solid #E2E8F0; padding: 12px 20px; border-radius: 16px; cursor: pointer; transition: all 0.3s ease;" id="dropdownTrigger">
                    <span id="selectedPartnerLabel" style="font-size: 15px; color: #64748B; font-weight: 600;">Choose a user...</span>
                    <i data-lucide="chevron-down" style="width: 18px; color: #94A3B8;"></i>
                </div>

                <!-- Hidden Input for Form Submission -->
                <input type="hidden" name="user_id" id="selectedUserId" required>

                <!-- Integrated Search & List -->
                <div id="partnerDropdownMenu" style="display: none; position: absolute; top: 100%; left: 0; width: 100%; background: white; border-radius: 16px; box-shadow: 0 20px 40px rgba(0,43,73,0.15); border: 1px solid #E2E8F0; z-index: 1010; margin-top: 10px; overflow: hidden; animation: slideUp 0.3s ease;">
                    <div style="padding: 15px; border-bottom: 1px solid #F1F5F9; background: #F8FAFC;">
                        <div style="position: relative;">
                            <i data-lucide="search" style="position: absolute; left: 12px; top: 50%; transform: translateY(-50%); width: 16px; color: #94A3B8;"></i>
                            <input type="text" id="partnerSearch" placeholder="Type name or number..." 
                                   style="width: 100%; border: 1px solid #E2E8F0; padding: 10px 15px 10px 38px; border-radius: 10px; font-size: 14px; outline: none; font-weight: 500;"
                                   onkeyup="filterDropdown()" autocomplete="off">
                        </div>
                    </div>
                    <div id="partnerList" style="max-height: 250px; overflow-y: auto; padding: 5px;">
                        @foreach($users as $user)
                        <div class="partner-option" 
                             onclick="selectPartner('{{ $user->id }}', '{{ $user->name }} ({{ $user->phone }})')"
                             data-search="{{ strtolower($user->name . ' ' . $user->phone) }}"
                             style="padding: 12px 15px; border-radius: 10px; cursor: pointer; transition: background 0.2s; display: flex; flex-direction: column; gap: 2px;">
                            <span style="font-weight: 700; color: #002B49; font-size: 14px;">{{ $user->name }}</span>
                            <span style="font-size: 11px; color: #64748B; font-weight: 600;">{{ $user->phone }}</span>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>

            <style>
                .partner-option:hover { background: #F1F5F9; }
                @keyframes slideUp { from { opacity: 0; transform: translateY(10px); } to { opacity: 1; transform: translateY(0); } }
            </style>
            <div style="margin-bottom: 20px;">
                <label style="display: block; font-size: 13px; font-weight: 700; color: #002B49; margin-bottom: 8px;">Amount (₹)</label>
                <input type="number" name="amount" min="1" step="0.01" style="width: 100%; background: #F8FAFC; border: 1px solid #E2E8F0; padding: 12px 15px; border-radius: 12px; font-size: 14px; outline: none;" placeholder="0.00" required>
            </div>
            <div style="margin-bottom: 25px;">
                <label style="display: block; font-size: 13px; font-weight: 700; color: #002B49; margin-bottom: 8px;">Reason / Description</label>
                <textarea name="description" style="width: 100%; background: #F8FAFC; border: 1px solid #E2E8F0; padding: 12px 15px; border-radius: 12px; font-size: 14px; outline: none; height: 100px;" placeholder="Reason for manual credit..." required></textarea>
            </div>
            <button type="submit" style="width: 100%; background: #002B49; color: white; border: none; padding: 15px; border-radius: 12px; font-weight: 700; font-size: 16px; cursor: pointer; box-shadow: 0 10px 20px rgba(0,43,73,0.1);">Add Credit to Wallet</button>
        </form>
    </div>
</div>

<script>
    function openCreditModal() {
        document.getElementById('creditModal').style.display = 'block';
    }
    function closeModal() {
        document.getElementById('creditModal').style.display = 'none';
    }
    window.onclick = function(event) {
        if (event.target == document.getElementById('creditModal')) {
            closeModal();
        }
    }
    function toggleDropdown() {
        const menu = document.getElementById('partnerDropdownMenu');
        const trigger = document.getElementById('dropdownTrigger');
        if (menu.style.display === 'block') {
            menu.style.display = 'none';
            trigger.style.borderColor = '#E2E8F0';
        } else {
            menu.style.display = 'block';
            trigger.style.borderColor = '#002B49';
            document.getElementById('partnerSearch').focus();
        }
    }

    function filterDropdown() {
        const query = document.getElementById('partnerSearch').value.toLowerCase();
        const options = document.querySelectorAll('.partner-option');
        options.forEach(opt => {
            const searchData = opt.getAttribute('data-search');
            if (searchData.includes(query)) {
                opt.style.display = 'flex';
            } else {
                opt.style.display = 'none';
            }
        });
    }

    function selectPartner(id, label) {
        document.getElementById('selectedUserId').value = id;
        document.getElementById('selectedPartnerLabel').textContent = label;
        document.getElementById('selectedPartnerLabel').style.color = '#002B49';
        toggleDropdown();
    }

    // Close dropdown when clicking outside
    document.addEventListener('click', function(e) {
        const container = document.getElementById('partnerSelectionContainer');
        const menu = document.getElementById('partnerDropdownMenu');
        if (container && !container.contains(e.target)) {
            menu.style.display = 'none';
            document.getElementById('dropdownTrigger').style.borderColor = '#E2E8F0';
        }
    });
</script>
@endsection
