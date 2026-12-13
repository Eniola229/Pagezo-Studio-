@extends('layouts.admin')
@section('title', 'Page SEO')
@section('content')
<div class="page-head"><div><h1>Page SEO</h1><p class="muted">The title and description search engines and link previews show for each page. The share image is set in Branding.</p></div></div>
<form method="POST" action="{{ route('admin.seo.update', [], false) }}" class="stack g16 narrow">@csrf @method('PUT')
  @foreach($pages as $key => $label)
    <div class="card"><h2 class="h3 mb16">{{ $label }}</h2>
      <x-field :name="'seo['.$key.'][title]'" label="Title" :value="$values[$key]['title']" hint="Up to 70 characters. Leave empty to use the default." />
      <x-field :name="'seo['.$key.'][description]'" type="textarea" label="Description" :value="$values[$key]['description']" rows="2" hint="Up to 170 characters." /></div>
  @endforeach
  <div><button class="btn btn--primary" type="submit">Save</button></div>
</form>
@endsection
