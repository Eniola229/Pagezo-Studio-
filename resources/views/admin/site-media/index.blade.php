@extends('layouts.admin')
@section('title', 'Site media')
@section('content')
<div class="page-head"><div><h1>Site media</h1>
  <p class="muted">Every image and video on the public website lives here. Upload a file to any slot and it goes live straight away. {{ $filled }} of {{ $total }} slots have media.</p></div></div>
<div class="progress mb24"><span style="width:{{ $total ? round($filled / $total * 100) : 0 }}%"></span></div>

<form class="row g12 wrap mb32" method="GET">
  <input class="input" style="max-width:280px" type="search" name="q" value="{{ $filters['q'] }}" placeholder="Search slots" aria-label="Search slots">
  <select class="select" style="max-width:200px" name="group" aria-label="Page"><option value="">All pages</option>@foreach($groups as $g)<option value="{{ $g }}" @selected($filters['group'] === $g)>{{ $g }}</option>@endforeach</select>
  <select class="select" style="max-width:150px" name="kind" aria-label="Type"><option value="">Images and videos</option><option value="image" @selected($filters['kind'] === 'image')>Images</option><option value="video" @selected($filters['kind'] === 'video')>Videos</option></select>
  <label class="check"><input type="checkbox" name="empty" value="1" @checked($filters['emptyOnly'])> <span>Empty only</span></label>
  <button class="btn btn--dark" type="submit">Filter</button>
</form>

@forelse($grouped as $group => $slots)
  <h2 class="h3 mb16 mt32">{{ $group }}</h2>
  <div class="stack g16">
  @foreach($slots as $s)
    @php($url = $s->file?->url() ?: $s->fallback_url)
    <form class="slot" id="slot-{{ $s->getKey() }}" method="POST" action="{{ route('admin.site-media.update', $s, false) }}" data-autosubmit>
      @csrf @method('PUT')
      <input type="hidden" name="media_file_id" id="file-{{ $s->getKey() }}" value="">
      <input type="hidden" name="poster_media_file_id" id="poster-{{ $s->getKey() }}" value="">
      <div>
        <div class="slot__preview" @if($s->aspect) style="aspect-ratio:{{ $s->aspect }}" @endif>
          @if($url && ($s->file?->kind === 'video'))<video src="{{ $url }}" @if($s->poster) poster="{{ $s->poster->url() }}" @endif controls muted preload="metadata"></video>
          @elseif($url)<img src="{{ $url }}" alt="">
          @else<div class="media-ph"><x-icon :name="$s->kind === 'video' ? 'video' : 'image'" :size="32" /></div>@endif
        </div>
        <div class="mt8">@if($url)<span class="badge badge--ok">In use</span>@else<span class="badge badge--warn">Empty</span>@endif <span class="badge">{{ ucfirst($s->kind) }}</span> @if($s->aspect)<span class="badge">{{ str_replace('/', ':', $s->aspect) }}</span>@endif</div>
      </div>
      <div class="stack g12">
        <div><strong>{{ $s->label }}</strong><div class="small muted mono">{{ $s->key }}</div>@if($s->hint)<p class="small muted mt8">{{ $s->hint }}</p>@endif</div>
        <x-uploader :endpoint="$uploadEndpoint" purpose="site" :target="'#file-'.$s->getKey()" :accept="$s->kind === 'video' ? 'video/mp4,video/webm,image/*' : 'image/*'" :compact="true" :label="$url ? 'Replace '.($s->kind === 'video' ? 'video' : 'image') : 'Upload '.($s->kind === 'video' ? 'a video' : 'an image')" />
        @if($s->kind === 'video')
          <details @if($s->poster) open @endif><summary class="small strong" style="cursor:pointer">Poster image (shown before the video plays)</summary>
            <div class="mt8"><x-uploader :endpoint="$uploadEndpoint" purpose="site" :target="'#poster-'.$s->getKey()" accept="image/*" :compact="true" label="Upload poster" /></div></details>
        @endif
        <div class="grid cols-2">
          <div class="field" style="margin:0"><label class="label" for="alt-{{ $s->getKey() }}">Alt text</label><input class="input" id="alt-{{ $s->getKey() }}" name="alt" value="{{ $s->alt }}" maxlength="255" placeholder="Describe what is shown"></div>
          <div class="field" style="margin:0"><label class="label" for="fb-{{ $s->getKey() }}">Or use a link</label><input class="input" id="fb-{{ $s->getKey() }}" name="fallback_url" value="{{ $s->fallback_url }}" maxlength="500" placeholder="https://..."></div>
        </div>
        <div class="row g8 wrap">
          <button class="btn btn--primary btn--sm" type="submit">Save</button>
          @if($url)<button class="btn btn--outline btn--sm" type="submit" form="clear-{{ $s->getKey() }}" data-confirm-btn>Remove</button>@endif
        </div>
      </div>
    </form>
    @if($url)<form id="clear-{{ $s->getKey() }}" method="POST" action="{{ route('admin.site-media.clear', $s, false) }}" data-confirm="Remove this file and show the placeholder again?">@csrf</form>@endif
  @endforeach
  </div>
@empty
  <div class="card"><x-empty icon="image" title="No slots match" text="Try clearing the filters." /></div>
@endforelse
@endsection
