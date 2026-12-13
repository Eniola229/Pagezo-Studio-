@php($b = brand()->all())
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="csrf-token" content="{{ csrf_token() }}">
@php($pageTitle = trim($__env->yieldContent('title')))
<title>{{ $pageTitle ? $pageTitle.' | '.$b['name'] : $b['name'].' - '.$b['tagline'] }}</title>
@hasSection('description')<meta name="description" content="@yield('description')">@endif
@hasSection('noindex')<meta name="robots" content="noindex, nofollow">@endif
@hasSection('canonical')<link rel="canonical" href="@yield('canonical')">@endif
<meta property="og:site_name" content="{{ $b['name'] }}">
<meta property="og:title" content="{{ $pageTitle ?: $b['name'] }}">
@hasSection('description')<meta property="og:description" content="@yield('description')">@endif
<meta property="og:type" content="website">
<meta property="og:url" content="{{ url()->current() }}">
@if($b['og'])<meta property="og:image" content="{{ $b['og'] }}"><meta name="twitter:card" content="summary_large_image">@endif
<meta name="theme-color" content="#0F172A">
@if($b['favicon'])<link rel="icon" href="{{ $b['favicon'] }}">@else<link rel="icon" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 32 32'%3E%3Crect width='32' height='32' rx='9' fill='%23FF6B5B'/%3E%3Ctext x='16' y='23' font-size='20' font-weight='800' text-anchor='middle' font-family='sans-serif' fill='%230F172A'%3EP%3C/text%3E%3C/svg%3E">@endif
{{-- Theme is set before first paint so there is no flash. Mode comes from the pz_theme cookie or the account. --}}
<script nonce="{{ $cspNonce ?? '' }}">(function(){var m={{ \Illuminate\Support\Js::from($pz['theme'] ?? 'system') }};if(m==='light'||m==='dark')document.documentElement.setAttribute('data-theme',m);window.PZ_PREF_URL='/preferences';window.PZ_COOKIE_DOMAIN={{ \Illuminate\Support\Js::from(config('pagezo.cookie_domain') ?: '') }};})();</script>
<link rel="stylesheet" href="{{ pz_asset('css/core.css') }}">
