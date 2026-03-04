@extends('layouts.dashboard')

@section('content')
<div class="page-header" style="margin-bottom: 30px;">
    <h1 style="font-size: 28px; font-weight: 800; color: #002B49;">Pending Approvals</h1>
    <p style="color: #64748B; font-weight: 500; font-size: 14px;">Enterprise Dual-Approval (Maker-Checker) Queue</p>
</div>

<div class="content-card" style="background: white; border-radius: 24px; padding: 0; box-shadow: var(--card-shadow); overflow: hidden;">
    <div style="padding: 25px 30px; border-bottom: 1px solid #F1F5F9;">
        <h3 style="font-size: 18px; font-weight: 700; color: #002B49;">Approval Queue</h3>
    </div>

    <table style="width: 100%; border-collapse: collapse;">
        <thead>
            <tr style="background: #F8FAFC; text-align: left;">
                <th style="padding: 15px 30px; color: #94A3B8; font-size: 12px; font-weight: 700; text-transform: uppercase;">Request Info</th>
                <th style="padding: 15px 0; color: #94A3B8; font-size: 12px; font-weight: 700; text-transform: uppercase;">Entity</th>
                <th style="padding: 15px 0; color: #94A3B8; font-size: 12px; font-weight: 700; text-transform: uppercase;">Action</th>
                <th style="padding: 15px 0; color: #94A3B8; font-size: 12px; font-weight: 700; text-transform: uppercase;">Maker</th>
                <th style="padding: 15px 30px; color: #94A3B8; font-size: 12px; font-weight: 700; text-transform: uppercase; text-align: right;">Decision</th>
            </tr>
        </thead>
        <tbody>
            @foreach($requests as $req)
            <tr style="border-bottom: 1px solid #F1F5F9;">
                <td style="padding: 20px 30px;">
                    <div style="font-weight: 700; color: #002B49; font-size: 14px;">#REQ-{{ $req->id }}</div>
                    <div style="font-size: 11px; color: #94A3B8;">{{ $req->created_at->diffForHumans() }}</div>
                </td>
                <td style="padding: 20px 0;">
                    <div style="font-weight: 600; color: #475569; font-size: 13px;">{{ $req->entity_type }} (ID: {{ $req->entity_id }})</div>
                </td>
                <td style="padding: 20px 0;">
                    <span style="background: #E0E7FF; color: #3730A3; padding: 4px 10px; border-radius: 6px; font-size: 11px; font-weight: 700;">{{ $req->action_type }}</span>
                    <div style="font-size: 12px; color: #64748B; margin-top: 10px; background: #F8FAFC; padding: 10px; border-radius: 10px;">
                        @foreach($req->payload as $key => $value)
                            @if(!in_array($key, ['status_changed_at', 'status_change_reason']))
                                <div style="display: flex; gap: 10px; margin-bottom: 2px;">
                                    <span style="font-weight: 700; color: #002B49; text-transform: capitalize; min-width: 100px;">{{ str_replace('_', ' ', $key) }}:</span>
                                    <span>{{ is_array($value) ? json_encode($value) : (is_bool($value) ? ($value ? 'ON' : 'OFF') : $value) }}</span>
                                </div>
                            @endif
                        @endforeach
                        <div style="margin-top: 5px; font-style: italic; font-weight: 600;">"{{ $req->admin_comment }}"</div>
                    </div>
                </td>
                <td style="padding: 20px 0;">
                    <div style="font-weight: 600; color: #002B49; font-size: 13px;">{{ $req->requestor->name ?? 'System' }}</div>
                    <div style="font-size: 10px; color: #94A3B8;">Identity Maker</div>
                </td>
                <td style="padding: 20px 30px; text-align: right;">
                    <div style="display: flex; justify-content: flex-end; gap: 10px;">
                        <form action="{{ route('admin.governance.approve', $req->id) }}" method="POST">
                            @csrf
                            <button type="submit" style="background: #10B981; color: white; border: none; padding: 8px 15px; border-radius: 8px; font-weight: 700; cursor: pointer; font-size: 12px;">Approve</button>
                        </form>
                        <button onclick="openRejectModal({{ $req->id }})" style="background: #EF4444; color: white; border: none; padding: 8px 15px; border-radius: 8px; font-weight: 700; cursor: pointer; font-size: 12px;">Reject</button>
                    </div>
                </td>
            </tr>
            @endforeach
            @if($requests->isEmpty())
            <tr>
                <td colspan="5" style="padding: 40px; text-align: center; color: #94A3B8; font-weight: 600;">No pending approval requests</td>
            </tr>
            @endif
        </tbody>
    </table>
    
    <div style="padding: 20px 30px;">
        {{ $requests->links() }}
    </div>
</div>

<div id="rejectModal" class="modal" style="display:none; position: fixed; z-index: 1000; left:0; top:0; width:100%; height:100%; background: rgba(0,0,0,0.5); backdrop-filter: blur(5px);">
    <div style="background: white; margin: 10% auto; padding: 30px; border-radius: 20px; width: 400px;">
        <h3 style="margin-bottom: 20px; color: #002B49;">Reject Request</h3>
        <form id="rejectForm" method="POST">
            @csrf
            <div class="form-group">
                <label>Reason for Rejection</label>
                <textarea name="reason" class="form-control" style="width: 100%; height: 100px; padding: 10px; border-radius: 10px; border: 1px solid #E2E8F0;" required></textarea>
            </div>
            <div style="margin-top: 20px; text-align: right;">
                <button type="button" onclick="closeModal()" style="background: none; border: none; font-weight: 700; color: #64748B; cursor: pointer; margin-right: 15px;">Cancel</button>
                <button type="submit" style="background: #EF4444; color: white; border: none; padding: 10px 20px; border-radius: 10px; font-weight: 700; cursor: pointer;">Confirm Reject</button>
            </div>
        </form>
    </div>
</div>

<script>
    function openRejectModal(id) {
        document.getElementById('rejectForm').action = `{{ url('admin/governance/reject') }}/${id}`;
        document.getElementById('rejectModal').style.display = 'block';
    }
    function closeModal() {
        document.getElementById('rejectModal').style.display = 'none';
    }
</script>
@endsection
