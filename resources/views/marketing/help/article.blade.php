@extends('layouts.marketing')
@section('title', $article->title)
@section('description', $article->summary)
@section('content')
<section class="section--tight"><div class="container container--narrow">
  <div class="breadcrumb"><a href="{{ route('help.index', [], false) }}">{{ __('Help centre') }}</a><x-icon name="chevron-right" :size="14" class="arrow-flip" /><a href="{{ route('help.category', $category->slug, false) }}">{{ $category->name }}</a></div>
  <article class="prose"><h1>{{ $article->title }}</h1>{!! $html !!}</article>
  @if($related->isNotEmpty())
    <h2 class="h3 mt48 mb16">{{ __('Related articles') }}</h2>
    <div class="stack g8">@foreach($related as $r)<a class="link-arrow" href="{{ route('help.article', [$category->slug, $r->slug], false) }}">{{ $r->title }} <x-icon name="arrow-right" :size="16" /></a>@endforeach</div>
  @endif
  <div class="card card--flat mt48 row between wrap g16"><div><strong>{{ __('Still need help?') }}</strong><p class="small muted">{{ __('Our team is happy to look into it.') }}</p></div><a class="btn btn--dark" href="{{ route('contact', [], false) }}">{{ __('Contact us') }}</a></div>
</div></section>
@endsection
