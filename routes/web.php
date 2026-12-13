<?php

declare(strict_types=1);

use App\Http\Controllers\Admin;
use App\Http\Controllers\App as UserApp;
use App\Http\Controllers\Auth;
use App\Http\Controllers\Marketing;
use App\Http\Controllers\PreferenceController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Routes are grouped by host. Domain groups are registered first so that '/' on the admin and app hosts
| is never captured by the marketing home route. Hosts come from .env (PAGEZO_ADMIN_HOST, PAGEZO_APP_HOST,
| PAGEZO_DOMAINS), so nothing here is hard-coded to a domain.
|--------------------------------------------------------------------------
*/

/* ------------------------------ ADMIN HOST ------------------------------ */
Route::domain((string) config('pagezo.admin_host'))->name('admin.')->group(function () {
    Route::middleware('guest:admin')->group(function () {
        Route::get('/login', [Admin\Auth\LoginController::class, 'show'])->name('login');
        Route::post('/login', [Admin\Auth\LoginController::class, 'store'])->middleware('throttle:login')->name('login.store');
        Route::get('/forgot-password', [Admin\Auth\PasswordResetController::class, 'request'])->name('password.request');
        Route::post('/forgot-password', [Admin\Auth\PasswordResetController::class, 'email'])->middleware('throttle:password')->name('password.email');
        Route::get('/reset-password/{token}', [Admin\Auth\PasswordResetController::class, 'show'])->name('password.reset');
        Route::post('/reset-password', [Admin\Auth\PasswordResetController::class, 'update'])->middleware('throttle:password')->name('password.update');
    });

    // Invitation acceptance and the 2FA steps happen before the admin is fully signed in.
    Route::get('/invitations/{token}', [Admin\Auth\InvitationController::class, 'show'])->name('invitation.show');
    Route::post('/invitations/{token}', [Admin\Auth\InvitationController::class, 'accept'])->middleware('throttle:password')->name('invitation.accept');
    Route::get('/two-factor', [Admin\Auth\TwoFactorController::class, 'challenge'])->name('two-factor.challenge');
    Route::post('/two-factor', [Admin\Auth\TwoFactorController::class, 'verify'])->middleware('throttle:two-factor')->name('two-factor.verify');
    Route::get('/two-factor/setup', [Admin\Auth\TwoFactorController::class, 'setup'])->name('two-factor.setup');
    Route::post('/two-factor/setup', [Admin\Auth\TwoFactorController::class, 'confirm'])->middleware('throttle:two-factor')->name('two-factor.confirm');

    Route::middleware(['auth:admin', 'admin.active'])->group(function () {
        Route::post('/logout', [Admin\Auth\LoginController::class, 'destroy'])->name('logout');
        Route::get('/', [Admin\DashboardController::class, 'index'])->name('dashboard');
        Route::get('/setup', [Admin\SetupController::class, 'index'])->name('setup');
        Route::get('/search', [Admin\SearchController::class, 'index'])->name('search');

        Route::get('/account', [Admin\AccountController::class, 'show'])->name('account');
        Route::put('/account', [Admin\AccountController::class, 'update'])->name('account.update');
        Route::put('/account/password', [Admin\AccountController::class, 'password'])->name('account.password');
        Route::post('/account/recovery-codes', [Admin\AccountController::class, 'regenerateCodes'])->name('account.recovery-codes');
        Route::delete('/account/sessions', [Admin\AccountController::class, 'signOutEverywhere'])->name('account.sessions.destroy');

        Route::middleware('can:customers.view')->group(function () {
            Route::get('/customers', [Admin\CustomerController::class, 'index'])->name('customers.index');
            Route::get('/customers/{user}', [Admin\CustomerController::class, 'show'])->name('customers.show');
        });
        Route::middleware('can:customers.suspend')->group(function () {
            Route::post('/customers/{user}/suspend', [Admin\CustomerController::class, 'suspend'])->name('customers.suspend');
            Route::post('/customers/{user}/unsuspend', [Admin\CustomerController::class, 'unsuspend'])->name('customers.unsuspend');
            Route::post('/customers/{user}/sign-out', [Admin\CustomerController::class, 'signOut'])->name('customers.sign-out');
        });

        Route::middleware('can:support.reply')->group(function () {
            Route::get('/support', [Admin\SupportController::class, 'index'])->name('support.index');
            Route::get('/support/canned', [Admin\SupportController::class, 'canned'])->name('support.canned');
            Route::get('/support/{ticket}', [Admin\SupportController::class, 'show'])->name('support.show');
            Route::post('/support/{ticket}/reply', [Admin\SupportController::class, 'reply'])->name('support.reply');
            Route::post('/support/{ticket}/status', [Admin\SupportController::class, 'status'])->name('support.status');
            Route::post('/support/{ticket}/assign', [Admin\SupportController::class, 'assign'])->name('support.assign');
        });

        Route::middleware('can:admins.manage')->group(function () {
            Route::get('/admins', [Admin\AdminTeamController::class, 'index'])->name('admins.index');
            Route::post('/admins/invite', [Admin\AdminTeamController::class, 'invite'])->name('admins.invite');
            Route::post('/admins/invitations/{invitation}/resend', [Admin\AdminTeamController::class, 'resend'])->name('admins.invitations.resend');
            Route::delete('/admins/invitations/{invitation}', [Admin\AdminTeamController::class, 'revoke'])->name('admins.invitations.revoke');
            Route::put('/admins/{admin}/role', [Admin\AdminTeamController::class, 'role'])->name('admins.role');
            Route::post('/admins/{admin}/suspend', [Admin\AdminTeamController::class, 'suspend'])->name('admins.suspend');
            Route::post('/admins/{admin}/unsuspend', [Admin\AdminTeamController::class, 'unsuspend'])->name('admins.unsuspend');
            Route::post('/admins/{admin}/reset-2fa', [Admin\AdminTeamController::class, 'resetTwoFactor'])->name('admins.reset-2fa');
            Route::delete('/admins/{admin}', [Admin\AdminTeamController::class, 'destroy'])->name('admins.destroy');
        });

        // Every image and video on the public site, by slot.
        Route::middleware('can:media.manage')->group(function () {
            Route::get('/site-media', [Admin\SiteMediaController::class, 'index'])->name('site-media.index');
            Route::put('/site-media/{slot}', [Admin\SiteMediaController::class, 'update'])->name('site-media.update');
            Route::post('/site-media/{slot}/clear', [Admin\SiteMediaController::class, 'clear'])->name('site-media.clear');
            Route::get('/media', [Admin\MediaLibraryController::class, 'index'])->name('media.index');
            Route::delete('/media/{file}', [Admin\MediaLibraryController::class, 'destroy'])->name('media.destroy');
        });

        Route::middleware('can:payments.view')->group(function () {
            Route::get('/payments', [Admin\BillingAdminController::class, 'payments'])->name('payments.index');
            Route::get('/payments/{payment}', [Admin\BillingAdminController::class, 'payment'])->name('payments.show');
        });
        Route::middleware('can:plans.edit')->group(function () {
            Route::get('/plans', [Admin\BillingAdminController::class, 'plans'])->name('plans.index');
            Route::get('/plans/{plan}/edit', [Admin\BillingAdminController::class, 'editPlan'])->name('plans.edit');
            Route::put('/plans/{plan}', [Admin\BillingAdminController::class, 'updatePlan'])->name('plans.update');
        });
        Route::middleware('can:features.manage')->group(function () {
            Route::get('/features', [Admin\FeatureController::class, 'index'])->name('features.index');
            Route::put('/features/matrix', [Admin\FeatureController::class, 'saveMatrix'])->name('features.matrix');
            Route::put('/features/{feature}/status', [Admin\FeatureController::class, 'status'])->name('features.status');
            Route::post('/features/pauses', [Admin\FeatureController::class, 'addPause'])->name('features.pauses.add');
            Route::delete('/features/pauses/{pause}', [Admin\FeatureController::class, 'removePause'])->name('features.pauses.remove');
            Route::post('/features/overrides', [Admin\FeatureController::class, 'addOverride'])->name('features.overrides.add');
            Route::delete('/features/overrides/{override}', [Admin\FeatureController::class, 'removeOverride'])->name('features.overrides.remove');
        });
        Route::middleware('can:tracking.manage')->group(function () {
            Route::get('/tracking', [Admin\TrackingController::class, 'index'])->name('tracking.index');
            Route::put('/tracking', [Admin\TrackingController::class, 'update'])->name('tracking.update');
            Route::post('/tracking/test', [Admin\TrackingController::class, 'test'])->name('tracking.test');
        });
        Route::middleware('can:webhooks.view')->group(function () {
            Route::get('/webhooks', [Admin\BillingAdminController::class, 'webhooks'])->name('webhooks.index');
            Route::post('/webhooks/{event}/retry', [Admin\BillingAdminController::class, 'retryWebhook'])->name('webhooks.retry');
        });
        Route::get('/reports', [Admin\BillingAdminController::class, 'reports'])->middleware('can:reports.view')->name('reports.index');
        Route::post('/customers/{user}/credits', [Admin\BillingAdminController::class, 'adjustCredits'])->middleware('can:customers.manage')->name('customers.credits');

        Route::middleware('can:content.manage')->prefix('content')->name('content.')->group(function () {
            foreach (['tools', 'templates', 'faqs', 'testimonials', 'help-articles', 'help-categories'] as $resource) {
                Route::get("/$resource", [Admin\Content\ContentController::class, 'index'])->defaults('resource', $resource)->name("$resource.index");
                Route::get("/$resource/create", [Admin\Content\ContentController::class, 'create'])->defaults('resource', $resource)->name("$resource.create");
                Route::post("/$resource", [Admin\Content\ContentController::class, 'store'])->defaults('resource', $resource)->name("$resource.store");
                Route::get("/$resource/{id}/edit", [Admin\Content\ContentController::class, 'edit'])->defaults('resource', $resource)->name("$resource.edit");
                Route::put("/$resource/{id}", [Admin\Content\ContentController::class, 'update'])->defaults('resource', $resource)->name("$resource.update");
                Route::delete("/$resource/{id}", [Admin\Content\ContentController::class, 'destroy'])->defaults('resource', $resource)->name("$resource.destroy");
            }
        });
        Route::middleware('can:plans.edit')->prefix('content')->name('content.')->group(function () {
            foreach (['credit-packs', 'coupons'] as $resource) {
                Route::get("/$resource", [Admin\Content\ContentController::class, 'index'])->defaults('resource', $resource)->name("$resource.index");
                Route::get("/$resource/create", [Admin\Content\ContentController::class, 'create'])->defaults('resource', $resource)->name("$resource.create");
                Route::post("/$resource", [Admin\Content\ContentController::class, 'store'])->defaults('resource', $resource)->name("$resource.store");
                Route::get("/$resource/{id}/edit", [Admin\Content\ContentController::class, 'edit'])->defaults('resource', $resource)->name("$resource.edit");
                Route::put("/$resource/{id}", [Admin\Content\ContentController::class, 'update'])->defaults('resource', $resource)->name("$resource.update");
                Route::delete("/$resource/{id}", [Admin\Content\ContentController::class, 'destroy'])->defaults('resource', $resource)->name("$resource.destroy");
            }
        });
        Route::middleware('can:content.manage')->group(function () {
            Route::get('/seo', [Admin\SeoController::class, 'index'])->name('seo.index');
            Route::put('/seo', [Admin\SeoController::class, 'update'])->name('seo.update');
        });

        Route::middleware('can:legal.manage')->group(function () {
            Route::get('/legal', [Admin\LegalController::class, 'index'])->name('legal.index');
            Route::get('/legal/{slug}', [Admin\LegalController::class, 'edit'])->name('legal.edit');
            Route::post('/legal/{slug}', [Admin\LegalController::class, 'publish'])->name('legal.publish');
        });

        Route::middleware('can:languages.manage')->group(function () {
            Route::get('/languages', [Admin\LanguageController::class, 'index'])->name('languages.index');
            Route::post('/languages', [Admin\LanguageController::class, 'store'])->name('languages.store');
            Route::put('/languages/{language}', [Admin\LanguageController::class, 'update'])->name('languages.update');
            Route::delete('/languages/{language}', [Admin\LanguageController::class, 'destroy'])->name('languages.destroy');
        });

        Route::prefix('settings')->name('settings.')->group(function () {
            Route::middleware('can:branding.manage')->group(function () {
                Route::get('/branding', [Admin\SettingsController::class, 'branding'])->name('branding');
                Route::put('/branding', [Admin\SettingsController::class, 'updateBranding'])->name('branding.update');
            });
            Route::middleware('can:settings.manage')->group(function () {
                Route::get('/general', [Admin\SettingsController::class, 'general'])->name('general');
                Route::put('/general', [Admin\SettingsController::class, 'updateGeneral'])->name('general.update');
                Route::get('/currency', [Admin\SettingsController::class, 'currency'])->name('currency');
                Route::put('/currency', [Admin\SettingsController::class, 'updateCurrency'])->name('currency.update');
                Route::post('/currency/refresh', [Admin\SettingsController::class, 'refreshRates'])->name('currency.refresh');
            });
        });

        Route::get('/audit', [Admin\AuditController::class, 'index'])->middleware('can:audit.view')->name('audit.index');

        Route::prefix('uploads')->name('uploads.')->middleware('throttle:uploads')->group(function () {
            Route::post('/init', [Admin\UploadController::class, 'init'])->name('init');
            Route::post('/direct', [Admin\UploadController::class, 'direct'])->name('direct');
            Route::post('/part', [Admin\UploadController::class, 'part'])->name('part');
            Route::post('/complete', [Admin\UploadController::class, 'complete'])->name('complete');
            Route::post('/abort', [Admin\UploadController::class, 'abort'])->name('abort');
        });
    });
});

