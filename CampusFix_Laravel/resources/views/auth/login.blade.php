@extends('layouts.app')
@section('title', __('ui.login'))
@section('content')
<div class="auth-wrap"><div class="auth-panel">
    <span class="eyebrow">CAMPUSFIX / {{ __('ui.access') }}</span>
    <h1>{{ __('ui.welcome_back') }}</h1><p class="muted">{{ __('ui.login_desc') }}</p>
    <form method="POST" action="{{ route('login.submit') }}" class="form-stack">@csrf
        <div class="field"><label for="email">{{ __('ui.email') }}</label><input id="email" name="email" type="email" autocomplete="email" value="{{ old('email') }}" required autofocus>@error('email')<small class="error-text">{{ $message }}</small>@enderror</div>
        <div class="field"><label for="password">{{ __('ui.password') }}</label><input id="password" name="password" type="password" autocomplete="current-password" required>@error('password')<small class="error-text">{{ $message }}</small>@enderror</div>
        <button class="button button-primary full" type="submit">{{ __('ui.login') }} →</button>
    </form>
    <p class="auth-footer">{{ __('ui.no_account') }} <a href="{{ route('register') }}">{{ __('ui.register') }}</a></p>
</div><aside class="auth-illustration"><span class="eyebrow light">IT SUPPORT MADE SIMPLE</span><h2>{{ __('ui.auth_side_title') }}</h2><p>{{ __('ui.auth_side_desc') }}</p><span class="glow-circle"></span></aside></div>
@endsection
