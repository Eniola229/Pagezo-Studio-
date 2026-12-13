@props(['name', 'size' => 20, 'stroke' => 1.8])
<svg class="icon {{ $attributes->get('class') }}" width="{{ $size }}" height="{{ $size }}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="{{ $stroke }}" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">{!! \App\Support\Icons::get($name) !!}</svg>
