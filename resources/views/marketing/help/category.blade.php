@extends('layouts.marketing')
@section('title', $category->name.' - '.__('Help centre'))
@section('description', $category->description)
@section('content')
<section class="section--tight"><div class="container container--narrow">
  <div class="breadcrumb"><a href="{{ route('help.index', [], false) }}">{{ __('Help centre') }}</a><x-icon name="chevron-right" :size="14" class="arrow-flip" /><span>{{ $category->name }}</span></div>
  <h1 class="h1">{{ $category->name }}</h1><p class="lead mt8 mb32">{{ $category->description }}</p>
  <div class="stack g12">
    @forelse($articles as $a)
      <a class="card card--hover row between" href="{{ route('help.article', [$category->slug, $a->slug], false) }}" style="text-decoration:none;color:inherit"><span><strong>{{ $a->title }}</strong>@if($a->summary)<span class="small muted" style="display:block">{{ $a->summary }}</span>@endif</span><x-icon name="chevron-right" class="arrow-flip" /></a>
    @empty
      <x-empty icon="book-open" :title="__('No articles yet')" />
    @endforelse
  </div>
</div></section>
@endsection
