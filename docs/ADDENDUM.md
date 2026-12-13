# Addendum to the build spec

Additions requested after the PDF, and deviations, so nothing is hidden.

## Added features
- **Clipper** (long video to short clips with captions): plan feature `clipper`, tool `clipper`. Built in Phase 5 with the record and clip tools.
- **Audio to video**: plan feature `audio_to_video`, tool `audio-to-video`. Built in Phase 4 with the video studio.
- **Language popup** on the globe button (language, currency, theme). Built in Phase 1.
- **Live support panel** modelled on the Orby screenshot. Built in Phase 1 with a working ticket backend and admin inbox.
- **Site media**: every image and video on the marketing site is a named slot managed in Admin > Site media.

## Deviations
- Two R2 buckets (private and public) because R2 public access is bucket-level.
- Content stored in the database (FAQs, tools, help) is single language; interface text is translatable through `lang/*.json`.
- CSP: scripts are strict (nonce, no inline handlers); `style-src` allows inline styles.
- No fake testimonials or logos are seeded. Testimonials show only when real rows exist.
- No HeyGen assets were copied. Media slots show a placeholder until you upload files.
- Admin navigation uses a full sidebar (Bachs style); the user app uses an icon rail (HeyGen style). They share one stylesheet and component set.

## Phase 2 decisions

- **Billing gateway:** only Bachs.io (sandbox for local testing). No fake gateway. Product-create, customer-create and refund-create API paths were not in the docs pages read, so the app never calls them: products are created in the Bachs dashboard and their IDs pasted in Admin > Plans / Credit packs; refunds are made in the Bachs dashboard and arrive through `refund.paid`.
- **Subscriptions are USD card only on Bachs.** Plans are always charged in USD and the UI says so. Packs may be charged in the customer's currency (`billing_currency`) when Bachs supports it for that currency.
- **Trials live on the Bachs product.** Plan `trial_days` must match the product. The Bachs docs show no card-free trial flag; whether a card is required for a trial is an owner decision in Bachs. Optional "no trial" product IDs let people who used their trial skip it.
- **Coupons:** Bachs checkout has no coupon field, so discounts apply to credit packs (the checkout sends a one-off price). Plan coupons are off until `BACHS_PLAN_ADHOC_PRICING=true` is confirmed with Bachs.
- **Credits at trial:** plan credits are granted when the trial starts (so people can try the product) and not again for the first paid period.
- **Partial refunds** update the payment status but do not take credits back automatically; full refunds reverse the credits granted by that payment (up to what is unspent, rule in `BILLING_REFUND_RULE`).
- **Final payment failure:** Bachs cancels (or marks unpaid) after its retries (1, 3, 5 days); the webhook moves the subscription to canceled/expired and the user resolves to the Free plan. Files and purchased credits stay.
- **Queues:** `php artisan pagezo:work` runs every queue (webhooks, billing, emails, tracking, default, ai, media, video).
- **Tracking:** X, Meta and TikTok API versions and event names are in `config/tracking.php` marked [CONFIRM]; verify with each platform's test tools before going live.
