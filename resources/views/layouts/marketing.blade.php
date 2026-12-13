<!DOCTYPE html>
<html lang="{{ $pz['locale'] ?? 'en' }}" dir="{{ $pz['dir'] ?? 'ltr' }}">
<head>
@include('partials.head')
<link rel="stylesheet" href="{{ pz_asset('css/site.css') }}">
@stack('head')
</head>
<body class="site-body">
<a class="skip-link" href="#main">{{ __('Skip to content') }}</a>

<header class="site-header">
  <div class="site-header__bar">
    <x-brand />
    <nav class="nav" aria-label="{{ __('Primary') }}">
      <div class="nav__item">
        <button type="button" class="nav__link" data-mega aria-expanded="false" aria-haspopup="true">{{ __('Tools') }} <x-icon name="chevron-down" :size="16" /></button>
        <div class="mega" role="menu">
          @foreach($navTools as $t)
            <a href="{{ route('tools.show', $t->slug) }}" role="menuitem">
              <span class="icon-chip icon-chip--sky"><x-icon :name="$t->icon" :size="20" /></span>
              <span><strong>{{ $t->name }} @unless($t->available)<span class="badge">{{ __('Soon') }}</span>@endunless</strong><span class="d">{{ $t->summary }}</span></span>
            </a>
          @endforeach
          <div class="mega__foot"><span class="small muted">{{ __('Everything you need to create ads, product photos and videos.') }}</span><a class="link-arrow" href="{{ route('tools.index') }}">{{ __('See all tools') }} <x-icon name="arrow-right" :size="16" /></a></div>
        </div>
      </div>
      <div class="nav__item"><a class="nav__link" href="{{ route('templates.index') }}">{{ __('Templates') }}</a></div>
      <div class="nav__item"><a class="nav__link" href="{{ route('pricing') }}">{{ __('Pricing') }}</a></div>
      <div class="nav__item"><a class="nav__link" href="{{ route('help.index') }}">{{ __('Help') }}</a></div>
      <div class="nav__item"><a class="nav__link" href="{{ route('about') }}">{{ __('About') }}</a></div>
    </nav>
    <div class="site-header__tools">
      @include('partials.globe-button')
      @auth<a class="btn btn--primary btn--sm" href="{{ app_route('app.home') }}">{{ __('Dashboard') }}</a>
      @else
        <a class="btn btn--ghost btn--sm hide-md hide-sm" href="{{ app_route('login') }}">{{ __('Log in') }}</a>
        <a class="btn btn--primary btn--sm" href="{{ app_route('register') }}">{{ __('Get started') }}</a>
      @endauth
      <button type="button" class="btn btn--ghost btn--icon btn--sm burger" data-mobile-nav aria-label="{{ __('Menu') }}" aria-controls="mobile-nav"><x-icon name="menu" /></button>
    </div>
  </div>
</header>

<div class="mobile-nav" id="mobile-nav">
  <div class="mobile-nav__top"><x-brand /><button type="button" class="btn btn--ghost btn--icon" data-mobile-nav aria-label="{{ __('Close menu') }}"><x-icon name="x" /></button></div>
  <a class="m-link" href="{{ route('tools.index') }}">{{ __('Tools') }} <x-icon name="chevron-right" :size="18" class="arrow-flip" /></a>
  <div class="m-sub">@foreach($navTools as $t)<a href="{{ route('tools.show', $t->slug) }}"><x-icon :name="$t->icon" :size="18" />{{ $t->name }}</a>@endforeach</div>
  <a class="m-link" href="{{ route('templates.index') }}">{{ __('Templates') }}</a>
  <a class="m-link" href="{{ route('pricing') }}">{{ __('Pricing') }}</a>
  <a class="m-link" href="{{ route('help.index') }}">{{ __('Help') }}</a>
  <a class="m-link" href="{{ route('about') }}">{{ __('About') }}</a>
  <div class="stack g12 mt24">
    @auth<a class="btn btn--primary btn--lg" href="{{ app_route('app.home') }}">{{ __('Dashboard') }}</a>
    @else<a class="btn btn--primary btn--lg" href="{{ app_route('register') }}">{{ __('Get started') }}</a><a class="btn btn--outline btn--lg" href="{{ app_route('login') }}">{{ __('Log in') }}</a>@endauth
  </div>
</div>

<main id="main">
  @include('components.flash')
  @yield('content')
</main>

<footer class="site-footer">
  <div class="container">
    <div class="footer-grid">
      <div>
        <x-brand />
        <p class="small mt16" style="max-width:34ch;color:#9AA9BF">{{ $brand['tagline'] }}</p>
        @php($soc = array_filter(['x' => setting('social.x'), 'instagram' => setting('social.instagram'), 'youtube' => setting('social.youtube'), 'linkedin' => setting('social.linkedin')]))
        @if($soc)<div class="socials">@foreach($soc as $n => $u)<a href="{{ $u }}" rel="noopener" target="_blank" aria-label="{{ ucfirst($n) }}"><x-icon name="external-link" :size="18" /></a>@endforeach</div>@endif
      </div>
      <div><h4>{{ __('Tools') }}</h4><ul>@foreach(array_slice($navTools, 0, 7) as $t)<li><a href="{{ route('tools.show', $t->slug) }}">{{ $t->name }}</a></li>@endforeach</ul></div>
      <div><h4>{{ __('Product') }}</h4><ul><li><a href="{{ route('templates.index') }}">{{ __('Templates') }}</a></li><li><a href="{{ route('pricing') }}">{{ __('Pricing') }}</a></li><li><a href="{{ route('tools.index') }}">{{ __('All tools') }}</a></li></ul></div>
      <div><h4>{{ __('Support') }}</h4><ul><li><a href="{{ route('help.index') }}">{{ __('Help centre') }}</a></li><li><a href="{{ route('contact') }}">{{ __('Contact us') }}</a></li><li><a href="{{ route('about') }}">{{ __('About') }}</a></li></ul></div>
      <div><h4>{{ __('Legal') }}</h4><ul>@foreach($navLegal as $d)<li><a href="{{ route('legal.show', $d->slug) }}">{{ $d->title }}</a></li>@endforeach</ul></div>
    </div>
    <div class="footer-bottom">
      <span>&copy; {{ date('Y') }} {{ $brand['name'] }}. {{ __('All rights reserved.') }}</span>
      <div class="row"><button type="button" class="globe-btn" style="color:#CBD5E1" data-modal-open="prefs"><x-icon name="globe" :size="18" /> {{ $pz['languages'][$pz['locale']]['native'] ?? 'English' }} / {{ $pz['currency'] }}</button></div>
    </div>
  </div>
</footer>

@include('partials.prefs-modal')
<script src="{{ pz_asset('js/pagezo.js') }}" defer nonce="{{ $cspNonce ?? '' }}"></script>
@stack('scripts')
</body>
</html>
