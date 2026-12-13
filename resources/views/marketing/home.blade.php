@extends('layouts.marketing')
@section('title', setting('seo.home.title', __('AI product photos, ads and videos')))
@section('description', setting('seo.home.description', __('Pagezo turns a phone photo, a script or a long video into finished product photos, flyers and ready-to-post videos.')))
@section('canonical', site_url('/'))

@section('content')
{{-- Hero --}}
<section class="hero">
  <div class="container">
    <div class="hero__inner">
      <span class="eyebrow"><x-icon name="sparkles" :size="16" /> {{ __('Photos, ads and videos in one studio') }}</span>
      <h1 class="display">{{ __('Turn a phone photo into') }} <span class="gradient-text">{{ __('a finished ad') }}</span></h1>
      <p class="lead" style="max-width:720px">{{ __('Make product photos, flyers with exact prices, launch videos and short clips. No studio, no designer, no editing skills.') }}</p>
      <div class="hero__cta">
        <a class="btn btn--primary btn--lg" href="{{ app_route('register') }}">{{ __('Start free') }} <x-icon name="arrow-right" :size="18" class="arrow-flip" /></a>
        <a class="btn btn--outline btn--lg" href="{{ route('tools.index') }}"><x-icon name="play" :size="18" /> {{ __('See what it can do') }}</a>
      </div>
      <div class="hero__note">
        <span><x-icon name="check" :size="16" /> {{ __('Free credits to start') }}</span>
        <span><x-icon name="check" :size="16" /> {{ __('Works on your phone') }}</span>
        <span><x-icon name="check" :size="16" /> {{ __('Prices in your currency') }}</span>
      </div>
    </div>
    <div class="hero__stage">
      <div class="showcase">
        <div class="showcase__main"><x-site-media key="home.hero.center" icon="play" ar="16/10" :eager="true" :alt="__('Pagezo studio in action')" /></div>
        <div class="showcase__side">
          <div><x-site-media key="home.hero.left" icon="image" :alt="__('Product photo result')" /></div>
          <div><x-site-media key="home.hero.right" icon="film" :alt="__('Product video result')" /></div>
        </div>
      </div>
    </div>
  </div>
</section>

{{-- Trust strip: facts about the product, no invented logos or numbers --}}
<section class="section--tight">
  <div class="container"><div class="trust">
    <span><x-icon name="shield-check" :size="18" /> {{ __('Exact prices and phone numbers on every flyer') }}</span>
    <span><x-icon name="badge-check" :size="18" /> {{ __('Your product is never altered') }}</span>
    <span><x-icon name="smartphone" :size="18" /> {{ __('Sizes for WhatsApp, Instagram and more') }}</span>
    <span><x-icon name="languages" :size="18" /> {{ __('Available in several languages') }}</span>
  </div></div>
</section>

{{-- AI tools --}}
<section class="section">
  <div class="container">
    <div class="panel tone-surface">
      <div class="section-head">
        <span class="eyebrow">{{ __('AI tools') }}</span>
        <h2 class="h1">{{ __('Everything you need to create and post') }}</h2>
        <p class="lead">{{ __('Photo, video and clipping tools that share one library and one credit balance.') }}</p>
      </div>
      <div class="grid cols-4">
        @foreach($tools->take(8) as $t)
          <a class="tool-card" href="{{ route('tools.show', $t->slug) }}">
            <div class="tool-card__media">
              <x-site-media :key="'tool.'.$t->slug.'.card'" :icon="$t->icon" ar="16/10" :alt="$t->name" />
              @unless($t->available)<span class="badge tool-card__tag">{{ __('Soon') }}</span>@endunless
            </div>
            <div class="tool-card__body"><h3>{{ $t->name }}</h3><p>{{ $t->summary }}</p></div>
          </a>
        @endforeach
      </div>
      <div class="center mt32"><a class="btn btn--dark" href="{{ route('tools.index') }}">{{ __('Explore all tools') }} <x-icon name="arrow-right" :size="18" class="arrow-flip" /></a></div>
    </div>
  </div>
</section>

