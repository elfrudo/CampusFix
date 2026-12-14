@extends('layouts.app')
@section('title', __('ui.edit_category'))
@section('section_title', __('ui.categories'))
@section('content')
<div class="page-heading"><div><div class="eyebrow">{{ __('ui.categories') }} / {{ __('ui.edit') }}</div><h1>{{ __('ui.edit_category') }}</h1></div><a class="button button-outline" href="{{ route('categories.index') }}">← {{ __('ui.back') }}</a></div>
<div class="surface-card form-card"><form method="POST" action="{{ route('categories.update',$category) }}">@csrf @method('PUT') @include('categories._form')<div class="form-actions"><a class="button button-outline" href="{{ route('categories.index') }}">{{ __('ui.cancel') }}</a><button class="button button-primary" type="submit">{{ __('ui.save_changes') }}</button></div></form></div>
@endsection
