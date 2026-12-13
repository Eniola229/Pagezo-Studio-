Open config/database.php, go to line 32, and find the 'options' array inside the 'mysql' connection. It currently looks like this:

php
'options' => extension_loaded('pdo_mysql') ? array_filter([
    PDO::MYSQL_ATTR_SSL_CA => env('MYSQL_ATTR_SSL_CA'),
]) : [],
Change it to this:

php
'options' => extension_loaded('pdo_mysql') ? array_filter([
    (PHP_VERSION_ID >= 80500 ? \Pdo\Mysql::ATTR_SSL_CA : \PDO::MYSQL_ATTR_SSL_CA) => env('MYSQL_ATTR_SSL_CA'),
]) : [],
Why this works:
PHP_VERSION_ID >= 80500 checks if you are running PHP 8.5 or higher.

If you are on 8.5+, it uses the new \Pdo\Mysql::ATTR_SSL_CA class constant.

If you are on 8.4 or lower, it falls back to the old \PDO::MYSQL_ATTR_SSL_CA constant so your app doesn't break.

After saving the file, run:

bash
php artisan config:clear
The warning will disappear immediately.





The Fix: Update the View Composer
Change the array of views in the View::composer to include marketing.* (and app.* while you're at it, to prevent future errors).

Replace the composer block in AppServiceProvider.php with this:

php
        View::composer(['layouts.*', 'auth.*', 'errors.*', 'admin.auth.*', 'marketing.*', 'app.*'], function ($view) {
            $view->with('brand', app(BrandingService::class)->all());
        });
Extra Safety: Fix the Marketing Composer
You also have a second composer that only applies to layouts.marketing:

php
View::composer('layouts.marketing', function ($view) {
    // ... fetches $navTools and $navLegal ...
});



{{-- Live support panel, modelled on the Orby layout: mascot, greeting, suggestion list, input, Chat/Notifications toggle. --}}
@php
    $u = auth()->user();
    $i18n = [
        'reply' => __('Write a reply'),
        'ask' => __('What are you looking for?'),
        'talk' => __('Talk to a person about: '),
        'error' => __('Something went wrong. Please try again.'),
        'noconv' => __('No conversations yet.'),
        'nonotes' => __('You are all caught up.')
    ];
@endphp

<div id="support-widget" data-base="/support" data-i18n="{{ json_encode($i18n, JSON_HEX_APOS|JSON_HEX_AMP) }}">
  <template data-arrow><x-icon name="arrow-right" :size="16" class="arrow-flip" /></template>
  <button type="button" class="sw-fab" aria-label="{{ __('Help and support') }}" aria-expanded="false" aria-controls="sw-panel">
    <x-icon name="message-circle" :size="26" />
    <span class="sw-fab__dot"></span>
  </button>
  <section class="sw-panel" id="sw-panel" role="dialog" aria-label="{{ __('Support') }}">
    <div class="sw-head">
      <button type="button" class="btn btn--ghost btn--icon btn--sm" data-new aria-label="{{ __('New conversation') }}"><x-icon name="plus" /></button>
      <div class="seg" role="group">
        <button type="button" data-seg="chat" aria-pressed="true">{{ __('Chat') }}</button>
        <button type="button" data-seg="notes" aria-pressed="false">{{ __('Notifications') }}</button>
      </div>
      <button type="button" class="btn btn--ghost btn--icon btn--sm" data-close aria-label="{{ __('Close') }}"><x-icon name="x" /></button>
    </div>
    <div class="sw-body">
      <div class="sw-view" data-view="home">
        <div class="sw-hello">
            <div class="sw-mascot"><x-icon name="bot" :size="38" /></div>
            <h2>{{ __('Welcome back') }}@if($u), {{ \Illuminate\Support\Str::of($u->name)->before(' ') }}@endif.</h2>
            <p class="small muted">{{ __('Search our help centre or start a chat with the team.') }}</p>
        </div>
        <div class="sw-list" data-results></div>
        <div class="sw-list">
          <!-- Added fallback for site_url() to prevent 500 errors if the helper is missing -->
          <a href="{{ function_exists('site_url') ? site_url('/help') : url('/help') }}" target="_blank" rel="noopener">
            <span>{{ __('Browse the help centre') }}</span>
            <x-icon name="arrow-right" :size="16" class="arrow-flip" />
          </a>
          <a href="{{ function_exists('site_url') ? site_url('/help') : url('/help') }}#billing" target="_blank" rel="noopener">
            <span>{{ __('Billing and credits') }}</span>
            <x-icon name="arrow-right" :size="16" class="arrow-flip" />
          </a>
          <a href="{{ function_exists('site_url') ? site_url('/help') : url('/help') }}#tools" target="_blank" rel="noopener">
            <span>{{ __('How do the tools work?') }}</span>
            <x-icon name="arrow-right" :size="16" class="arrow-flip" />
          </a>
        </div>
        <h3 class="small muted mt24 mb8" style="font-family:var(--font-body);font-weight:600">{{ __('Your conversations') }}</h3>
        <div class="sw-list" data-tickets></div>
      </div>
      <div class="sw-view" data-view="thread" hidden>
        <button type="button" class="sw-back" data-new>
            <x-icon name="arrow-left" :size="16" class="arrow-flip" /> {{ __('Back') }}
        </button>
        <strong data-thread-title class="small"></strong>
        <div class="sw-msgs" aria-live="polite"></div>
      </div>
      <div class="sw-view" data-view="notes" hidden><div data-notes></div></div>
      <div class="sw-view" data-view="tickets" hidden></div>
    </div>
    <form class="sw-input" action="#" onsubmit="return false">
      <button type="button" class="btn btn--ghost btn--icon btn--sm" aria-label="{{ __('Attach a file') }}" disabled title="{{ __('Attachments are coming soon') }}"><x-icon name="paperclip" :size="18" /></button>
      <input type="text" maxlength="2000" placeholder="{{ __('What are you looking for?') }}" aria-label="{{ __('Message') }}" autocomplete="off">
      <button type="submit" class="btn btn--primary btn--icon btn--sm" aria-label="{{ __('Send') }}"><x-icon name="send" :size="18" /></button>
    </form>
  </section>
</div>
<!-- Added fallback for pz_asset() -->
<script src="{{ function_exists('pz_asset') ? pz_asset('js/support.js') : asset('assets/js/support.js') }}" defer nonce="{{ $cspNonce ?? '' }}"></script>




// Bachs webhooks: public, signature-verified inside the controller. No auth, no CSRF.
Route::post('/webhooks/bachs', [App\Http\Controllers\Webhooks\BachsWebhookController::class, 'handle'])
    ->middleware('throttle:600,1')
    ->name('webhooks.bachs');



    ->withMiddleware(function (Middleware $middleware) {
    $middleware->validateCsrfTokens(except: ['webhooks/*']);
})


GHS, KES, MWK, NGN, RWF, TZS, UGX, USD, XAF, XOF, ZMW