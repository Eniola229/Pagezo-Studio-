{{-- A named media slot. The admin uploads or replaces its file at Admin > Site media. Empty slots show a designed placeholder. --}}
@props(['key', 'icon' => 'image', 'ar' => null, 'alt' => null, 'eager' => false, 'autoplay' => true, 'play' => false])
@php($m = site_media($key))
@php($style = $ar ? '--ar:'.$ar : null)
@if($m && $m['url'] && $m['kind'] === 'video')
  <video class="site-media {{ $attributes->get('class') }}" @if($style) style="{{ $style }}" @endif src="{{ $m['url'] }}" @if($m['poster']) poster="{{ $m['poster'] }}" @endif @if($autoplay) autoplay muted loop @else controls @endif playsinline preload="{{ $eager ? 'auto' : 'metadata' }}" aria-label="{{ $alt ?? $m['alt'] }}"></video>
@elseif($m && $m['url'])
  <img class="site-media {{ $attributes->get('class') }}" @if($style) style="{{ $style }}" @endif src="{{ $m['url'] }}" alt="{{ $alt ?? $m['alt'] ?? '' }}" loading="{{ $eager ? 'eager' : 'lazy' }}" decoding="async">
@else
  <div class="media-ph {{ $attributes->get('class') }}" @if($style) style="{{ $style }}" @endif role="img" aria-label="{{ $alt ?? '' }}" data-slot="{{ $key }}"><x-icon :name="$icon" :size="40" /></div>
@endif
