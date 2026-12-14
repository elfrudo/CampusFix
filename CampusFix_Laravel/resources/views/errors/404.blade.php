@extends('layouts.app')
@section('title', '404')
@section('content')
<div class="error-page"><h1>404</h1><h2>{{ __('ui.not_found') }}</h2><p>{{ __('ui.not_found_desc') }}</p><a class="button button-primary" href="{{ auth()->check() ? route('dashboard') : route('home') }}">{{ __('ui.back') }}</a></div>
@endsection
