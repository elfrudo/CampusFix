<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="color-scheme" content="light">
    <title>@yield('title', 'CampusFix') · CampusFix</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body class="{{ auth()->check() ? 'inside-app' : 'outside-app' }}">
@if(auth()->check())
<div class="app-shell">
    <aside class="sidebar" aria-label="{{ __('ui.main_navigation') }}">
        <a href="{{ route('dashboard') }}" class="brand brand-light"><span class="brand-mark">CF</span><span>CampusFix<small>IT Service Center</small></span></a>
        <div class="side-caption">{{ __('ui.workspace') }}</div>
        <nav class="side-nav">
            <a class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}"><span class="nav-icon">◫</span>{{ __('ui.dashboard') }}</a>
            <a class="nav-link {{ request()->routeIs('tickets.*') ? 'active' : '' }}" href="{{ route('tickets.index') }}"><span class="nav-icon">▤</span>{{ __('ui.tickets') }}</a>
            @if(auth()->user()->isAdmin())
                <a class="nav-link {{ request()->routeIs('categories.*') ? 'active' : '' }}" href="{{ route('categories.index') }}"><span class="nav-icon">▦</span>{{ __('ui.categories') }}</a>
            @endif
        </nav>
        <div class="sidebar-bottom"></div>
    </aside>
    <div class="main-column">
        <header class="topbar">
            <div class="topbar-title"><span class="topbar-label">{{ __('ui.helpdesk') }}</span><strong>@yield('section_title', __('ui.dashboard'))</strong></div>
            <div class="topbar-actions">
                <div class="locale-switch"><a class="{{ app()->getLocale() === 'id' ? 'current' : '' }}" href="{{ route('locale','id') }}">ID</a><span>/</span><a class="{{ app()->getLocale() === 'en' ? 'current' : '' }}" href="{{ route('locale','en') }}">EN</a></div>
                <div class="avatar" aria-hidden="true">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</div>
                <div class="user-meta"><strong>{{ auth()->user()->name }}</strong><small>{{ __('ui.role_'.auth()->user()->role) }}</small></div>
                <form method="POST" action="{{ route('logout') }}">@csrf <button class="text-button" type="submit">{{ __('ui.logout') }}</button></form>
            </div>
        </header>
        <main class="main-content">
            @if(session('success'))<div class="alert alert-success" role="status">✓ {{ session('success') }}</div>@endif
            @if($errors->any())
                <div class="alert alert-error" role="alert"><strong>{{ __('ui.form_error') }}</strong><ul>@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>
            @endif
            @yield('content')
        </main>
    </div>
</div>
@else
    <header class="public-header">
        <a class="brand" href="{{ route('home') }}"><span class="brand-mark">CF</span><span>CampusFix<small>IT Service Center</small></span></a>
        <nav class="public-actions">
            <div class="locale-switch"><a class="{{ app()->getLocale() === 'id' ? 'current' : '' }}" href="{{ route('locale', 'id') }}">ID</a><span>/</span><a class="{{ app()->getLocale() === 'en' ? 'current' : '' }}" href="{{ route('locale', 'en') }}">EN</a></div>
            <a class="text-button" href="{{ route('login') }}">{{ __('ui.login') }}</a>
            <a class="button button-primary button-sm" href="{{ route('register') }}">{{ __('ui.register') }}</a>
        </nav>
    </header>
    <main class="public-content">
        @if(session('success'))<div class="alert alert-success">✓ {{ session('success') }}</div>@endif
        @if($errors->any())<div class="alert alert-error"><strong>{{ __('ui.form_error') }}</strong><ul>@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
        @yield('content')
    </main>
@endif
</body>
</html>
