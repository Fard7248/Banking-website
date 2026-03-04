@extends('layouts.dashboard')

@section('title', 'Raise Support Ticket')

@section('content')
<div class="content-card" style="background: white; border-radius: 24px; padding: 35px; box-shadow: var(--card-shadow); border: 1px solid #F1F5F9; max-width: 800px; margin: 0 auto;">
    <h3 style="font-size: 20px; font-weight: 800; color: #002B49; margin-bottom: 30px; display: flex; align-items: center; gap: 12px;">
        <i data-lucide="message-square" style="color: #FF5C00;"></i> Create New Support Ticket
    </h3>

    <form action="{{ route('support.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 20px;">
            <div style="flex-direction: column; display: flex; gap: 8px;">
                <label style="font-size: 13px; font-weight: 700; color: #64748B;">Subject</label>
                <input type="text" name="subject" required class="form-control" style="border: 1px solid #E2E8F0; padding: 12px 15px; border-radius: 12px; outline: none; font-family: inherit;" placeholder="Brief summary of issue">
            </div>
            <div style="flex-direction: column; display: flex; gap: 8px;">
                <label style="font-size: 13px; font-weight: 700; color: #64748B;">Priority</label>
                <select name="priority" required class="form-control" style="border: 1px solid #E2E8F0; padding: 12px 15px; border-radius: 12px; outline: none; font-family: inherit;">
                    <option value="low">Low - General Query</option>
                    <option value="medium" selected>Medium - Functional Issue</option>
                    <option value="high">High - Transaction Failed / Urgent</option>
                </select>
            </div>
        </div>

        <div style="flex-direction: column; display: flex; gap: 8px; margin-bottom: 20px;">
            <label style="font-size: 13px; font-weight: 700; color: #64748B;">Detailed Message</label>
            <textarea name="message" required rows="5" class="form-control" style="border: 1px solid #E2E8F0; padding: 12px 15px; border-radius: 12px; outline: none; font-family: inherit; resize: none;" placeholder="Please describe your issue in detail..."></textarea>
        </div>

        <div style="flex-direction: column; display: flex; gap: 8px; margin-bottom: 30px;">
            <label style="font-size: 13px; font-weight: 700; color: #64748B;">Attachment (Optional)</label>
            <input type="file" name="attachment" class="form-control" style="border: 1px solid #E2E8F0; padding: 10px; border-radius: 12px; outline: none; font-family: inherit;">
            <p style="font-size: 11px; color: #94A3B8; margin-top: 4px;">Supported: JPG, PNG. Max size: 2MB</p>
        </div>

        <div style="display: flex; gap: 15px;">
            <button type="submit" style="background: #002B49; color: white; border: none; padding: 15px 40px; border-radius: 12px; font-weight: 700; cursor: pointer; display: flex; align-items: center; gap: 10px;">
                <i data-lucide="send" style="width: 18px;"></i> Submit Ticket
            </button>
            <a href="{{ route('support.index') }}" style="background: #F1F5F9; color: #64748B; padding: 15px 30px; border-radius: 12px; font-weight: 700; text-decoration: none;">Cancel</a>
        </div>
    </form>
</div>
@endsection