/* ------------------------------- APP HOST ------------------------------- */
Route::domain((string) config('pagezo.app_host'))->group(function () {
    Route::middleware('guest')->group(function () {
        Route::get('/login', [Auth\LoginController::class, 'show'])->name('login');
        Route::post('/login', [Auth\LoginController::class, 'store'])->middleware('throttle:login')->name('login.store');
        Route::get('/register', [Auth\RegisterController::class, 'show'])->name('register');
        Route::post('/register', [Auth\RegisterController::class, 'store'])->middleware('throttle:register')->name('register.store');
        Route::get('/forgot-password', [Auth\PasswordResetController::class, 'request'])->name('password.request');
        Route::post('/forgot-password', [Auth\PasswordResetController::class, 'email'])->middleware('throttle:password')->name('password.email');
        Route::get('/reset-password/{token}', [Auth\PasswordResetController::class, 'show'])->name('password.reset');
        Route::post('/reset-password', [Auth\PasswordResetController::class, 'update'])->middleware('throttle:password')->name('password.update');
        Route::get('/auth/google', [Auth\GoogleController::class, 'redirect'])->name('google.redirect');
        Route::get('/auth/google/callback', [Auth\GoogleController::class, 'callback'])->name('google.callback');
    });

    Route::get('/two-factor', [Auth\TwoFactorChallengeController::class, 'show'])->name('two-factor.challenge');
    Route::post('/two-factor', [Auth\TwoFactorChallengeController::class, 'verify'])->middleware('throttle:two-factor')->name('two-factor.verify');

    Route::middleware('auth')->group(function () {
        Route::post('/logout', [Auth\LoginController::class, 'destroy'])->name('logout');
        Route::get('/email/verify', [Auth\EmailVerificationController::class, 'notice'])->name('verification.notice');
        Route::get('/email/verify/{id}/{hash}', [Auth\EmailVerificationController::class, 'verify'])->middleware(['signed:relative', 'throttle:6,1'])->name('verification.verify');
        Route::post('/email/verification-notification', [Auth\EmailVerificationController::class, 'send'])->middleware('throttle:6,1')->name('verification.send');
    });

    Route::middleware(['auth', 'user.active', 'verified'])->group(function () {
        Route::get('/', [UserApp\HomeController::class, 'index'])->name('app.home');
        Route::get('/projects', [UserApp\ProjectsController::class, 'index'])->name('app.projects.index');
        Route::get('/create', [UserApp\ToolsController::class, 'index'])->name('app.tools.index');
        Route::prefix('billing')->name('app.billing')->group(function () {
            Route::get('/', [UserApp\BillingController::class, 'index'])->name('');
            Route::post('/packs/{pack}', [UserApp\BillingController::class, 'buyPack'])->name('.pack')->middleware('throttle:10,1');
            Route::post('/plans/{plan}', [UserApp\BillingController::class, 'subscribe'])->name('.plan')->middleware('throttle:10,1');
            Route::post('/cancel', [UserApp\BillingController::class, 'cancel'])->name('.cancel')->middleware('throttle:10,1');
            Route::get('/portal', [UserApp\BillingController::class, 'portal'])->name('.portal');
            Route::put('/profile', [UserApp\BillingController::class, 'profile'])->name('.profile');
            Route::get('/invoices/{invoice}', [UserApp\BillingController::class, 'invoice'])->name('.invoice');
        });

        Route::get('/library', [UserApp\LibraryController::class, 'index'])->name('app.library.index');
        Route::delete('/library/{file}', [UserApp\LibraryController::class, 'destroy'])->name('app.library.destroy');

        Route::prefix('settings')->name('app.settings.')->group(function () {
            Route::get('/', [UserApp\SettingsController::class, 'profile'])->name('profile');
            Route::put('/', [UserApp\SettingsController::class, 'updateProfile'])->name('profile.update');
            Route::get('/security', [UserApp\SettingsController::class, 'security'])->name('security');
            Route::put('/password', [UserApp\SettingsController::class, 'password'])->name('password');
            Route::post('/two-factor', [UserApp\SettingsController::class, 'enableTwoFactor'])->name('two-factor.enable');
            Route::post('/two-factor/confirm', [UserApp\SettingsController::class, 'confirmTwoFactor'])->name('two-factor.confirm');
            Route::delete('/two-factor', [UserApp\SettingsController::class, 'disableTwoFactor'])->name('two-factor.disable');
            Route::post('/sign-out-everywhere', [UserApp\SettingsController::class, 'signOutEverywhere'])->name('sign-out-everywhere');
            Route::get('/preferences', [UserApp\SettingsController::class, 'preferences'])->name('preferences');
            Route::put('/preferences', [UserApp\SettingsController::class, 'updatePreferences'])->name('preferences.update');
        });

        Route::prefix('uploads')->name('app.uploads.')->middleware('throttle:uploads')->group(function () {
            Route::post('/init', [UserApp\UploadController::class, 'init'])->name('init');
            Route::post('/direct', [UserApp\UploadController::class, 'direct'])->name('direct');
            Route::post('/part', [UserApp\UploadController::class, 'part'])->name('part');
            Route::post('/complete', [UserApp\UploadController::class, 'complete'])->name('complete');
            Route::post('/abort', [UserApp\UploadController::class, 'abort'])->name('abort');
        });

        Route::prefix('support')->middleware('throttle:support')->name('app.support.')->group(function () {
            Route::get('/search', [UserApp\SupportController::class, 'search'])->name('search');
            Route::get('/tickets', [UserApp\SupportController::class, 'tickets'])->name('tickets');
            Route::post('/tickets', [UserApp\SupportController::class, 'create'])->name('create');
            Route::get('/tickets/{ticket}', [UserApp\SupportController::class, 'show'])->name('show');
            Route::post('/tickets/{ticket}/messages', [UserApp\SupportController::class, 'message'])->name('message');
            Route::get('/notifications', [UserApp\SupportController::class, 'notifications'])->name('notifications');
        });

        Route::get('/media/{file}', [UserApp\MediaController::class, 'show'])->middleware('signed:relative')->name('media.private');
    });

    Route::post('/preferences/{kind}', [PreferenceController::class, 'update'])->middleware('throttle:prefs')->name('app.preferences');
});

