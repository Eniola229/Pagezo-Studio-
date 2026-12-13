@extends('layouts.marketing')
@section('title', setting('seo.about.title') ?: __('About'))
@section('description', setting('seo.about.description') ?: __('We make professional photos, ads and videos possible for everyone.'))
@section('content')
<section class="hero"><div class="container"><div class="hero__inner">
  <span class="eyebrow">{{ __('About us') }}</span>
  <h1 class="display">{{ __('Great content should not need a studio.') }}</h1>
  <p class="lead" style="max-width:62ch">{{ __(':app turns a phone photo, a script or a long video into finished product photos, ads and clips, so one person can do the work of a small creative team.', ['app' => $brand['name']]) }}</p>
</div>
<div class="hero__stage"><div class="media-frame" style="--ar:21/9"><x-site-media key="about.hero" icon="sparkles" ar="21/9" /></div></div></div></section>
<section class="section"><div class="container">
  <div class="split"><div><h2 class="h2">{{ __('Why we built it') }}</h2><p class="lead mt16">{{ __('Small sellers, creators and teams need new content every week. A photographer, a designer and an editor cost too much and take too long. We wanted one place where the whole job gets done.') }}</p></div>
  <div class="split__media"><x-site-media key="about.story" icon="image" ar="4/3" /></div></div>
</div></section>
<section class="section--tight"><div class="container"><div class="grid cols-3">
  @foreach([['shield-check', __('Honest by design'), __('Prices and phone numbers are placed by code, so every digit is exactly what you typed.')], ['zap', __('Fast and simple'), __('From phone photo to finished ad in minutes, with the cost shown before you start.')], ['heart', __('Made for sellers'), __('Sizes for WhatsApp, Instagram and marketplaces, and prices in your own currency.')]] as [$i, $t, $d])
    <div class="card"><span class="icon-chip mb16"><x-icon :name="$i" :size="22" /></span><div class="card__title">{{ $t }}</div><p class="small muted">{{ $d }}</p></div>
  @endforeach
</div>
<div class="cta-band mt48"><h2 class="h2">{{ __('Try it free') }}</h2><p>{{ __('Create your account and make something in the next five minutes.') }}</p><a class="btn btn--primary btn--lg" href="{{ app_route('register') }}">{{ __('Get started') }}</a></div></div></section>
@endsection
