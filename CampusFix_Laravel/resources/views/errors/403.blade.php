@extends('layouts.app')
@section('title', '403')
@section('content')
<div class="error-page"><h1>403</h1><h2>{{ __('ui.access_denied') }}</h2><p>{{ __('ui.access_denied_desc') }}</p><a class="button button-primary" href="{{ auth()->check() ? route('dashboard') : route('login') }}">{{ __('ui.back') }}</a></div>
@endsection
