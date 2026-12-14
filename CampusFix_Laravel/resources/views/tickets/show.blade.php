@extends('layouts.app')
@section('title', __('ui.ticket_detail'))
@section('section_title', __('ui.ticket_detail'))
@section('content')
<div class="page-heading"><div><div class="eyebrow">{{ __('ui.tickets') }} / #CF-{{ str_pad($ticket->id, 5, '0', STR_PAD_LEFT) }}</div><h1>{{ $ticket->title }}</h1><p>{{ __('ui.reported_on') }} {{ $ticket->created_at->format('d M Y, H:i') }}</p></div><a href="{{ route('tickets.index') }}" class="button button-outline">← {{ __('ui.all_tickets') }}</a></div>
<div class="detail-grid"><section class="surface-card form-card">
    <div class="detail-badges"><span class="pill status-{{ $ticket->status }}">{{ __('ui.status_'.$ticket->status) }}</span><span class="priority-dot priority-{{ $ticket->priority }}"></span><span class="muted">{{ __('ui.priority_'.$ticket->priority) }}</span></div>
    <div class="info-grid"><div><small>{{ __('ui.category') }}</small><strong>{{ $ticket->category->name }}</strong></div><div><small>{{ __('ui.location') }}</small><strong>{{ $ticket->location }}</strong></div><div><small>{{ __('ui.reporter') }}</small><strong>{{ $ticket->reporter->name }}</strong></div><div><small>{{ __('ui.technician') }}</small><strong>{{ $ticket->technician?->name ?? __('ui.unassigned') }}</strong></div></div>
    <h2>{{ __('ui.description') }}</h2><p class="ticket-description">{{ $ticket->description }}</p>
    @if($ticket->canEdit(auth()->user()))<div class="detail-actions"><a class="button button-outline" href="{{ route('tickets.edit', $ticket) }}">✎ {{ __('ui.edit_ticket') }}</a></div>@endif
    @if(auth()->user()->isReporter() && $ticket->reporter_id === auth()->id() && $ticket->status === 'open')
        <form method="POST" action="{{ route('tickets.cancel', $ticket) }}" class="top-gap">@csrf<button class="button button-danger-outline" type="submit" onclick="return confirm('{{ __('ui.confirm_cancel') }}')">{{ __('ui.cancel_ticket') }}</button></form>
    @endif
    @if(auth()->user()->isAdmin())
        <div class="divider"></div>
        <h2>{{ __('ui.administration') }}</h2>
        @if(in_array($ticket->status, ['open','in_progress'], true))
            <form method="POST" action="{{ route('tickets.assign',$ticket) }}" class="inline-form">@csrf<div class="field grow"><label for="assigned_to">{{ __('ui.assign_technician') }}</label><select id="assigned_to" name="assigned_to"><option value="">{{ __('ui.unassigned') }}</option>@foreach($technicians as $tech)<option value="{{ $tech->id }}" @selected($ticket->assigned_to === $tech->id)>{{ $tech->name }}</option>@endforeach</select></div><button class="button button-primary" type="submit">{{ __('ui.save') }}</button></form>
        @endif
        <form method="POST" action="{{ route('tickets.destroy', $ticket) }}" class="top-gap">@csrf @method('DELETE')<button class="button button-danger-outline" type="submit" onclick="return confirm('{{ __('ui.confirm_delete') }}')">{{ __('ui.delete_ticket') }}</button></form>
    @endif
    @php
        $current = auth()->user();
        $allowedStatuses = match($ticket->status) {
            'open' => $current->isAdmin() ? ['in_progress','cancelled'] : ['in_progress'],
            'in_progress' => ['resolved'],
            'resolved' => $current->isAdmin() ? ['closed'] : [],
            default => [],
        };
        if ($current->isTechnician() && $ticket->assigned_to !== $current->id) $allowedStatuses = [];
        if ($ticket->status === 'open' && !$ticket->assigned_to) $allowedStatuses = array_diff($allowedStatuses, ['in_progress']);
    @endphp
    @if(($current->isAdmin() || $current->isTechnician()) && count($allowedStatuses))
        <div class="divider"></div>
        <h2>{{ __('ui.update_status') }}</h2>
        <form method="POST" action="{{ route('tickets.status',$ticket) }}" class="form-stack">@csrf
            <div class="field"><label for="status">{{ __('ui.next_status') }}</label><select id="status" name="status" required>@foreach($allowedStatuses as $next)<option value="{{ $next }}">{{ __('ui.status_'.$next) }}</option>@endforeach</select></div>
            <div class="field"><label for="note">{{ __('ui.technician_note') }}</label><textarea id="note" name="note" rows="3" maxlength="1500" placeholder="{{ __('ui.note_placeholder') }}">{{ old('note') }}</textarea><small class="hint">{{ __('ui.note_required_resolved') }}</small></div>
            <div><button type="submit" class="button button-primary">{{ __('ui.save_status') }}</button></div>
        </form>
    @endif
</section>
<aside class="surface-card history-card"><div class="section-head"><div><h2>{{ __('ui.activity_history') }}</h2><p>{{ __('ui.activity_hint') }}</p></div></div>
    <div class="timeline">@forelse($ticket->updates as $entry)
        <div class="timeline-entry"><span class="timeline-dot"></span><div><strong>{{ __('ui.event_'.$entry->event) }}</strong><small>{{ $entry->actor->name }} · {{ $entry->created_at->format('d M Y, H:i') }}</small>
        @if($entry->old_status !== $entry->new_status)<p><span class="muted">{{ $entry->old_status ? __('ui.status_'.$entry->old_status) : '—' }}</span> → <b>{{ __('ui.status_'.$entry->new_status) }}</b></p>@endif
        @if($entry->note)<p class="activity-note">{{ $entry->note }}</p>@endif</div></div>
    @empty<p class="muted">{{ __('ui.no_history') }}</p>@endforelse</div>
</aside></div>
@endsection
