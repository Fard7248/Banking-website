@extends('layouts.dashboard')

@section('title', 'Failed Transactions')

@section('content')
<div class="content-card" style="background: white; border-radius: 24px; padding: 35px; box-shadow: var(--card-shadow); border: 1px solid #F1F5F9;">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px;">
        <div>
            <h3 style="font-size: 20px; font-weight: 800; color: #EF4444;">Failed Transactions</h3>
            <p style="color: #64748B; font-size: 14px;">Identify and resolve unsuccessful financial attempts</p>
        </div>
        <div style="background: rgba(239, 68, 68, 0.1); color: #EF4444; padding: 10px 20px; border-radius: 40px; font-size: 14px; font-weight: 700;">
            Total Failed: {{ $transactions->total() }}
        </div>
    </div>

    @include('reports.partials.transaction_table', ['transactions' => $transactions])
</div>
@endsection
