<nav class="subnav" aria-label="{{ __('Settings') }}">
  <a class="{{ request()->routeIs('app.settings.profile') ? 'is-active' : '' }}" href="{{ route('app.settings.profile', [], false) }}"><x-icon name="user" :size="18" /> {{ __('Profile') }}</a>
  <a class="{{ request()->routeIs('app.settings.security') ? 'is-active' : '' }}" href="{{ route('app.settings.security', [], false) }}"><x-icon name="shield" :size="18" /> {{ __('Security') }}</a>
  <a class="{{ request()->routeIs('app.settings.preferences') ? 'is-active' : '' }}" href="{{ route('app.settings.preferences', [], false) }}"><x-icon name="settings" :size="18" /> {{ __('Preferences') }}</a>
  <a class="{{ request()->routeIs('app.billing') ? 'is-active' : '' }}" href="{{ route('app.billing', [], false) }}"><x-icon name="credit-card" :size="18" /> {{ __('Billing') }}</a>
</nav>
