@extends('layouts.admin')
@section('title', ($model->exists ? 'Edit ' : 'Add ').$def['singular'])
@section('content')
<div class="page-head"><div><a class="small muted" href="{{ route("admin.content.$resource.index", [], false) }}">{{ $def['title'] }}</a><h1>{{ $model->exists ? 'Edit '.$def['singular'] : 'Add '.$def['singular'] }}</h1></div></div>
<form class="card narrow" method="POST" action="{{ $model->exists ? route("admin.content.$resource.update", ['id' => $model->getKey()], false) : route("admin.content.$resource.store", [], false) }}">
  @csrf @if($model->exists) @method('PUT') @endif
  @foreach($def['fields'] as $name => $f)
    @php($id = 'f_'.$name)
    @php($val = old($name, $model->exists ? $model->getAttribute($name) : ($f['default'] ?? null)))
    @switch($f['type'])
      @case('text')@case('number')
        <x-field :name="$name" :type="$f['type'] === 'number' ? 'number' : 'text'" :label="$f['label']" :value="$val" :hint="$f['hint'] ?? null" />@break
      @case('textarea')@case('markdown')
        <x-field :name="$name" type="textarea" :label="$f['label']" :value="$val" :hint="$f['hint'] ?? null" rows="{{ $f['type'] === 'markdown' ? 12 : 4 }}" />@break
      @case('select')
        <div class="field"><label class="label" for="{{ $id }}">{{ $f['label'] }}</label>
          <select class="select" id="{{ $id }}" name="{{ $name }}">
            @foreach(($f['options'] ?? ($options[$name] ?? [])) as $k => $l)<option value="{{ $k }}" @selected((string) $val === (string) $k)>{{ $l }}</option>@endforeach
          </select>@error($name)<span class="error">{{ $message }}</span>@enderror</div>@break
      @case('toggle')
        <div class="field"><label class="check"><input type="checkbox" name="{{ $name }}" value="1" @checked((bool) $val)> <span>{{ $f['label'] }}</span></label></div>@break
      @case('icon')
        <div class="field"><label class="label" for="{{ $id }}">{{ $f['label'] }}</label>
          <select class="select" id="{{ $id }}" name="{{ $name }}">@foreach($icons as $ic)<option value="{{ $ic }}" @selected($val === $ic)>{{ $ic }}</option>@endforeach</select>
          @if($val)<span class="hint row g8 mt8"><x-icon :name="$val" :size="18" /> Current icon</span>@endif
          @error($name)<span class="error">{{ $message }}</span>@enderror</div>@break
      @case('media')
        @php($slot = $slotRows[$name] ?? null)
        <div class="field"><span class="label">{{ $f['label'] }}</span>
          @if($model->exists)
            @if($slot?->file)<div class="slot__preview mb8" style="max-width:280px">@if($slot->file->kind === 'video')<video src="{{ $slot->file->url() }}" controls muted></video>@else<img src="{{ $slot->file->url() }}" alt="">@endif</div>@endif
            <input type="hidden" name="{{ $name }}_id" id="mid_{{ $name }}" value="">
            <x-uploader :endpoint="$uploadEndpoint" purpose="site" :target="'#mid_'.$name" :accept="($f['kind'] ?? 'image') === 'video' ? 'video/mp4,video/webm,image/*' : 'image/*'" :compact="true" label="Upload or replace" />
            <span class="hint">After the upload finishes, press Save. This is also listed under Site media.</span>
          @else<span class="hint">Save first, then upload the file.</span>@endif
        </div>@break
    @endswitch
  @endforeach
  <div class="row g12"><button class="btn btn--primary" type="submit">Save</button><a class="btn btn--ghost" href="{{ route("admin.content.$resource.index", [], false) }}">Cancel</a></div>
</form>
@endsection
