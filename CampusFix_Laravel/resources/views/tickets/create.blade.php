@extends('layouts.app')
@section('title', __('ui.create_ticket'))
@section('section_title', __('ui.create_ticket'))
@section('content')
<div class="page-heading"><div><div class="eyebrow">{{ __('ui.tickets') }} / {{ __('ui.new') }}</div><h1>{{ __('ui.create_ticket') }}</h1><p>{{ __('ui.create_ticket_desc') }}</p></div><a href="{{ route('tickets.index') }}" class="button button-outline">← {{ __('ui.back') }}</a></div>
<div class="surface-card form-card"><form method="POST" action="{{ route('tickets.store') }}">@csrf
    @include('tickets._form')
    <div class="form-actions"><a href="{{ route('tickets.index') }}" class="button button-outline">{{ __('ui.cancel') }}</a><button class="button button-primary" type="submit">{{ __('ui.submit_ticket') }} →</button></div>
</form></div>
@endsection
