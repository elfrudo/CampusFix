@extends('layouts.app')
@section('title', __('ui.edit_ticket'))
@section('section_title', __('ui.edit_ticket'))
@section('content')
<div class="page-heading"><div><div class="eyebrow">#CF-{{ str_pad($ticket->id, 5, '0', STR_PAD_LEFT) }}</div><h1>{{ __('ui.edit_ticket') }}</h1><p>{{ __('ui.edit_ticket_desc') }}</p></div><a href="{{ route('tickets.show',$ticket) }}" class="button button-outline">← {{ __('ui.back') }}</a></div>
<div class="surface-card form-card"><form method="POST" action="{{ route('tickets.update',$ticket) }}">@csrf @method('PUT')
    @include('tickets._form')
    <div class="form-actions"><a class="button button-outline" href="{{ route('tickets.show',$ticket) }}">{{ __('ui.cancel') }}</a><button class="button button-primary" type="submit">{{ __('ui.save_changes') }} →</button></div>
</form></div>
@endsection
