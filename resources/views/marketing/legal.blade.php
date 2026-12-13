@extends('layouts.marketing')
@section('title', $doc->title)
@section('description', $doc->title.' - '.$brand['name'])
@section('content')
<section class="section--tight"><div class="container container--narrow">
  <h1 class="h1">{{ $doc->title }}</h1>
  <p class="small muted mt8 mb32">{{ __('Version :v', ['v' => $doc->version]) }} @if($doc->published_at) - {{ __('Effective :d', ['d' => $doc->published_at->translatedFormat('j F Y')]) }}@endif</p>
  <article class="prose">{!! $html !!}</article>
  @if(count($navLegal) > 1)<hr><div class="row wrap g16 small">@foreach($navLegal as $d)@if($d->slug !== $doc->slug)<a href="{{ route('legal.show', $d->slug, false) }}">{{ $d->title }}</a>@endif @endforeach</div>@endif
</div></section>
@endsection
