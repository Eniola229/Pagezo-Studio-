@props(['href' => null, 'mode' => 'auto', 'class' => ''])
@php($b = brand()->all())
<a href="{{ $href ?? site_url('/') }}" class="brand {{ $class }}" aria-label="{{ $b['name'] }}">
  @if($b['logo_light'] || $b['logo_dark'])
    @if($b['logo_light'])<img src="{{ $b['logo_light'] }}" alt="{{ $b['name'] }}" class="logo-light" height="32">@endif
    @if($b['logo_dark'] || $b['logo_light'])<img src="{{ $b['logo_dark'] ?: $b['logo_light'] }}" alt="" class="logo-dark" height="32" aria-hidden="true">@endif
  @else
    <span class="brand__mark" aria-hidden="true">{{ mb_strtoupper(mb_substr($b['name'], 0, 1)) }}</span><span class="brand__name">{{ $b['name'] }}</span>
  @endif
</a>
