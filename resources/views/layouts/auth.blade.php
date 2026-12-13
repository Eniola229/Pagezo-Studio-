<!DOCTYPE html>
<html lang="{{ $pz['locale'] ?? 'en' }}" dir="{{ $pz['dir'] ?? 'ltr' }}">
<head>
@include('partials.head')
<link rel="stylesheet" href="{{ pz_asset('css/site.css') }}">
<meta name="robots" content="noindex, nofollow">
</head>
<body>
<a class="skip-link" href="#main">{{ __('Skip to content') }}</a>
<div class="auth-wrap">
  <aside class="auth-side" aria-hidden="true">
    <div class="auth-side__media"><x-site-media key="auth.side" icon="sparkles" ar="3/4" alt="" /></div>
    <x-brand class="auth-brand" />
    <div class="auth-side__copy"><h2 class="h1">{{ __('Create ads and product shots in minutes.') }}</h2><p class="lead mt16">{{ __('One studio for photos, ad creatives and videos.') }}</p></div>
  </aside>
  <div class="auth-main">
    <div class="row between"><x-brand class="show-sm" />@include('partials.globe-button')</div>
    <main id="main" class="auth-card">
      @include('components.flash')
      @yield('content')
    </main>
  </div>
</div>
@include('partials.prefs-modal')
<script src="{{ pz_asset('js/pagezo.js') }}" defer nonce="{{ $cspNonce ?? '' }}"></script>
@stack('scripts')
</body>
</html>