{{-- Feature spotlights --}}
<section class="section">
  <div class="container stack g48">
    <div class="split">
      <div class="stack g16">
        <span class="icon-chip icon-chip--lg"><x-icon name="scissors" :size="26" /></span>
        <h2 class="h1">{{ __('One long video. Ten short clips.') }}</h2>
        <p class="lead">{{ __('Drop in a podcast, a livestream replay or a talk. Pagezo finds the strongest moments, follows the speaker, and adds animated captions.') }}</p>
        <ul class="checklist">
          <li><x-icon name="check-circle" :size="20" /> {{ __('Suggested clips on a timeline you can trim') }}</li>
          <li><x-icon name="check-circle" :size="20" /> {{ __('9:16, 1:1 and 16:9 exports') }}</li>
          <li><x-icon name="check-circle" :size="20" /> {{ __('A title and caption written for each clip') }}</li>
        </ul>
        <div><a class="link-arrow" href="{{ route('tools.show', 'ai-clipper') }}">{{ __('Learn about the clipper') }} <x-icon name="arrow-right" :size="16" /></a></div>
      </div>
      <div class="split__media" style="aspect-ratio:1/1"><x-site-media key="home.feature.clipper" icon="scissors" ar="1/1" :alt="__('Long video turning into short clips')" /></div>
    </div>

    <div class="split split--rev">
      <div class="stack g16">
        <span class="icon-chip icon-chip--lg icon-chip--peach"><x-icon name="headphones" :size="26" /></span>
        <h2 class="h1">{{ __('Turn audio into a video people watch') }}</h2>
        <p class="lead">{{ __('A voice note, a sermon, a podcast teaser or a song becomes a captioned video with a waveform or an avatar.') }}</p>
        <ul class="checklist">
          <li><x-icon name="check-circle" :size="20" /> {{ __('Upload an MP3, WAV or M4A') }}</li>
          <li><x-icon name="check-circle" :size="20" /> {{ __('Synced animated captions') }}</li>
          <li><x-icon name="check-circle" :size="20" /> {{ __('Your brand colours and logo') }}</li>
        </ul>
        <div><a class="link-arrow" href="{{ route('tools.show', 'audio-to-video') }}">{{ __('Learn about audio to video') }} <x-icon name="arrow-right" :size="16" /></a></div>
      </div>
      <div class="split__media"><x-site-media key="home.feature.audio" icon="waveform" ar="4/3" :alt="__('Audio becoming a captioned video')" /></div>
    </div>

    <div class="split">
      <div class="stack g16">
        <span class="icon-chip icon-chip--lg icon-chip--sky"><x-icon name="video" :size="26" /></span>
        <h2 class="h1">{{ __('Record it. We polish it.') }}</h2>
        <p class="lead">{{ __('Record your camera or screen in the browser. Pagezo removes filler words and long pauses, then adds captions, titles and music.') }}</p>
        <ul class="checklist">
          <li><x-icon name="check-circle" :size="20" /> {{ __('Built-in teleprompter') }}</li>
          <li><x-icon name="check-circle" :size="20" /> {{ __('Compare the original and the edit side by side') }}</li>
          <li><x-icon name="check-circle" :size="20" /> {{ __('Website demos with zoom and cursor highlight') }}</li>
        </ul>
        <div><a class="link-arrow" href="{{ route('tools.show', 'recorder') }}">{{ __('Learn about record and polish') }} <x-icon name="arrow-right" :size="16" /></a></div>
      </div>
      <div class="split__media"><x-site-media key="home.feature.recorder" icon="clapperboard" ar="4/3" :alt="__('A raw recording becoming a polished video')" /></div>
    </div>

    <div class="panel tone-peach">
      <div class="section-head" style="margin-bottom:28px">
        <h2 class="h1">{{ __('From dim phone photo to studio shot') }}</h2>
        <p class="lead">{{ __('Same product, same colour, same logo. Only the lighting and the scene change.') }}</p>
      </div>
      <div class="grid cols-2" style="max-width:820px;margin-inline:auto">
        <figure style="margin:0"><div class="media-frame" style="--ar:4/5"><x-site-media key="home.before" icon="image" ar="4/5" :alt="__('Original phone photo')" /></div><figcaption class="center strong mt8">{{ __('Before') }}</figcaption></figure>
        <figure style="margin:0"><div class="media-frame" style="--ar:4/5"><x-site-media key="home.after" icon="sparkles" ar="4/5" :alt="__('Finished product photo')" /></div><figcaption class="center strong mt8">{{ __('After') }}</figcaption></figure>
      </div>
    </div>
  </div>
