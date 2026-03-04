@extends('layouts.dashboard')

@section('title', 'Support Tickets')

@section('content')
<div class="content-card" style="background: white; border-radius: 24px; padding: 35px; box-shadow: var(--card-shadow); border: 1px solid #F1F5F9;">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px;">
        <div>
            <h3 style="font-size: 20px; font-weight: 800; color: #002B49;">Support Center</h3>
            <p style="color: #64748B; font-size: 14px;">Manage your queries and get instant help</p>
        </div>
        <a href="{{ route('support.create') }}" style="background: #FF5C00; color: white; border: none; padding: 12px 25px; border-radius: 12px; font-weight: 700; text-decoration: none; display: flex; align-items: center; gap: 8px;">
            <i data-lucide="plus-circle" style="width: 18px;"></i> Raise Ticket
        </a>
    </div>

    <div style="overflow-x: auto;">
        <table style="width: 100%; border-collapse: separate; border-spacing: 0 12px;">
            <thead>
                <tr style="text-align: left; color: #94A3B8; font-size: 12px; font-weight: 800; text-transform: uppercase; letter-spacing: 1px;">
                    <th style="padding: 15px 20px;">Ticket ID</th>
                    <th style="padding: 15px 20px;">Subject</th>
                    <th style="padding: 15px 20px;">Priority</th>
                    <th style="padding: 15px 20px;">Status</th>
                    <th style="padding: 15px 20px;">Date</th>
                </tr>
            </thead>
            <tbody>
                @forelse($tickets as $ticket)
                <tr style="background: #F8FAFC; border-radius: 12px;">
                    <td style="padding: 15px 20px; font-weight: 700; color: #002B49; border-radius: 12px 0 0 12px;">#TIC{{ 1000 + $ticket->id }}</td>
                    <td style="padding: 15px 20px; font-weight: 600; color: #1E293B;">{{ $ticket->subject }}</td>
                    <td style="padding: 15px 20px;">
                        <span style="font-size: 11px; font-weight: 800; color: {{ $ticket->priority === 'high' ? '#EF4444' : ($ticket->priority === 'medium' ? '#F59E0B' : '#10B981') }}; text-transform: uppercase;">
                            {{ $ticket->priority }}
                        </span>
                    </td>
                    <td style="padding: 15px 20px;">
                        <span style="padding: 6px 15px; border-radius: 8px; font-size: 11px; font-weight: 800; background: {{ $ticket->status === 'open' ? '#10B981' : ($ticket->status === 'in_progress' ? '#F59E0B' : '#64748B') }}; color: white; text-transform: uppercase;">
                            {{ str_replace('_', ' ', $ticket->status) }}
                        </span>
                    </td>
                    <td style="padding: 15px 20px; border-radius: 0 12px 12px 0; font-size: 13px; color: #64748B;">
                        {{ $ticket->created_at->format('d M, Y') }}
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" style="padding: 40px; text-align: center; color: #94A3B8; font-weight: 600;">No support tickets found.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
