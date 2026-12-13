@extends('layouts.admin')
@section('title', 'Legal documents')
@section('content')
<div class="page-head"><div><h1>Legal documents</h1><p class="muted">Publishing creates a new version and keeps the old ones. New sign-ups accept the version that is current.</p></div></div>
<div class="table-wrap"><table class="table table--stack"><thead><tr><th>Document</th><th>Version</th><th>Published</th><th></th></tr></thead><tbody>
  @foreach($docs as $d)<tr><td data-label="Document"><a class="row-link" href="{{ route('admin.legal.edit', $d->slug, false) }}">{{ $d->title }}</a></td><td data-label="Version">v{{ $d->version }} <span class="muted small">({{ $counts[$d->slug] ?? 1 }} total)</span></td><td data-label="Published">{{ $d->published_at?->format('j M Y') }}</td><td><a class="btn btn--sm btn--outline" href="{{ route('admin.legal.edit', $d->slug, false) }}">Edit</a></td></tr>@endforeach
</tbody></table></div>
@endsection