</section>

{{-- How it works --}}
<section class="section">
  <div class="container">
    <div class="section-head"><span class="eyebrow">{{ __('How it works') }}</span><h2 class="h1">{{ __('Three steps. A few minutes.') }}</h2></div>
    <div class="grid cols-3">
      @foreach([
        ['home.how.1', 'upload', __('Upload or write'), __('Add a phone photo, a script, a long video or an audio file.')],
        ['home.how.2', 'palette', __('Choose the look'), __('Pick a template, style, avatar, voice, size or clip length. See the credit cost first.')],
        ['home.how.3', 'download', __('Download and post'), __('Get every size ready for WhatsApp, Instagram, TikTok, YouTube Shorts and marketplaces.')],
      ] as [$slot, $icon, $title, $text])
        <div class="card stack g16">
          <div class="media-frame" style="--ar:4/3"><x-site-media :key="$slot" :icon="$icon" ar="4/3" :alt="$title" /></div>
          <div><h3 class="h3">{{ $title }}</h3><p class="muted mt8">{{ $text }}</p></div>
        </div>
      @endforeach
    </div>
  </div>
</section>

{{-- Who it is for --}}
<section class="section--tight">
  <div class="container">
    <div class="panel tone-lilac">
      <div class="section-head"><span class="eyebrow">{{ __('Who it is for') }}</span><h2 class="h1">{{ __('Made for people who create every week') }}</h2></div>
      <div class="grid" style="grid-template-columns:repeat(auto-fit,minmax(200px,1fr))">
        @foreach([
          ['home.audience.sellers', __('Sellers'), __('Clean photos and flyers for WhatsApp and Instagram.')],
          ['home.audience.founders', __('Founders'), __('Launch videos and product demos without a video team.')],
          ['home.audience.creators', __('Creators and clippers'), __('Turn long videos and podcasts into short clips.')],
          ['home.audience.agencies', __('Agencies'), __('Many brands and teammates in one workspace.')],
          ['home.audience.community', __('Churches, NGOs and schools'), __('Announcements, appeals and event flyers.')],
        ] as [$slot, $title, $text])
          <div class="card stack g12">
            <div class="media-frame" style="--ar:1/1"><x-site-media :key="$slot" icon="users" ar="1/1" :alt="$title" /></div>
            <h3 class="h3">{{ $title }}</h3><p class="small muted">{{ $text }}</p>
          </div>
        @endforeach
      </div>
    </div>
  </div>
</section>

{{-- Templates --}}
@if($templates->isNotEmpty())
<section class="section">
  <div class="container">
    <div class="row between wrap g16 mb24"><div><span class="eyebrow">{{ __('Templates') }}</span><h2 class="h1 mt16">{{ __('Start from a ready-made design') }}</h2></div><a class="link-arrow" href="{{ route('templates.index') }}">{{ __('Browse all templates') }} <x-icon name="arrow-right" :size="16" /></a></div>
    <div class="grid cols-4">
      @foreach($templates->take(4) as $tpl)
        <a class="tpl-card" href="{{ route('templates.index', ['category' => $tpl->category]) }}">
          <div class="tpl-card__media"><x-site-media :key="'template.'.$tpl->slug.'.preview'" icon="layout" ar="4/5" :alt="$tpl->name" /></div>
          <div><strong>{{ $tpl->name }}</strong><div class="small muted">{{ $tpl->category }}</div></div>
        </a>
      @endforeach
    </div>
  </div>
</section>
@endif

