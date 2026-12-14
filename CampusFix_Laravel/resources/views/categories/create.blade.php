@extends('layouts.app')
@section('title', __('ui.add_category'))
@section('section_title', __('ui.categories'))
@section('content')
<div class="page-heading"><div><div class="eyebrow">{{ __('ui.categories') }} / {{ __('ui.new') }}</div><h1>{{ __('ui.add_category') }}</h1></div><a class="button button-outline" href="{{ route('categories.index') }}">← {{ __('ui.back') }}</a></div>
<div class="surface-card form-card"><form method="POST" action="{{ route('categories.store') }}">@csrf @include('categories._form')<div class="form-actions"><a class="button button-outline" href="{{ route('categories.index') }}">{{ __('ui.cancel') }}</a><button class="button button-primary" type="submit">{{ __('ui.save') }}</button></div></form></div>
@endsection
