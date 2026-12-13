@extends('layouts.admin')
@section('title', 'Media library')
@section('content')
<div class="page-head"><div><h1>Media library</h1><p class="muted">{{ number_format($files->total()) }} files, {{ number_format($usedBytes / 1048576, 1) }} MB stored.</p></div></div>
<form class="row g12 wrap mb24" method="GET">
  <input class="input" style="max-width:260px" type="search" name="q" value="{{ $filters['q'] }}" placeholder="Search file name" aria-label="Search">
  <select class="select" style="max-width:150px" name="kind" aria-label="Type"><option value="">All types</option>@foreach(['image', 'video', 'audio', 'document'] as $k)<option value="{{ $k }}" @selected($filters['kind'] === $k)>{{ ucfirst($k) }}</option>@endforeach</select>
  <select class="select" style="max-width:150px" name="owner" aria-label="Owner"><option value="">Everyone</option>@foreach(['admin', 'user', 'system'] as $o)<option value="{{ $o }}" @selected($filters['owner'] === $o)>{{ ucfirst($o) }}</option>@endforeach</select>
  <select class="select" style="max-width:170px" name="purpose" aria-label="Purpose"><option value="">Any purpose</option>@foreach($purposes as $p)<option value="{{ $p }}" @selected($filters['purpose'] === $p)>{{ $p }}</option>@endforeach</select>
  <button class="btn btn--dark" type="submit">Filter</button>
</form>
@if($files->isEmpty())<div class="card"><x-empty icon="folder-open" title="No files" /></div>@else
<div class="media-grid">
@foreach($files as $f)
  <div class="media-card"><div class="media-card__thumb">@if($f->kind === 'image')<img src="{{ $f->url() }}" alt="" loading="lazy">@elseif($f->kind === 'video')<x-icon name="video" :size="32" />@elseif($f->kind === 'audio')<x-icon name="headphones" :size="32" />@else<x-icon name="file-text" :size="32" />@endif</div>
    <div class="media-card__meta"><strong title="{{ $f->original_name }}">{{ $f->original_name }}</strong>
      <span class="muted">{{ number_format($f->size / 1048576, 1) }} MB - {{ $f->owner_type }}</span>
      @if(isset($inUse[$f->getKey()]))<span class="badge badge--info mt8">In use: {{ $inUse[$f->getKey()] }}</span>
      @else<form class="mt8" method="POST" action="{{ route('admin.media.destroy', $f, false) }}" data-confirm="Delete this file permanently?">@csrf @method('DELETE')<button class="btn btn--sm btn--ghost" type="submit"><x-icon name="trash" :size="14" /> Delete</button></form>@endif
    </div></div>
@endforeach
</div>{{ $files->links() }}@endif
@endsection
