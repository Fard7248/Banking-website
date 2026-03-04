@extends('layouts.dashboard')

@section('content')
<div class="page-header" style="margin-bottom: 30px; display: flex; justify-content: space-between; align-items: center;">
    <div>
        <h1 style="font-size: 28px; font-weight: 800; color: #002B49;">Action Audit Logs</h1>
        <p style="color: #64748B; font-weight: 500; font-size: 14px;">Immutable security trail for all account and system changes</p>
    </div>
    <button style="background: white; border: 1px solid #E2E8F0; padding: 10px 20px; border-radius: 12px; font-weight: 700; color: #002B49; display: flex; align-items: center; gap: 10px; cursor: pointer;">
        <i data-lucide="download" style="width: 18px;"></i>
        Export Logs
    </button>
</div>

<div class="content-card" style="background: white; border-radius: 24px; padding: 0; box-shadow: var(--card-shadow); overflow: hidden;">
    <div style="padding: 25px 30px; border-bottom: 1px solid #F1F5F9; display: flex; gap: 20px;">
        <input type="text" placeholder="Filter by User or Action..." style="background: #F8FAFC; border: 1px solid #E2E8F0; padding: 10px 15px; border-radius: 10px; width: 300px; font-size: 14px;">
        <select style="background: #F8FAFC; border: 1px solid #E2E8F0; padding: 10px 15px; border-radius: 10px; font-size: 14px;">
            <option>All Actions</option>
            <option>Status Change</option>
            <option>Credential Reset</option>
            <option>Login</option>
            <option>Limit Update</option>
        </select>
    </div>

    <table style="width: 100%; border-collapse: collapse;">
        <thead>
            <tr style="background: #F8FAFC; text-align: left;">
                <th style="padding: 15px 30px; color: #94A3B8; font-size: 12px; font-weight: 700; text-transform: uppercase;">Timestamp</th>
                <th style="padding: 15px 0; color: #94A3B8; font-size: 12px; font-weight: 700; text-transform: uppercase;">User Actor</th>
                <th style="padding: 15px 0; color: #94A3B8; font-size: 12px; font-weight: 700; text-transform: uppercase;">Action</th>
                <th style="padding: 15px 0; color: #94A3B8; font-size: 12px; font-weight: 700; text-transform: uppercase;">IP / Device</th>
                <th style="padding: 15px 30px; color: #94A3B8; font-size: 12px; font-weight: 700; text-transform: uppercase;">Details</th>
            </tr>
        </thead>
        <tbody>
            @foreach($logs as $log)
            <tr style="border-bottom: 1px solid #F1F5F9;">
                <td style="padding: 20px 30px;">
                    <div style="font-weight: 600; color: #475569; font-size: 13px;">{{ $log->created_at->format('d M, H:i:s') }}</div>
                    <div style="font-size: 11px; color: #94A3B8;">{{ $log->created_at->diffForHumans() }}</div>
                </td>
                <td style="padding: 20px 0;">
                    <div style="font-weight: 700; color: #002B49; font-size: 13px;">{{ $log->admin ? $log->admin->name : ($log->user ? $log->user->name : 'System') }}</div>
                    <div style="font-size: 11px; color: #64748B;">{{ $log->admin ? 'ADMIN' : 'USER' }}</div>
                </td>
                <td style="padding: 20px 0;">
                    <span style="background: #F1F5F9; color: #002B49; padding: 4px 10px; border-radius: 6px; font-size: 10px; font-weight: 800; text-transform: uppercase; border: 1px solid #E2E8F0;">{{ $log->action }}</span>
                </td>
                <td style="padding: 20px 0;">
                    <div style="font-size: 12px; font-weight: 600; color: #475569;">{{ $log->ip_address }}</div>
                    <div style="font-size: 10px; color: #94A3B8; max-width: 150px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;">{{ $log->user_agent }}</div>
                </td>
                <td style="padding: 20px 30px;">
                    <div style="font-size: 12px; color: #64748B; font-weight: 500;">{{ $log->description }}</div>
                    @if($log->payload)
                    <button onclick="viewPayload({{ $log->id }})" style="border: none; background: none; color: #002B49; font-size: 11px; font-weight: 700; cursor: pointer; text-decoration: underline; padding: 0; margin-top: 5px;">View Raw Data</button>
                    @endif
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
    
    <div style="padding: 20px 30px;">
        {{ $logs->links() }}
    </div>
</div>

<div id="payloadModal" class="modal" style="display:none; position: fixed; z-index: 2000; left:0; top:0; width:100%; height:100%; background: rgba(0,0,0,0.5); backdrop-filter: blur(5px);">
    <div style="background: white; margin: 5% auto; padding: 40px; border-radius: 24px; width: 600px; max-width: 90%; box-shadow: 0 25px 50px rgba(0,0,0,0.2);">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 25px;">
            <h3 style="font-size: 20px; font-weight: 800; color: #002B49;">Action Payload Details</h3>
            <button onclick="closePayloadModal()" style="background: none; border: none; cursor: pointer; color: #94A3B8;"><i data-lucide="x"></i></button>
        </div>
        <div style="background: #002B49; color: #10B981; padding: 20px; border-radius: 12px; font-family: 'Courier New', Courier, monospace; overflow-x: auto; font-size: 13px; max-height: 400px;">
            <pre id="payloadContent"></pre>
        </div>
        <div style="margin-top: 30px; text-align: right;">
            <button onclick="closePayloadModal()" style="background: #F1F5F9; color: #002B49; border: none; padding: 10px 25px; border-radius: 10px; font-weight: 700; cursor: pointer;">Close Inspector</button>
        </div>
    </div>
</div>

<script>
    const logs = @json($logs->items());
    
    function viewPayload(logId) {
        const log = logs.find(l => l.id === logId);
        if (log && log.payload) {
            document.getElementById('payloadContent').innerText = JSON.stringify(log.payload, null, 4);
            document.getElementById('payloadModal').style.display = 'block';
        }
    }

    function closePayloadModal() {
        document.getElementById('payloadModal').style.display = 'none';
    }

    window.onclick = function(event) {
        if (event.target.id === 'payloadModal') { closePayloadModal(); }
    }
</script>
<style>
    .modal { z-index: 1000; }
</style>
@endsection
