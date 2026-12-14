@extends('layouts.app')
@section('title', __('ui.home'))
@section('content')
<section class="hero">
    <div class="hero-copy">
        <span class="eyebrow"><span class="eyebrow-dot"></span> SDG 9 — {{ __('ui.sdg_phrase') }}</span>
        <h1>{{ __('ui.hero_title') }}</h1>
        <p>{{ __('ui.hero_desc') }}</p>
        <div class="hero-actions">
            <a href="{{ route('register') }}" class="button button-primary">{{ __('ui.get_started') }} <span>↗</span></a>
            <a href="{{ route('login') }}" class="button button-outline">{{ __('ui.have_account') }}</a>
        </div>
        <div class="hero-checks"><span>✓ {{ __('ui.hero_feature1') }}</span><span>✓ {{ __('ui.hero_feature2') }}</span><span>✓ {{ __('ui.hero_feature3') }}</span></div>
    </div>
    <div class="hero-panel" aria-label="Alur pelaporan">
        <div class="panel-top"><span class="panel-dot red"></span><span class="panel-dot yellow"></span><span class="panel-dot green"></span><span class="panel-head">CampusFix / Service Dashboard</span></div>
        <div class="mock-content">
            <div class="mock-side">CF<div class="mock-line"></div><div class="mock-line short"></div><div class="mock-line"></div></div>
            <div class="mock-right"><div class="mock-heading">{{ __('ui.recent_tickets') }}<span class="mock-small">● Live</span></div>
                <div class="mock-ticket"><span class="mock-square teal"></span><div><strong>Wi-Fi Lantai 3</strong><small>Jaringan / Wi-Fi</small></div><span class="pill status-in_progress">{{ __('ui.status_in_progress') }}</span></div>
                <div class="mock-ticket"><span class="mock-square amber"></span><div><strong>PC Lab B-205</strong><small>Komputer Laboratorium</small></div><span class="pill status-open">{{ __('ui.status_open') }}</span></div>
                <div class="mock-analytics"><span><b>24</b><small>{{ __('ui.tickets') }}</small></span><span><b>18</b><small>{{ __('ui.completed') }}</small></span><span><b>75%</b><small>Resolution</small></span></div>
            </div>
        </div>
    </div>
</section>
<section class="feature-strip">
    <div><span class="feature-symbol">◎</span><h3>{{ __('ui.landing_step1') }}</h3><p>{{ __('ui.landing_step1_desc') }}</p></div>
    <div><span class="feature-symbol">⇄</span><h3>{{ __('ui.landing_step2') }}</h3><p>{{ __('ui.landing_step2_desc') }}</p></div>
    <div><span class="feature-symbol">◈</span><h3>{{ __('ui.landing_step3') }}</h3><p>{{ __('ui.landing_step3_desc') }}</p></div>
</section>
<footer class="public-footer">CampusFix · {{ date('Y') }} · SDG 9 — Industry, Innovation and Infrastructure</footer>
@endsection
