# Pagezo Studio

Laravel 12, Blade only, MySQL, Cloudflare R2, Brevo mail, Bachs.io billing.
Built in 5 phases. This README is updated with every phase zip.

- `ABOUT-ME.md` - plain product brief (for launch videos).
- `docs/ADDENDUM.md` - decisions and additions.

---

## 1. Install (local)

You need: PHP 8.3 (pdo_mysql, intl, mbstring, gd, zip, bcmath), Composer 2, MySQL 8, Node 20+.

### Step 1 - Install the packages

Run this once, inside the project folder:

```
composer require bacon/bacon-qr-code geoip2/geoip2 laravel/socialite league/flysystem-aws-s3-v3 pragmarx/google2fa spatie/laravel-permission laravel/tinker
composer require --dev pestphp/pest pestphp/pest-plugin-laravel fakerphp/faker mockery/mockery laravel/pint larastan/larastan nunomaduro/collision
```

(Laravel itself, `laravel/framework`, is already in `composer.json`. If Composer says a package is already required, that is fine.)

### Step 2 - Fonts, env and key

```
npm install
cp .env.example .env
php artisan key:generate
```

### Step 3 - Database

Create an empty MySQL database, then fill `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD` in `.env`.

### Step 4 - Hosts

The marketing site, the app and the admin panel each need their own host name. Add this to your hosts file
(`C:\Windows\System32\drivers\etc\hosts` or `/etc/hosts`):

```
127.0.0.1  pagezo.test app.pagezo.test admin.pagezo.test
```

and set in `.env` (these are the defaults):

```
PAGEZO_DOMAINS=pagezo.test
PAGEZO_APP_HOST=app.pagezo.test
PAGEZO_ADMIN_HOST=admin.pagezo.test
```

If you use `php artisan serve --port=8000`, also set `PAGEZO_PORT=8000`.

### Step 5 - Build the database and create the owner

```
php artisan migrate --seed
php artisan pagezo:make-super-admin you@example.com
php artisan pagezo:sync-site-media
```

### Step 6 - Start everything

Open three terminals in the project folder:

| Terminal | Command | What it does |
|---|---|---|
| 1 | `php artisan serve` (or your XAMPP/Nginx) | The website |
| 2 | `php artisan pagezo:work` | The queue worker. Runs **every** queue: webhooks, billing, emails, tracking, default, ai, media, video |
| 3 | `php artisan schedule:work` | The scheduler (rates, reminders, clean-ups) |

Use `pagezo:work` instead of `queue:work`. A plain `queue:work` only reads the `default` queue and would silently
skip emails and webhooks. The queue list lives in `config/pagezo.php` under `queues`; if you add a queue name, add it there.
If you ever want to run queues separately, the equivalent is
`php artisan queue:work --queue=webhooks,billing,emails,tracking,default,ai,media,video`.

### Step 7 - First sign-in

Open `http://admin.pagezo.test`, sign in, scan the QR code to set up two-factor, then go to Settings > Branding and Site media.

Without R2 credentials, `MEDIA_DISK=public` keeps uploads on your computer so you can test everything.

---

## 2. Bachs.io billing (Phase 2)

There is no fake payment mode. Local testing uses the **Bachs sandbox**.

1. In the Bachs dashboard, switch to sandbox and create an API key (it starts with `sk_sandbox_`).
2. In `.env`:
   ```
   BACHS_MODE=sandbox
   BACHS_API_KEY=sk_sandbox_xxx
   BACHS_WEBHOOK_SECRET=whsec_xxx
   ```
3. Webhooks: Bachs must reach your computer. Start a tunnel (for example `cloudflared tunnel --url http://localhost:8000` or ngrok)
   and add the webhook endpoint in Bachs: `https://YOUR-TUNNEL/webhooks/bachs`. Copy its signing secret into `BACHS_WEBHOOK_SECRET`.
4. For each plan, create two products in Bachs (monthly and yearly) and paste the product IDs (`prod_...`) in Admin > Plans.
   For each credit pack, create a one-time product and paste its ID in Admin > Credit packs.
5. Make sure `php artisan pagezo:work` is running: webhooks are processed by the queue.

Subscriptions on Bachs are charged in USD by card. One-time packs can be charged in the customer's currency.

---

## 3. Other services

- **Domains:** only `.env` changes (`PAGEZO_DOMAINS`, `PAGEZO_APP_HOST`, `PAGEZO_ADMIN_HOST`, optional `PAGEZO_COOKIE_DOMAIN`). Then `php artisan optimize:clear`.
- **Cloudflare R2:** two buckets, one private (`R2_BUCKET`) and one public (`R2_PUBLIC_BUCKET` with `R2_PUBLIC_URL`). CORS on both: your app and admin hosts, methods `GET, PUT, HEAD`, headers `*`, expose header `ETag`. Set `MEDIA_DISK=r2`.
- **Google sign-in:** OAuth client with redirect `https://YOUR-APP-HOST/auth/google/callback`; set `GOOGLE_CLIENT_ID` and `GOOGLE_CLIENT_SECRET`.
- **Brevo mail:** `MAIL_MAILER=brevo`, `BREVO_API_KEY`, `MAIL_FROM_ADDRESS`. Use `MAIL_MAILER=log` locally.

---

## 4. Deploying

- **Docker / Pxxl / VPS:** the `Dockerfile` runs nginx, PHP-FPM, the all-queues worker and the scheduler together (port 8080). Set env vars in the host panel; `RUN_MIGRATIONS=true` migrates at start.
- **Plain PHP host:** point each domain at `public/`, set env, run migrations, then run `php artisan pagezo:work` and a cron `* * * * * php /path/artisan schedule:run`.
- Behind a proxy set `TRUSTED_PROXIES=*`.

---

## 5. Where things live

`routes/web.php` hosts and routes, `app/Http/Controllers/{Auth,Marketing,App,Admin}`, `app/Services`, `config/pagezo.php`, `config/billing.php`, `config/site_media.php` (every image/video slot), `config/admin_content.php` (admin editors), `resources/views`, `public/assets`.

Translations: `lang/CODE.json`, keyed by the English text. English is built in.

Tests: `vendor/bin/pest`.

---

## 6. Honest status

The code was written without PHP frameworks available in the build environment. Every PHP file passes a syntax check, but the app has **not been booted, migrated or rendered**. Expect small runtime fixes on first run and report them.

Phase 1 (done): marketing site, accounts, admin team and panel, site media, currency, support widget.
Phase 2 (this zip): plans, packs, coupons, credit ledger, Bachs billing and webhooks, Feature Manager, usage limits, server-side ad tracking, admin Payments, Plans, Feature manager, Tracking, Webhooks, Reports.

Phase 2 not verified / needs you:
- Nothing was run (no PHP packages available here), so run `vendor/bin/pest` first; the Phase 2 tests are in `tests/Feature/BillingFlowTest.php`.
- Bachs paths for creating products, customers and refunds were not in the docs pages read, so you create products in the Bachs dashboard and paste their IDs; refunds are made in the Bachs dashboard.
- Bachs checkout domain for the CSP (`BILLING_CHECKOUT_HOSTS`), trial-without-card behaviour, and plan coupons are marked [CONFIRM] in `docs/ADDENDUM.md`.
- X, Meta and TikTok API versions and event names are marked [CONFIRM] in `config/tracking.php`; use Admin > Tracking test events.
- Partial refunds do not take credits back automatically.
Still to come: translations (pcm, fr, es, pt, ar, sw), Phase 3 photo studio and AI layer, Phase 4 video studio, Phase 5 record, polish, hardening.
