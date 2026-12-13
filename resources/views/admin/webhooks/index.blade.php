@extends('layouts.admin')
@section('title', 'Webhooks')
@section('content')
<div class="page-head"><div><h1>Webhooks</h1><p class="muted">Every event Bachs sent us. Failed ones retry by themselves; you can also retry by hand.</p></div></div>
<form class="row g12 mb24" method="GET"><select class="select" style="max-width:200px" name="status" aria-label="Status"><option value="">Any status</option>@foreach(['received','processed','failed','ignored'] as $s)<option @selected($status===$s)>{{ $s }}</option>@endforeach</select><button class="btn btn--dark" type="submit">Filter</button></form>
<div class="table-wrap"><table class="table table--stack"><thead><tr><th>Received</th><th>Type</th><th>Event ID</th><th>Status</th><th>Tries</th><th>Error</th><th></th></tr></thead><tbody>
@forelse($rows as $w)<tr><td data-label="Received">{{ $w->created_at->format('j M H:i:s') }}</td><td data-label="Type">{{ $w->type }}</td><td data-label="Event ID">{{ $w->event_id }}</td>
  <td data-label="Status"><span class="badge {{ $w->status==='processed' ? 'badge--ok' : ($w->status==='failed' ? 'badge--bad' : '') }}">{{ $w->status }}</span></td><td data-label="Tries">{{ $w->attempts }}</td><td data-label="Error">{{ \Illuminate\Support\Str::limit($w->error, 80) }}</td>
  <td>@if(in_array($w->status, ['failed','received']))<form method="POST" action="{{ route('admin.webhooks.retry', $w, false) }}">@csrf<button class="btn btn--outline btn--sm" type="submit">Retry</button></form>@endif</td></tr>
@empty<tr><td colspan="7"><x-empty icon="zap" title="No webhooks yet" /></td></tr>@endforelse
</tbody></table></div>
{{ $rows->links() }}
@endsection