{{-- Pricing teaser --}}
<section class="section--tight">
  <div class="container">
    <div class="section-head"><span class="eyebrow">{{ __('Pricing') }}</span><h2 class="h1">{{ __('Start free. Pay when you grow.') }}</h2><p class="lead">{{ __('Prices are shown in your currency. Every job shows its credit cost before you run it.') }}</p></div>
    <div class="plans">
      @foreach($plans as $plan)
        <div class="plan {{ $plan->badge ? 'plan--featured' : '' }}">
          @if($plan->badge)<span class="badge badge--coral plan__badge">{{ $plan->badge }}</span>@endif
          <div><h3 class="h3">{{ $plan->name }}</h3><p class="small muted mt8">{{ $plan->description }}</p></div>
          <div class="plan__price"><span class="plan__amount">{{ $plan->usd_monthly_cents === 0 ? __('Free') : money($plan->usd_monthly_cents) }}</span>@if($plan->usd_monthly_cents > 0)<span class="muted">/ {{ __('month') }}</span>@endif</div>
          <p class="small strong">{{ number_format($plan->credits_per_period) }} {{ $plan->credits_one_time ? __('credits to start') : __('credits per month') }}</p>
          <a class="btn {{ $plan->badge ? 'btn--primary' : 'btn--outline' }}" href="{{ app_route('register') }}">{{ $plan->usd_monthly_cents === 0 ? __('Start free') : __('Choose :plan', ['plan' => $plan->name]) }}</a>
        </div>
      @endforeach
    </div>
    <div class="center mt32"><a class="link-arrow" href="{{ route('pricing') }}">{{ __('Compare every feature') }} <x-icon name="arrow-right" :size="16" /></a></div>
  </div>
</section>

@if($testimonials->isNotEmpty())
<section class="section">
  <div class="container">
    <div class="section-head"><h2 class="h1">{{ __('What customers say') }}</h2></div>
    <div class="grid cols-3">
      @foreach($testimonials as $q)
        <figure class="card" style="margin:0">
          @if($q->rating)<div class="row g4" style="color:var(--warn)" aria-label="{{ $q->rating }} / 5">@for($i = 0; $i < $q->rating; $i++)<x-icon name="star" :size="16" />@endfor</div>@endif
          <blockquote style="margin:12px 0 16px;color:var(--text-2)">{{ $q->quote }}</blockquote>
          <figcaption><strong>{{ $q->name }}</strong>@if($q->role)<div class="small muted">{{ $q->role }}</div>@endif</figcaption>
        </figure>
      @endforeach
    </div>
  </div>
</section>
@endif

{{-- FAQ --}}
@if($faqs->isNotEmpty())
<section class="section">
  <div class="container faq-layout">
    <div class="faq-layout__head"><span class="eyebrow">{{ __('FAQ') }}</span><h2 class="h1 mt16">{{ __('Questions, answered') }}</h2><p class="lead mt16">{{ __('Cannot find what you need? Visit the help centre or contact us.') }}</p><div class="row g12 mt24 wrap"><a class="btn btn--dark" href="{{ route('help.index') }}">{{ __('Help centre') }}</a><a class="btn btn--outline" href="{{ route('contact') }}">{{ __('Contact us') }}</a></div></div>
    <div class="faq">
      @foreach($faqs as $f)
        <details @if($loop->first) open @endif><summary>{{ $f->question }} <x-icon name="chevron-down" :size="20" /></summary><div class="faq__a">{{ $f->answer }}</div></details>
      @endforeach
    </div>
  </div>
</section>
@endif

{{-- Closing CTA --}}
<section class="section--tight">
  <div class="container">
    <div class="cta-band">
      <h2 class="h1">{{ __('Make your first ad today') }}</h2>
      <p>{{ __('Create a free account and get credits to try every photo tool.') }}</p>
      <a class="btn btn--primary btn--lg" href="{{ app_route('register') }}">{{ __('Start free') }}</a>
    </div>
  </div>
</section>

<script type="application/ld+json" nonce="{{ $cspNonce ?? '' }}">{!! json_encode(['@context' => 'https://schema.org', '@type' => 'Organization', 'name' => $brand['name'], 'url' => site_url('/'), 'logo' => $brand['logo_light'] ?? null], JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_AMP) !!}</script>
@endsection
