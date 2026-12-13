@extends('layouts.marketing')
@section('title', setting('seo.help.title') ?: __('Help centre'))
@section('description', setting('seo.help.description') ?: __('Guides and answers for getting the most out of Pagezo.'))
@section('content')
<section class="hero"><div class="container"><div class="hero__inner">
  <h1 class="h1">{{ __('How can we help?') }}</h1>
  <div class="search" data-help-search data-url="{{ route('help.search', [], false) }}" data-empty="{{ __('No results. Try different words or contact us.') }}">
    <x-icon name="search" /><input class="input" type="search" placeholder="{{ __('Search for answers') }}" aria-label="{{ __('Search help') }}" autocomplete="off">
    <div class="search__results" hidden></div>
  </div>
</div></div></section>
<section class="section--tight"><div class="container">
  <div class="grid cols-3">
    @foreach($categories as $c)
      <a class="card card--hover" id="{{ $c->slug }}" href="{{ route('help.category', $c->slug, false) }}" style="text-decoration:none;color:inherit">
        <span class="icon-chip mb16"><x-icon :name="$c->icon ?: 'help-circle'" :size="22" /></span>
        <div class="card__title">{{ $c->name }}</div>
        <p class="small muted">{{ $c->description }}</p>
        <span class="small muted mt8" style="display:block">{{ trans_choice(':n article|:n articles', $c->articles->count(), ['n' => $c->articles->count()]) }}</span>
      </a>
    @endforeach
  </div>
  @if($popular->isNotEmpty())
    <h2 class="h2 mt48 mb24">{{ __('Popular articles') }}</h2>
    <div class="grid cols-2">
      @foreach($popular as $a)
        <a class="card card--hover row between" href="{{ route('help.article', [$a->category->slug, $a->slug], false) }}" style="text-decoration:none;color:inherit"><span><strong>{{ $a->title }}</strong><span class="small muted" style="display:block">{{ $a->category->name }}</span></span><x-icon name="chevron-right" class="arrow-flip" /></a>
      @endforeach
    </div>
  @endif
  <div class="cta-band mt48"><h2 class="h2">{{ __('Still stuck?') }}</h2><p>{{ __('Tell us what happened and a real person will reply.') }}</p><a class="btn btn--primary btn--lg" href="{{ route('contact', [], false) }}">{{ __('Contact us') }}</a></div>
</div></section>
@endsection
