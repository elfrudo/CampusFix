@extends('layouts.app')
@section('title', __('ui.categories'))
@section('section_title', __('ui.categories'))
@section('content')
<div class="page-heading"><div><div class="eyebrow">CAMPUSFIX / ADMIN</div><h1>{{ __('ui.categories') }}</h1><p>{{ __('ui.category_list_desc') }}</p></div><a class="button button-primary" href="{{ route('categories.create') }}">+ {{ __('ui.add_category') }}</a></div>
<div class="surface-card table-card"><div class="table-scroll"><table class="data-table"><thead><tr><th>{{ __('ui.name') }}</th><th>{{ __('ui.description') }}</th><th>{{ __('ui.ticket_count') }}</th><th>{{ __('ui.state') }}</th><th>{{ __('ui.actions') }}</th></tr></thead><tbody>
@forelse($categories as $category)<tr><td><strong>{{ $category->name }}</strong></td><td>{{ \Illuminate\Support\Str::limit($category->description, 75) ?: '—' }}</td><td>{{ $category->tickets_count }}</td><td><span class="pill {{ $category->is_active ? 'status-resolved':'status-cancelled' }}">{{ $category->is_active ? __('ui.active') : __('ui.inactive') }}</span></td><td><div class="table-actions"><a class="table-link" href="{{ route('categories.edit',$category) }}">{{ __('ui.edit') }}</a><form method="POST" action="{{ route('categories.toggle',$category) }}">@csrf @method('PATCH')<button type="submit" class="text-button">{{ $category->is_active ? __('ui.deactivate') : __('ui.activate') }}</button></form><form method="POST" action="{{ route('categories.destroy',$category) }}">@csrf @method('DELETE')<button class="text-button text-danger" type="submit" onclick="return confirm('{{ __('ui.confirm_delete_category') }}')">{{ __('ui.delete') }}</button></form></div></td></tr>
@empty<tr><td colspan="5"><div class="empty-state"><h3>{{ __('ui.no_categories') }}</h3></div></td></tr>@endforelse
</tbody></table></div>
@if($categories->hasPages())<div class="pagination-wrap">{{ $categories->links() }}</div>@endif
</div>
@endsection
