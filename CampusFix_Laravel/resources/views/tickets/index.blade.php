@extends('layouts.app')
@section('title', __('ui.tickets'))
@section('section_title', __('ui.tickets'))
@section('content')
<div class="page-heading"><div><div class="eyebrow">CAMPUSFIX / TICKET MANAGEMENT</div><h1>{{ __('ui.tickets') }}</h1><p>{{ __('ui.ticket_list_desc') }}</p></div>@if(auth()->user()->isReporter())<a href="{{ route('tickets.create') }}" class="button button-primary">+ {{ __('ui.create_ticket') }}</a>@endif</div>
<div class="surface-card filter-card"><form action="{{ route('tickets.index') }}" method="GET" class="filter-grid">
    <div class="field"><label for="q">{{ __('ui.search') }}</label><input id="q" name="q" value="{{ $filters['q'] ?? '' }}" placeholder="{{ __('ui.search_placeholder') }}"></div>
    <div class="field"><label for="status">{{ __('ui.status') }}</label><select name="status" id="status"><option value="">{{ __('ui.all') }}</option>@foreach(\App\Models\Ticket::STATUSES as $s)<option value="{{ $s }}" @selected(($filters['status'] ?? '') === $s)>{{ __('ui.status_'.$s) }}</option>@endforeach</select></div>
    <div class="field"><label for="category_id">{{ __('ui.category') }}</label><select name="category_id" id="category_id"><option value="">{{ __('ui.all') }}</option>@foreach($categories as $c)<option value="{{ $c->id }}" @selected(($filters['category_id'] ?? '') == $c->id)>{{ $c->name }}</option>@endforeach</select></div>
    <div class="field"><label for="priority">{{ __('ui.priority') }}</label><select name="priority" id="priority"><option value="">{{ __('ui.all') }}</option>@foreach(\App\Models\Ticket::PRIORITIES as $p)<option value="{{ $p }}" @selected(($filters['priority'] ?? '') === $p)>{{ __('ui.priority_'.$p) }}</option>@endforeach</select></div>
    <div class="filter-buttons"><button class="button button-primary" type="submit">{{ __('ui.apply_filter') }}</button><a class="button button-outline" href="{{ route('tickets.index') }}">{{ __('ui.reset') }}</a></div>
</form></div>
<div class="surface-card table-card"><div class="section-head"><h2>{{ __('ui.ticket_list') }} <span class="count-chip">{{ $tickets->total() }}</span></h2></div>
    <div class="table-scroll"><table class="data-table"><thead><tr><th>ID / {{ __('ui.title') }}</th><th>{{ __('ui.category') }}</th><th>{{ __('ui.priority') }}</th><th>{{ __('ui.status') }}</th><th>{{ __('ui.date') }}</th><th></th></tr></thead><tbody>
        @forelse($tickets as $ticket)
            <tr><td><a class="row-title" href="{{ route('tickets.show', $ticket) }}">{{ $ticket->title }}</a><small class="cell-sub">#CF-{{ str_pad($ticket->id,5,'0',STR_PAD_LEFT) }} · {{ $ticket->location }}</small></td>
            <td>{{ $ticket->category->name }}</td><td><span class="priority-dot priority-{{ $ticket->priority }}"></span> {{ __('ui.priority_'.$ticket->priority) }}</td><td><span class="pill status-{{ $ticket->status }}">{{ __('ui.status_'.$ticket->status) }}</span></td><td>{{ $ticket->created_at->format('d M Y') }}</td><td><a class="table-link" href="{{ route('tickets.show', $ticket) }}">{{ __('ui.detail') }} ↗</a></td></tr>
        @empty<tr><td colspan="6"><div class="empty-state"><h3>{{ __('ui.no_tickets') }}</h3><p>{{ __('ui.no_tickets_desc') }}</p></div></td></tr>@endforelse
    </tbody></table></div>
    @if($tickets->hasPages())<div class="pagination-wrap">{{ $tickets->links() }}</div>@endif
</div>
@endsection
