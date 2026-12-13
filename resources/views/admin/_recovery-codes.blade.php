@if(session('recovery_codes'))
  <div class="alert alert--warning" role="alert"><x-icon name="key" /><div>
    <strong>Save your recovery codes now.</strong>
    <p class="small">Each code works once if you lose your authenticator. They are shown only this one time.</p>
    <div class="grid cols-4 mono mt8">@foreach(session('recovery_codes') as $c)<span>{{ $c }}</span>@endforeach</div>
    <button type="button" class="btn btn--sm btn--outline mt16" data-copy="{{ implode("\n", session('recovery_codes')) }}" data-copied="Codes copied"><x-icon name="copy" :size="16" /> Copy all</button>
  </div></div>
@endif
