@extends('layouts.marketing')
@section('title', setting('seo.tools.title', __('AI tools for photos, videos and clips')))
@section('description', setting('seo.tools.description', __('Background remover, scene maker, flyer maker, script to video, audio to video, AI clipper and more in one studio.')))
@section('canonical', site_url('/tools'))

@section('content')
<section class="hero">
  <div class="container"><div class="hero__inner">
    <span class="eyebrow"><x-icon name="sparkles" :size="16" /> {{ __('AI tools') }}</span>
    <h1 class="display" style="font-size:clamp(2.2rem,6vw,4.2rem)">{{ __('One studio. Every tool you need.') }}</h1>
    <p class="lead" style="max-width:680px">{{ __('Photos, ads, videos, clips and recordings share one library and one credit balance.') }}</p>
    <div class="media-frame" style="width:min(680px,100%);--ar:16/9;border-radius:var(--r-xl)"><x-site-media key="tools.hero.art" icon="sparkles" ar="16/9" :eager="true" alt="" /></div>
  </div></div>
</section>
@foreach($groups as $cat => $tools)
<section class="section--tight" id="{{ $cat }}">
  <div class="container">
    <h2 class="h2 mb24">{{ __($labels[$cat] ?? ucfirst($cat)) }}</h2>
    <div class="grid cols-3">
      @foreach($tools as $t)
        <a class="tool-card" href="{{ route('tools.show', $t->slug) }}">
          <div class="tool-card__media"><x-site-media :key="'tool.'.$t->slug.'.card'" :icon="$t->icon" ar="16/10" :alt="$t->name" />@unless($t->available)<span class="badge tool-card__tag">{{ __('Soon') }}</span>@endunless</div>
          <div class="tool-card__body"><h3>{{ $t->name }}</h3><p>{{ $t->summary }}</p></div>
        </a>
      @endforeach
    </div>
  </div>
</section>
@endforeach
<section class="section--tight"><div class="container"><div class="cta-band"><h2 class="h1">{{ __('Try them free') }}</h2><p>{{ __('Create a free account and get credits to test the photo tools.') }}</p><a class="btn btn--primary btn--lg" href="{{ app_route('register') }}">{{ __('Start free') }}</a></div></div></section>
@endsection
