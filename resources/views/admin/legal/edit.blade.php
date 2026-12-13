@extends('layouts.admin')
@section('title', 'Edit '.$current->title)
@section('content')
<div class="page-head"><div><a class="small muted" href="{{ route('admin.legal.index', [], false) }}">Legal documents</a><h1>{{ $current->title }}</h1><p class="muted">Current version {{ $current->version }}. Markdown is supported.</p></div></div>
<form class="card" method="POST" action="{{ route('admin.legal.publish', $current->slug, false) }}">@csrf
  <x-field name="title" label="Title" :value="$current->title" required />
  <x-field name="body" type="textarea" label="Text" :value="$current->body" required rows="24" />
  <x-field name="changelog" label="What changed?" required hint="A short note for the history, for example: Updated refund window." />
  <button class="btn btn--primary" type="submit">Publish new version</button>
</form>
<h2 class="h3 mt48 mb16">History</h2>
<div class="card">@foreach($history as $h)<div class="check-item"><div class="grow"><strong>Version {{ $h->version }}</strong> @if($h->is_current)<span class="badge badge--ok">Current</span>@endif<div class="small muted">{{ $h->published_at?->format('j M Y') }} - {{ $h->changelog }}</div></div></div>@endforeach</div>
@endsection
