@inject('setup', 'App\Services\SetupChecklist')
@php($admin = auth('admin')->user())
@php($todo = collect($setup->items($admin))->where('status', 'todo')->count())
<!DOCTYPE html>
<html lang="en" dir="ltr">
<head>
@include('partials.head')
<link rel="stylesheet" href="{{ pz_asset('css/site.css') }}">
<link rel="stylesheet" href="{{ pz_asset('css/app.css') }}">
<meta name="robots" content="noindex, nofollow">
@stack('head')
</head>
<body class="app-body">
<a class="skip-link" href="#main">Skip to content</a>
@if($todo > 0 && ! request()->routeIs('admin.setup'))
  <div class="notice-bar"><x-icon name="alert-triangle" :size="18" /> <span>Details needed: {{ $todo }} setup {{ \Illuminate\Support\Str::plural('item', $todo) }} left before launch.</span><a class="btn btn--sm" href="{{ route('admin.setup', [], false) }}">Add details</a></div>
@endif
<div class="shell shell--full">
  <aside class="sidebar" aria-label="Admin">
    <div class="site-switch"><span class="brand__mark" aria-hidden="true">{{ mb_strtoupper(mb_substr($brand['name'], 0, 1)) }}</span><span><strong>{{ $brand['name'] }}</strong><small>{{ config('pagezo.admin_host') }}</small></span></div>
    @foreach(config('admin_nav') as $group)
      @if($group['label'])<div class="side-group">{{ $group['label'] }}</div>@endif
      @foreach($group['items'] as $item)
        @if(! $item['permission'] || $admin->can($item['permission']))
          <a class="side-link {{ request()->routeIs($item['match']) ? 'is-active' : '' }}" href="{{ route($item['route'], [], false) }}" @if(request()->routeIs($item['match'])) aria-current="page" @endif><x-icon :name="$item['icon']" :size="18" /> {{ $item['label'] }}</a>
        @endif
      @endforeach
    @endforeach
    <a class="side-pill" href="{{ route('admin.setup', [], false) }}"><x-icon name="rocket" :size="18" /> Get started</a>
  </aside>
  <div class="main">
    <header class="topbar">
      <button type="button" class="btn btn--ghost btn--icon btn--sm menu-toggle" data-shell-toggle aria-label="Menu"><x-icon name="menu" /></button>
      <button type="button" class="topbar__search" data-modal-open="palette"><x-icon name="search" :size="18" /><span>Search</span><kbd class="kbd">Ctrl K</kbd></button>
      <div class="topbar__right">
        <div class="dropdown">
          <button type="button" class="btn btn--ghost btn--icon btn--sm" data-menu aria-expanded="false" aria-label="Appearance"><x-icon name="sun" /></button>
          <div class="menu"><button type="button" data-theme-set="system"><x-icon name="laptop" :size="18" /> System</button><button type="button" data-theme-set="light"><x-icon name="sun" :size="18" /> Light</button><button type="button" data-theme-set="dark"><x-icon name="moon" :size="18" /> Dark</button></div>
        </div>
        <a class="btn btn--ghost btn--icon btn--sm" href="{{ route('admin.support.index', [], false) }}" aria-label="Support inbox"><x-icon name="bell" /></a>
        <div class="dropdown">
          <button type="button" class="btn btn--ghost btn--icon btn--sm" data-menu aria-expanded="false" aria-label="Account"><span class="avatar">{{ mb_strtoupper(mb_substr($admin->name, 0, 1)) }}</span></button>
          <div class="menu"><div class="menu__label">{{ $admin->email }}</div>
            <a href="{{ route('admin.account', [], false) }}"><x-icon name="user" :size="18" /> My account</a>
            <hr><form method="POST" action="{{ route('admin.logout', [], false) }}">@csrf<button type="submit"><x-icon name="log-out" :size="18" /> Log out</button></form></div>
        </div>
      </div>
    </header>
    <main id="main" class="page">
      @include('components.flash')
      @include('admin._recovery-codes')
      @yield('content')
    </main>
  </div>
</div>
<dialog class="modal" id="palette" data-url="{{ route('admin.search', [], false) }}" aria-label="Search">
  <div class="modal__body"><input class="input" type="search" placeholder="Search customers, tickets, pages..." aria-label="Search"><div class="palette__results stack mt16"></div></div>
</dialog>
<script nonce="{{ $cspNonce ?? '' }}">window.PZ_PREF_URL=null;</script>
<script src="{{ pz_asset('js/pagezo.js') }}" defer nonce="{{ $cspNonce ?? '' }}"></script>
<script src="{{ pz_asset('js/uploader.js') }}" defer nonce="{{ $cspNonce ?? '' }}"></script>
@stack('scripts')
</body>
</html>
