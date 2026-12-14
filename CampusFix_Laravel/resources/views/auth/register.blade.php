@extends('layouts.app')
@section('title', __('ui.register'))
@section('content')
<div class="auth-wrap"><div class="auth-panel">
    <span class="eyebrow">CAMPUSFIX / {{ __('ui.register') }}</span>
    <h1>{{ __('ui.create_account') }}</h1><p class="muted">{{ __('ui.register_desc') }}</p>
    <form method="POST" action="{{ route('register.submit') }}" class="form-stack">@csrf
        <div class="field"><label for="name">{{ __('ui.full_name') }}</label><input id="name" name="name" value="{{ old('name') }}" maxlength="100" required>@error('name')<small class="error-text">{{ $message }}</small>@enderror</div>
        <div class="field"><label for="email">{{ __('ui.email') }}</label><input id="email" name="email" type="email" value="{{ old('email') }}" required>@error('email')<small class="error-text">{{ $message }}</small>@enderror</div>
        <div class="field"><label for="password">{{ __('ui.password') }}</label><input id="password" name="password" type="password" minlength="8" autocomplete="new-password" required><small class="hint">{{ __('ui.min_password') }}</small>@error('password')<small class="error-text">{{ $message }}</small>@enderror</div>
        <div class="field"><label for="password_confirmation">{{ __('ui.password_confirm') }}</label><input id="password_confirmation" name="password_confirmation" type="password" minlength="8" autocomplete="new-password" required></div>
        <button class="button button-primary full" type="submit">{{ __('ui.register') }} →</button>
    </form>
    <p class="auth-footer">{{ __('ui.have_account') }} <a href="{{ route('login') }}">{{ __('ui.login') }}</a></p>
</div><aside class="auth-illustration"><span class="eyebrow light">SDG 9</span><h2>{{ __('ui.auth_side_title') }}</h2><p>{{ __('ui.auth_side_desc') }}</p><span class="glow-circle"></span></aside></div>
@endsection
