@extends('layouts.dashboard')

@section('content')
<div style="margin-bottom: 30px;">
    <h1 style="font-size: 28px; font-weight: 800; color: #002B49; margin: 0;">Commission Settings</h1>
    <p style="color: #64748B; font-weight: 500;">Configure service-wise margins for Retailers and Distributors</p>
</div>

<div style="background: white; border-radius: 24px; padding: 30px; box-shadow: var(--card-shadow); border: 1px solid #F1F5F9;">
    <div style="overflow-x: auto;">
        <table style="width: 100%; border-collapse: separate; border-spacing: 0 15px;">
            <thead>
                <tr style="text-align: left; color: #94A3B8; font-size: 11px; text-transform: uppercase; letter-spacing: 1px;">
                    <th style="padding-left: 15px;">Service Name</th>
                    <th>Range (Min - Max)</th>
                    <th>Type</th>
                    <th>Retailer Comm.</th>
                    <th>Distributor Comm.</th>
                    <th style="text-align: right; padding-right: 15px;">Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($slabs as $slab)
                <tr style="background: #F8FAFC; border-radius: 12px;">
                    <form action="{{ route('admin.monitor.settings.commissions.update') }}" method="POST">
                        @csrf
                        <input type="hidden" name="id" value="{{ $slab->id }}">
                        <td style="padding: 15px; border-radius: 12px 0 0 12px; font-weight: 700; color: #002B49;">{{ strtoupper($slab->service_name) }}</td>
                        <td style="font-weight: 600; color: #64748B;">{{ number_format($slab->min_range) }} - {{ number_format($slab->max_range) }}</td>
                        <td>
                            <span style="font-size: 10px; font-weight: 800; padding: 4px 8px; border-radius: 6px; background: {{ $slab->comm_type === 'percentage' ? '#E0E7FF; color: #4338CA;' : '#FEF3C7; color: #92400E;' }}">
                                {{ strtoupper($slab->comm_type) }}
                            </span>
                        </td>
                        <td>
                            <input type="number" step="0.01" name="retailer_comm" value="{{ $slab->retailer_comm }}" style="width: 80px; padding: 8px; border: 1px solid #E2E8F0; border-radius: 8px; font-weight: 700; color: #002B49;">
                        </td>
                        <td>
                            <input type="number" step="0.01" name="distributor_comm" value="{{ $slab->distributor_comm }}" style="width: 80px; padding: 8px; border: 1px solid #E2E8F0; border-radius: 8px; font-weight: 700; color: #002B49;">
                        </td>
                        <td style="text-align: right; padding-right: 15px; border-radius: 0 12px 12px 0;">
                            <button type="submit" class="icon-btn-premium" style="background: #002B49; color: white; border: none; width: 32px; height: 32px; display: inline-flex;">
                                <i data-lucide="save" style="width: 14px;"></i>
                            </button>
                        </td>
                    </form>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

<style>
    .icon-btn-premium {
        border-radius: 8px;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        transition: all 0.3s;
    }
    .icon-btn-premium:hover { transform: translateY(-2px); box-shadow: 0 5px 10px rgba(0,0,0,0.15); }
</style>
@endsection
