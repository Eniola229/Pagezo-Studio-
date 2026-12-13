@extends('layouts.admin')
@section('title', 'Setup')
@section('content')
@php($done = collect($items)->where('status', 'ok')->count())
<div class="page-head"><div><h1>Setup checklist</h1><p class="muted">{{ $done }} of {{ count($items) }} items ready for launch.</p></div></div>
<div class="progress mb24"><span style="width:{{ count($items) ? round($done / count($items) * 100) : 0 }}%"></span></div>
<div class="card">
  @foreach($items as $i)
    <div class="check-item is-{{ $i['status'] === 'ok' ? 'ok' : ($i['status'] === 'todo' ? 'bad' : 'warn') }}">
      <span class="check-item__status"><x-icon :name="$i['status'] === 'ok' ? 'check' : 'alert-triangle'" :size="16" /></span>
      <div class="grow"><strong>{{ $i['label'] }}</strong><p class="small muted">{{ $i['detail'] }}</p></div>
      @if($i['url'] && $i['status'] !== 'ok')<a class="btn btn--sm btn--outline" href="{{ $i['url'] }}">Fix</a>@endif
    </div>
  @endforeach
</div>
@endsection
