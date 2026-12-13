@extends('layouts.marketing')
@section('title', $tool->name)
@section('description', $tool->summary)
@section('canonical', site_url('/tools/'.$tool->slug))

@section('content')
<section class="hero">
  <div class="container">
    <div class="breadcrumb" style="justify-content:center"><a href="{{ route('tools.index') }}">{{ __('Tools') }}</a><x-icon name="chevron-right" :size="14" class="arrow-flip" /><span>{{ $label }}</span></div>
    <div class="hero__inner">
      <span class="icon-chip icon-chip--lg"><x-icon :name="$tool->icon" :size="28" /></span>
      <h1 class="display" style="font-size:clamp(2.2rem,6vw,4rem)">{{ $tool->name }}</h1>
      <p class="lead" style="max-width:680px">{{ $tool->summary }}</p>
      @unless($tool->available)<span class="badge badge--warn">{{ __('Coming soon') }}</span>@endunless
      <div class="hero__cta">
        <a class="btn btn--primary btn--lg" href="{{ app_route('register') }}">{{ $tool->available ? __('Try it free') : __('Create a free account') }}</a>
        <a class="btn btn--outline btn--lg" href="{{ route('pricing') }}">{{ __('See pricing') }}</a>
      </div>
    </div>
    <div class="hero__stage"><div class="showcase" style="grid-template-columns:1fr"><div class="showcase__main" style="aspect-ratio:16/9"><x-site-media :key="'tool.'.$tool->slug.'.hero'" :icon="$tool->icon" ar="16/9" :eager="true" :alt="$tool->name" /></div></div></div>
  </div>
</section>
<section class="section--tight">
  <div class="container container--narrow"><div class="prose">{!! $body !!}</div></div>
</section>
@if($related->isNotEmpty())
<section class="section--tight"><div class="container">
  <h2 class="h2 mb24">{{ __('More in :cat', ['cat' => $label]) }}</h2>
  <div class="grid cols-3">@foreach($related as $t)
    <a class="tool-card" href="{{ route('tools.show', $t->slug) }}"><div class="tool-card__media"><x-site-media :key="'tool.'.$t->slug.'.card'" :icon="$t->icon" ar="16/10" :alt="$t->name" /></div><div class="tool-card__body"><h3>{{ $t->name }}</h3><p>{{ $t->summary }}</p></div></a>
  @endforeach</div>
</div></section>
@endif
<section class="section--tight"><div class="container"><div class="cta-band"><h2 class="h1">{{ __('Ready to try :tool?', ['tool' => $tool->name]) }}</h2><a class="btn btn--primary btn--lg" href="{{ app_route('register') }}">{{ __('Start free') }}</a></div></div></section>
@endsection
