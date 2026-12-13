@extends('layouts.app')
@section('title', __('Create'))
@section('content')
<div class="page-head"><div><h1>{{ __('Create') }}</h1><p class="muted">{{ __('Pick a tool to get started. Tools marked Soon are on their way.') }}</p></div></div>
@foreach($groups as $key => $label)
  @if(isset($tools[$key]))
    <div class="row-head"><h2>{{ $label }}</h2></div>
    <div class="grid auto-grid">
      @foreach($tools[$key] as $t)
        <div class="card" id="{{ $t->slug }}">
          <span class="icon-chip mb16"><x-icon :name="$t->icon" :size="22" /></span>
          <div class="card__title">{{ $t->name }} @unless($t->available)<span class="badge">{{ __('Soon') }}</span>@endunless</div>
          <p class="small muted">{{ $t->summary }}</p>
          <a class="link-arrow small mt16" href="{{ site_url('/tools/'.$t->slug) }}" target="_blank" rel="noopener">{{ __('Learn more') }} <x-icon name="arrow-up-right" :size="14" /></a>
        </div>
      @endforeach
    </div>
  @endif
@endforeach
@endsection
