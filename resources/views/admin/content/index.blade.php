@extends('layouts.admin')
@section('title', $def['title'])
@section('content')
<div class="page-head"><div><h1>{{ $def['title'] }}</h1><p class="muted">{{ $def['description'] ?? '' }}</p></div>
  <a class="btn btn--primary" href="{{ route("admin.content.$resource.create", [], false) }}"><x-icon name="plus" :size="18" /> Add {{ $def['singular'] }}</a></div>
<form class="row g12 mb24" method="GET"><input class="input" style="max-width:320px" type="search" name="q" value="{{ $q }}" placeholder="Search" aria-label="Search"><button class="btn btn--dark" type="submit">Search</button></form>
<div class="table-wrap"><table class="table table--stack">
  <thead><tr>@foreach($def['columns'] as $col => $c)<th>{{ is_array($c) ? $c['label'] : $c }}</th>@endforeach<th></th></tr></thead><tbody>
  @forelse($rows as $row)
    <tr>
      @foreach($def['columns'] as $col => $c)
        @php($label = is_array($c) ? $c['label'] : $c)
        @php($val = $row->getAttribute($col))
        <td data-label="{{ $label }}">
          @if(is_array($c) && ($c['type'] ?? null) === 'bool')<span class="badge {{ $val ? 'badge--ok' : '' }}">{{ $val ? ($c['true'] ?? 'Yes') : ($c['false'] ?? 'No') }}</span>
          @elseif($loop->first)<a class="row-link" href="{{ route("admin.content.$resource.edit", ['id' => $row->getKey()], false) }}">{{ \Illuminate\Support\Str::limit((string) $val, 70) }}</a>
          @else{{ \Illuminate\Support\Str::limit((string) $val, 70) }}@endif
        </td>
      @endforeach
      <td><div class="row g8"><a class="btn btn--sm btn--outline" href="{{ route("admin.content.$resource.edit", ['id' => $row->getKey()], false) }}">Edit</a>
        <form method="POST" action="{{ route("admin.content.$resource.destroy", ['id' => $row->getKey()], false) }}" data-confirm="Delete this {{ $def['singular'] }}?">@csrf @method('DELETE')<button class="btn btn--sm btn--ghost" type="submit" aria-label="Delete"><x-icon name="trash" :size="16" /></button></form></div></td>
    </tr>
  @empty<tr><td colspan="{{ count($def['columns']) + 1 }}"><x-empty icon="folder-open" title="Nothing here yet" /></td></tr>@endforelse
  </tbody></table></div>
{{ $rows->links() }}
@endsection
