@extends('layouts.dashboard')

@section('title', 'Service-wise Report')

@section('content')
<div class="content-card" style="background: white; border-radius: 24px; padding: 35px; box-shadow: var(--card-shadow); border: 1px solid #F1F5F9;">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px;">
        <div>
            <h3 style="font-size: 20px; font-weight: 800; color: #002B49;">Service-wise Report</h3>
            <p style="color: #64748B; font-size: 14px;">Performance breakdown by service type</p>
        </div>
        <form action="{{ route('reports.service_wise') }}" method="GET" style="display: flex; gap: 10px; align-items: center;">
            <select name="service" class="form-control" style="border: 1px solid #E2E8F0; padding: 10px 15px; border-radius: 12px; outline: none;">
                @foreach(['aeps', 'dmt', 'bbps', 'recharge', 'insurance', 'payout'] as $type)
                    <option value="{{ $type }}" {{ $service === $type ? 'selected' : '' }}>{{ strtoupper($type) }}</option>
                @endforeach
            </select>
            <button type="submit" style="background: #002B49; color: white; border: none; padding: 10px 20px; border-radius: 12px; font-weight: 700; cursor: pointer;">Filter</button>
        </form>
    </div>

    @include('reports.partials.transaction_table', ['transactions' => $transactions])
</div>
@endsection
