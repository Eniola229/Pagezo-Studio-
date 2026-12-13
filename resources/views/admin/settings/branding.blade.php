@extends('layouts.admin')
@section('title', 'Branding')
@section('content')
<div class="page-head"><div><h1>Branding</h1><p class="muted">Your name, logos and favicon. Changes show on the whole site within a minute.</p></div></div>
<form method="POST" action="{{ route('admin.settings.branding.update', [], false) }}" class="stack g24 narrow">
  @csrf @method('PUT')
  <div class="card"><h2 class="h3 mb16">Name</h2>
    <x-field name="site_name" label="Site name" :value="$name" required />
    <x-field name="tagline" label="Tagline" :value="$tagline" /></div>
  @foreach($files as $key => $f)
    <div class="card"><h2 class="h3 mb8">{{ $f['label'] }}</h2><p class="small muted mb16">{{ $f['hint'] }}</p>
      @if($f['url'])<div class="mb16 row g16"><div style="padding:16px;border-radius:12px;background:{{ str_contains($key, 'dark') ? '#0B1120' : 'var(--surface)' }}"><img src="{{ $f['url'] }}" alt="" style="max-height:56px;width:auto"></div>
        <label class="check"><input type="checkbox" name="remove_{{ $key }}" value="1"> <span>Remove this file</span></label></div>@else<p class="small muted mb16">Nothing uploaded yet. A letter mark is used instead.</p>@endif
      <input type="hidden" name="{{ $key }}_id" id="b_{{ $key }}" value="">
      <x-uploader :endpoint="$uploadEndpoint" purpose="branding" :target="'#b_'.$key" accept="image/png,image/svg+xml,image/jpeg,image/webp,image/x-icon,image/vnd.microsoft.icon" :compact="true" :label="$f['url'] ? 'Replace' : 'Upload'" />
      <span class="hint">After the upload finishes, press Save changes below.</span></div>
  @endforeach
  <div><button class="btn btn--primary" type="submit">Save changes</button></div>
</form>
@endsection
