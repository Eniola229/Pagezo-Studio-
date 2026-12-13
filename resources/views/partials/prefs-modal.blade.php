{{-- Globe popup: language, currency and theme. Opened by any [data-modal-open="prefs"] button. --}}
<dialog class="modal" id="prefs" aria-labelledby="prefs-title">
  <div class="modal__head"><h2 class="modal__title" id="prefs-title">{{ __('Language and region') }}</h2>
    <button type="button" class="btn btn--ghost btn--icon btn--sm" data-modal-close aria-label="{{ __('Close') }}"><x-icon name="x" /></button></div>
  <div class="modal__body">
    <section class="pref-section"><h3>{{ __('Language') }}</h3>
      <div class="prefs-grid" role="radiogroup" aria-label="{{ __('Language') }}">
        @foreach($pz['languages'] as $code => $l)
          <button type="button" role="radio" class="pref-option" data-pref="locale" data-value="{{ $code }}" aria-checked="{{ $code === $pz['locale'] ? 'true' : 'false' }}" lang="{{ $code }}">
            <span>{{ $l['native'] }}<small>{{ $l['name'] }}</small></span>@if($code === $pz['locale'])<x-icon name="check" :size="18" />@endif
          </button>
        @endforeach
      </div></section>
    <section class="pref-section"><h3>{{ __('Currency') }}</h3>
      <div class="prefs-grid" role="radiogroup" aria-label="{{ __('Currency') }}">
        @foreach($pz['currencies'] as $code => $c)
          <button type="button" role="radio" class="pref-option" data-pref="currency" data-value="{{ $code }}" aria-checked="{{ $code === $pz['currency'] ? 'true' : 'false' }}">
            <span>{{ $code }}<small>{{ $c['name'] }}</small></span>@if($code === $pz['currency'])<x-icon name="check" :size="18" />@endif
          </button>
        @endforeach
      </div></section>
    <section class="pref-section"><h3>{{ __('Appearance') }}</h3>
      <div class="seg" role="group" aria-label="{{ __('Appearance') }}">
        <button type="button" data-theme-set="system" data-persist aria-pressed="{{ $pz['theme'] === 'system' ? 'true' : 'false' }}"><x-icon name="laptop" :size="16" /> {{ __('System') }}</button>
        <button type="button" data-theme-set="light" data-persist aria-pressed="{{ $pz['theme'] === 'light' ? 'true' : 'false' }}"><x-icon name="sun" :size="16" /> {{ __('Light') }}</button>
        <button type="button" data-theme-set="dark" data-persist aria-pressed="{{ $pz['theme'] === 'dark' ? 'true' : 'false' }}"><x-icon name="moon" :size="16" /> {{ __('Dark') }}</button>
      </div></section>
  </div>
</dialog>
