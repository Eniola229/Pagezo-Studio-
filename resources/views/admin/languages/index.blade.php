@extends('layouts.admin')
@section('title', 'Languages')
@section('content')
<div class="page-head"><div><h1>Languages</h1><p class="muted">These appear in the globe popup on the website and in the app. Text lives in <span class="mono">lang/CODE.json</span>.</p></div></div>
@if($missing)<div class="alert alert--warning"><x-icon name="alert-triangle" /><div>No translation file yet for: {{ implode(', ', $missing) }}. English shows until you add one.</div></div>@endif
<div class="stack g12">
@foreach($languages as $l)
  <form class="card row g12 wrap" method="POST" action="{{ route('admin.languages.update', $l, false) }}">@csrf @method('PUT')
    <input class="input" style="max-width:90px" value="{{ $l->code }}" disabled aria-label="Code">
    <input class="input" style="max-width:180px" name="name" value="{{ $l->name }}" required aria-label="Name">
    <input class="input" style="max-width:180px" name="native_name" value="{{ $l->native_name }}" required aria-label="Native name">
    <select class="select" style="max-width:110px" name="direction" aria-label="Direction"><option value="ltr" @selected($l->direction === 'ltr')>LTR</option><option value="rtl" @selected($l->direction === 'rtl')>RTL</option></select>
    <input class="input" style="max-width:80px" type="number" name="sort" value="{{ $l->sort }}" aria-label="Order">
    <label class="check"><input type="checkbox" name="active" value="1" @checked($l->active)> <span>Active</span></label>
    <label class="check"><input type="checkbox" name="is_default" value="1" @checked($l->is_default)> <span>Default</span></label>
    <button class="btn btn--sm btn--primary" type="submit">Save</button>
    @unless($l->is_default)<button class="btn btn--sm btn--ghost" type="submit" form="del-{{ $l->getKey() }}" aria-label="Delete"><x-icon name="trash" :size="16" /></button>@endunless
  </form>
  @unless($l->is_default)<form id="del-{{ $l->getKey() }}" method="POST" action="{{ route('admin.languages.destroy', $l, false) }}" data-confirm="Remove {{ $l->name }}?">@csrf @method('DELETE')</form>@endunless
@endforeach
</div>
<form class="card mt32 row g12 wrap" method="POST" action="{{ route('admin.languages.store', [], false) }}">@csrf
  <strong class="grow" style="flex-basis:100%">Add a language</strong>
  <input class="input" style="max-width:100px" name="code" placeholder="de" required aria-label="Code"><input class="input" style="max-width:180px" name="name" placeholder="German" required aria-label="Name"><input class="input" style="max-width:180px" name="native_name" placeholder="Deutsch" required aria-label="Native name">
  <select class="select" style="max-width:110px" name="direction" aria-label="Direction"><option value="ltr">LTR</option><option value="rtl">RTL</option></select>
  <button class="btn btn--primary" type="submit">Add</button>
</form>
@endsection
