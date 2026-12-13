@php($types = ['status' => 'success', 'success' => 'success', 'error' => 'error', 'warning' => 'warning', 'info' => 'info'])
@foreach($types as $k => $t)
  @if(session($k))
    <div class="alert alert--{{ $t }}" role="{{ $t === 'error' ? 'alert' : 'status' }}"><x-icon :name="$t === 'success' ? 'check-circle' : ($t === 'error' ? 'alert-triangle' : 'info')" /><div>{{ session($k) }}</div></div>
  @endif
@endforeach
@if($errors->any() && ! $errors->hasAny(array_keys(old() ?: [])) )
  <div class="alert alert--error" role="alert"><x-icon name="alert-triangle" /><div><ul>@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div></div>
@endif
