@extends('layouts.dashboard', ['title' => 'Service Switchboard'])

@section('content')
<div class="animate-up">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px;">
        <div>
            <h1 style="font-size: 28px; font-weight: 800; margin: 0;">Service Switchboard</h1>
            <p style="color: #64748b; margin: 5px 0 0 0;">Global toggle for all banking and utility features</p>
        </div>
        <div style="background: #fee2e2; color: #b91c1c; padding: 10px 20px; border-radius: 12px; font-size: 14px; font-weight: 700; border: 1px solid #fecaca;">
            <i data-lucide="alert-triangle" style="width: 18px; vertical-align: middle; margin-right: 8px;"></i> Emergency Shutdown
        </div>
    </div>

    @foreach($services as $category => $items)
    <div class="glass" style="padding: 30px; border-radius: 24px; margin-bottom: 30px;">
        <h3 style="margin: 0 0 20px 0; font-size: 18px; font-weight: 700; color: var(--primary);">{{ $category }} Services</h3>
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 20px;">
            @foreach($items as $service)
            <div style="display: flex; justify-content: space-between; align-items: center; padding: 20px; background: #f8fafc; border-radius: 15px; border: 1px solid #e2e8f0;">
                <div>
                    <div style="font-weight: 700; font-size: 15px;">{{ $service->name }}</div>
                    <div style="font-size: 12px; color: #64748b; margin-top: 4px;">{{ $service->default_commission }}% Default Commission</div>
                </div>
                <div class="toggle-switch">
                    <input type="checkbox" id="service_{{ $service->id }}" {{ $service->is_enabled ? 'checked' : '' }} onchange="toggleService({{ $service->id }})">
                    <label for="service_{{ $service->id }}"></label>
                </div>
            </div>
            @endforeach
        </div>
    </div>
    @endforeach
</div>

<style>
    .toggle-switch { position: relative; width: 50px; height: 26px; }
    .toggle-switch input { opacity: 0; width: 0; height: 0; }
    .toggle-switch label {
        position: absolute; cursor: pointer; top: 0; left: 0; right: 0; bottom: 0;
        background-color: #cbd5e1; transition: .4s; border-radius: 34px;
    }
    .toggle-switch label:before {
        position: absolute; content: ""; height: 20px; width: 20px; left: 3px; bottom: 3px;
        background-color: white; transition: .4s; border-radius: 50%;
    }
    .toggle-switch input:checked + label { background-color: #10b981; }
    .toggle-switch input:checked + label:before { transform: translateX(24px); }
</style>

<script>
    function toggleService(id) {
        // We'll implement actual AJAX call later, for now just UI
        console.log('Toggling service:', id);
    }
</script>
@endsection
