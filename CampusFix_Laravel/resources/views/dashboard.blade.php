@extends('layouts.app')
@section('title', __('ui.dashboard'))
@section('section_title', __('ui.dashboard'))
@section('content')
<div class="page-heading">
    <div><div class="eyebrow">{{ __('ui.overview') }} / {{ date('d M Y') }}</div><h1>{{ __('ui.hello') }}, {{ explode(' ', auth()->user()->name)[0] }} 👋</h1><p>{{ __('ui.dashboard_desc') }}</p></div>
    @if(auth()->user()->isReporter())<a class="button button-primary" href="{{ route('tickets.create') }}">+ {{ __('ui.create_ticket') }}</a>@else<a class="button button-primary" href="{{ route('tickets.index') }}">{{ __('ui.see_tickets') }} →</a>@endif
</div>
<div class="stats-grid">
    <article class="stat-card"><span class="stat-label">{{ __('ui.total_tickets') }}</span><strong>{{ $total }}</strong><span class="stat-foot">{{ __('ui.dashboard_scope') }}</span></article>
    <article class="stat-card"><span class="stat-label">{{ __('ui.status_open') }}</span><strong>{{ $byStatus['open'] ?? 0 }}</strong><span class="stat-foot">{{ __('ui.awaiting_action') }}</span></article>
    <article class="stat-card"><span class="stat-label">{{ __('ui.status_in_progress') }}</span><strong>{{ $byStatus['in_progress'] ?? 0 }}</strong><span class="stat-foot">{{ __('ui.current_work') }}</span></article>
    <article class="stat-card stat-accent"><span class="stat-label">{{ __('ui.completion_rate') }}</span><strong>{{ $completionRate }}%</strong><span class="stat-foot">{{ __('ui.resolved_closed') }}</span></article>
</div>
<div class="content-grid">
    <section class="surface-card">
        <div class="section-head"><div><h2>{{ __('ui.recent_tickets') }}</h2><p>{{ __('ui.recent_tickets_desc') }}</p></div><a class="text-link" href="{{ route('tickets.index') }}">{{ __('ui.view_all') }} ↗</a></div>
        @forelse($recent as $ticket)
            <a class="ticket-row" href="{{ route('tickets.show', $ticket) }}"><span class="ticket-icon">▧</span><span class="ticket-row-main"><strong>{{ $ticket->title }}</strong><small>#CF-{{ str_pad($ticket->id, 5, '0', STR_PAD_LEFT) }} · {{ $ticket->category->name }} · {{ $ticket->created_at->format('d M Y') }}</small></span><span class="pill status-{{ $ticket->status }}">{{ __('ui.status_'.$ticket->status) }}</span></a>
        @empty <div class="empty-state"><span>▧</span><h3>{{ __('ui.no_tickets') }}</h3><p>{{ __('ui.no_tickets_desc') }}</p></div>
        @endforelse
    </section>
    <aside class="surface-card sidebar-card">
        <div class="section-head"><div><h2>{{ __('ui.performance') }}</h2><p>{{ __('ui.status_breakdown') }}</p></div></div>
        @foreach(\App\Models\Ticket::STATUSES as $status)
            <div class="progress-item"><div class="progress-name"><span>{{ __('ui.status_'.$status) }}</span><b>{{ $byStatus[$status] ?? 0 }}</b></div><div class="progress-track"><span class="progress-fill {{ $status }}" style="width:{{ $total ? (int) round(($byStatus[$status] ?? 0)*100/$total) : 0 }}%"></span></div></div>
        @endforeach
        <div class="median-callout"><small>{{ __('ui.median_resolution') }}</small><strong>{{ $medianHours === null ? '—' : $medianHours.' '.__('ui.hours') }}</strong><span>{{ __('ui.median_hint') }}</span></div>
    </aside>
</div>
@endsection
