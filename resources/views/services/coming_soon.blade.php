@extends('layouts.dashboard')

@section('title', $service->name . ' - Coming Soon')

@section('content')
<div style="min-height: 60vh; display: flex; align-items: center; justify-content: center; flex-direction: column; text-align: center;">
    <div style="width: 120px; height: 120px; background: rgba(0, 43, 73, 0.05); border-radius: 40px; display: flex; align-items: center; justify-content: center; margin-bottom: 30px; animation: pulse 2s infinite;">
        <i data-lucide="{{ $service->icon ?? 'box' }}" style="width: 60px; height: 60px; color: var(--primary);"></i>
    </div>
    
    <h2 style="font-size: 32px; font-weight: 800; color: #002B49; margin-bottom: 10px;">{{ $service->name }}</h2>
    <p style="color: #64748B; font-size: 18px; max-width: 500px; margin-bottom: 40px;">
        We are currently integrating this premium service with our banking partners. This feature will be live shortly for all {{ auth()->user()->role }}s.
    </p>

    <div style="display: flex; gap: 20px;">
        <a href="{{ route(auth()->user()->role . '.dashboard') }}" style="background: #002B49; color: white; text-decoration: none; padding: 15px 30px; border-radius: 12px; font-weight: 700; display: flex; align-items: center; gap: 10px;">
            <i data-lucide="arrow-left" style="width: 18px;"></i> Back to Dashboard
        </a>
        <button onclick="window.location.reload()" style="background: white; color: #002B49; border: 1px solid #E2E8F0; padding: 15px 30px; border-radius: 12px; font-weight: 700; cursor: pointer;">
            Check Status
        </button>
    </div>
</div>

<style>
    @keyframes pulse {
        0% { transform: scale(1); opacity: 1; }
        50% { transform: scale(1.05); opacity: 0.8; }
        100% { transform: scale(1); opacity: 1; }
    }
</style>
@endsection
