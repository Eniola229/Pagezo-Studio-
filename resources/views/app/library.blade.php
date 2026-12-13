@extends('layouts.app')
@section('title', __('Library'))
@section('content')
<div class="page-head"><div><h1>{{ __('Library') }}</h1><p class="muted">{{ number_format($used / 1048576, 1) }} MB / {{ number_format($quota / 1048576) }} MB {{ __('used') }}</p></div>
  <div class="seg" role="group">
    <a href="{{ route('app.library.index', [], false) }}" class="{{ ! $kind ? 'is-active' : '' }}">{{ __('All') }}</a>
    <a href="{{ route('app.library.index', ['kind' => 'image'], false) }}" class="{{ $kind === 'image' ? 'is-active' : '' }}">{{ __('Images') }}</a>
    <a href="{{ route('app.library.index', ['kind' => 'video'], false) }}" class="{{ $kind === 'video' ? 'is-active' : '' }}">{{ __('Videos') }}</a>
    <a href="{{ route('app.library.index', ['kind' => 'audio'], false) }}" class="{{ $kind === 'audio' ? 'is-active' : '' }}">{{ __('Audio') }}</a>
  </div></div>
<x-uploader endpoint="/uploads" purpose="library" :multiple="true" :max-mb="$maxMb" accept="image/*,video/*,audio/*" />
<div class="mt32">
@if($files->isEmpty())
  <div class="card"><x-empty icon="folder-open" :title="__('Your library is empty')" :text="__('Files you upload will appear here.')" /></div>
@else
  <div class="media-grid">
    @foreach($files as $f)
      <div class="media-card">
        <div class="media-card__thumb">
          @if($f->kind === 'image')<img src="{{ $f->url() }}" alt="" loading="lazy">
          @elseif($f->kind === 'video')<video src="{{ $f->url() }}" preload="metadata" muted></video>
          @else<x-icon name="headphones" :size="36" />@endif
        </div>
        <div class="media-card__meta">
          <strong title="{{ $f->original_name }}">{{ $f->original_name }}</strong>
          <div class="row between"><span class="muted">{{ number_format($f->size / 1048576, 1) }} MB</span>
            <form method="POST" action="{{ route('app.library.destroy', $f, false) }}" data-confirm="{{ __('Delete this file for good?') }}">@csrf @method('DELETE')<button class="btn btn--ghost btn--icon btn--sm" type="submit" aria-label="{{ __('Delete') }}"><x-icon name="trash" :size="16" /></button></form></div>
        </div>
      </div>
    @endforeach
  </div>
  {{ $files->links() }}
@endif
</div>
@endsection
