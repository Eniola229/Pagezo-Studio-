@extends('layouts.app')
@section('title', __('Home'))
@section('content')
<div class="welcome">
  <h1>{{ __('Welcome, :name', ['name' => \Illuminate\Support\Str::of($user->name)->before(' ')]) }}</h1>
  <p class="lead mt8">{{ __('What would you like to create today?') }}</p>
</div>

<div class="onboard">
  @foreach($steps as $i => $s)
    <a class="onboard__card {{ $s['done'] ? 'is-done' : '' }}" href="{{ $s['url'] }}">
      <span class="onboard__num">@if($s['done'])<x-icon name="check" :size="16" />@else{{ $i + 1 }}@endif</span>
      <strong class="card__title">{{ $s['title'] }}</strong>
      <span class="small muted">{{ $s['text'] }}</span>
    </a>
  @endforeach
</div>

<div class="row-head"><h2>{{ __('My files') }}</h2><a class="link-arrow" href="{{ route('app.library.index', [], false) }}">{{ __('Open library') }} <x-icon name="arrow-right" :size="16" /></a></div>
@if($files->isEmpty())
  <div class="card"><x-empty icon="image" :title="__('Nothing here yet')" :text="__('Upload a photo, video or audio file and it will show up here.')"><a class="btn btn--primary mt16" href="{{ route('app.library.index', [], false) }}">{{ __('Upload a file') }}</a></x-empty></div>
@else
  <div class="media-grid">
    @foreach($files as $f)
      <div class="media-card"><div class="media-card__thumb">
        @if($f->kind === 'image')<img src="{{ $f->url() }}" alt="" loading="lazy">@elseif($f->kind === 'video')<x-icon name="video" :size="32" />@else<x-icon name="headphones" :size="32" />@endif
      </div><div class="media-card__meta"><strong>{{ $f->original_name }}</strong><span class="muted">{{ $f->created_at->diffForHumans() }}</span></div></div>
    @endforeach
  </div>
@endif

<div class="row-head"><h2>{{ __('Apps') }}</h2><a class="link-arrow" href="{{ route('app.tools.index', [], false) }}">{{ __('See all') }} <x-icon name="arrow-right" :size="16" /></a></div>
<div class="hscroll">
  @foreach($tools as $t)
    <a class="app-tile" href="{{ route('app.tools.index', [], false) }}#{{ $t->slug }}">
      <div class="app-tile__media"><x-site-media :key="'tool.'.$t->slug.'.card'" :icon="$t->icon" ar="16/10" /></div>
      <div class="app-tile__body"><strong>{{ $t->name }}</strong>@unless($t->available) <span class="badge">{{ __('Soon') }}</span>@endunless<p>{{ $t->summary }}</p></div>
    </a>
  @endforeach
</div>
@endsection