/* ----------------------------- MARKETING HOSTS ----------------------------- */
Route::middleware('host:marketing')->group(function () {
    Route::get('/', [Marketing\HomeController::class, 'index'])->name('home');
    Route::get('/pricing', [Marketing\PricingController::class, 'index'])->name('pricing');
    Route::get('/tools', [Marketing\ToolsController::class, 'index'])->name('tools.index');
    Route::get('/tools/{slug}', [Marketing\ToolsController::class, 'show'])->name('tools.show');
    Route::get('/templates', [Marketing\TemplatesController::class, 'index'])->name('templates.index');
    Route::get('/help', [Marketing\HelpController::class, 'index'])->name('help.index');
    Route::get('/help/search', [Marketing\HelpController::class, 'search'])->name('help.search');
    Route::get('/help/{category}', [Marketing\HelpController::class, 'category'])->name('help.category');
    Route::get('/help/{category}/{article}', [Marketing\HelpController::class, 'article'])->name('help.article');
    Route::get('/about', [Marketing\PageController::class, 'about'])->name('about');
    Route::get('/contact', [Marketing\ContactController::class, 'show'])->name('contact');
    Route::post('/contact', [Marketing\ContactController::class, 'send'])->middleware('throttle:contact')->name('contact.send');
    Route::get('/legal/{slug}', [Marketing\LegalController::class, 'show'])->name('legal.show');
    Route::get('/sitemap.xml', [Marketing\SitemapController::class, 'index'])->name('sitemap');
    Route::post('/preferences/{kind}', [PreferenceController::class, 'update'])->middleware('throttle:prefs')->name('preferences');
});
