@extends('layouts.marketing')
@section('title', setting('seo.templates.title', __('Flyer and ad templates')))
@section('description', setting('seo.templates.description', __('Ready-made flyer and ad templates for sales, launches, events, food, fashion, real estate and more.')))
@section('canonical', site_url('/templates'))

@section('content')
<section class="hero">
  <div class="container"><div class="hero__inner">
    <span class="eyebrow"><x-icon name="layout" :size="16" /> {{ __('Templates') }}</span>
    <h1 class="display" style="font-size:clamp(2.2rem,6vw,4.2rem)">{{ __('Start from a design that already works') }}</h1>
    <p class="lead" style="max-width:660px">{{ __('Pick a template, add your photo, price and phone number, and download every size.') }}</p>
    <div class="media-frame" style="width:min(560px,100%);--ar:4/3;border-radius:var(--r-xl)"><x-site-media key="templates.hero.art" icon="layout" ar="4/3" :eager="true" alt="" /></div>
  </div></div>
</section>
<section class="section--tight">
  <div class="container">
    <div class="chips mb24" role="navigation" aria-label="{{ __('Categories') }}">
      <a class="chip {{ $active === null ? 'is-active' : '' }}" href="{{ route('templates.index') }}">{{ __('All') }}</a>
      @foreach($categories as $c)<a class="chip {{ $active === $c ? 'is-active' : '' }}" href="{{ route('templates.index', ['category' => $c]) }}">{{ $c }}</a>@endforeach
    </div>
    @if($templates->isEmpty())
      <x-empty icon="layout" :title="__('No templates here yet')" :text="__('Check back soon or pick another category.')" />
    @else
      <div class="grid cols-4">
        @foreach($templates as $tpl)
          <a class="tpl-card" href="{{ app_route('register') }}">
            <div class="tpl-card__media"><x-site-media :key="'template.'.$tpl->slug.'.preview'" icon="layout" ar="4/5" :alt="$tpl->name" /></div>
            <div class="row between g8"><div><strong>{{ $tpl->name }}</strong><div class="small muted">{{ $tpl->category }}</div></div>@if($tpl->tier !== 'free')<span class="badge badge--info">{{ __('Pro') }}</span>@endif</div>
          </a>
        @endforeach
      </div>
    @endif
  </div>
</section>
<section class="section--tight"><div class="container"><div class="cta-band"><h2 class="h1">{{ __('Use a template in minutes') }}</h2><a class="btn btn--primary btn--lg" href="{{ app_route('register') }}">{{ __('Start free') }}</a></div></div></section>
@endsection
