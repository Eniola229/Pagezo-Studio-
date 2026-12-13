<!DOCTYPE html>
<html lang="en" dir="ltr">
<head>
@include('partials.head')
<link rel="stylesheet" href="{{ pz_asset('css/site.css') }}">
<link rel="stylesheet" href="{{ pz_asset('css/app.css') }}">
<meta name="robots" content="noindex, nofollow">
</head>
<body class="app-body">
<main id="main" style="min-height:100vh;display:grid;place-items:center;padding:24px var(--gutter)">
  <div style="width:100%;max-width:440px">
    <div class="row g12 mb24" style="justify-content:center"><span class="brand__mark" aria-hidden="true">{{ mb_strtoupper(mb_substr($brand['name'], 0, 1)) }}</span><strong class="h3">{{ $brand['name'] }} <span class="muted" style="font-weight:500">Admin</span></strong></div>
    <div class="card" style="padding:32px">
      @include('components.flash')
      @yield('content')
    </div>
  </div>
</main>
<script src="{{ pz_asset('js/pagezo.js') }}" defer nonce="{{ $cspNonce ?? '' }}"></script>
</body>
</html>
