<?php

/*
| Billing runs through Bachs.io (https://docs.bachs.io). Use the Bachs sandbox (BACHS_MODE=sandbox with an sk_sandbox_ key) for local
| testing, and switch to live with an sk_live_ key. Webhooks need a public URL locally (for example a tunnel) because Bachs calls you.
*/
return [
    'bachs' => [
        'mode' => env('BACHS_MODE', 'sandbox'), // sandbox | live
        'api_key' => env('BACHS_API_KEY'),       // sk_sandbox_... or sk_live_...
        'webhook_secret' => env('BACHS_WEBHOOK_SECRET'),
        'urls' => ['sandbox' => 'https://sandbox-api.bachs.io', 'live' => 'https://api.bachs.io'],
        'timeout' => 20,
        'webhook_tolerance' => 300, // seconds, as documented
        // Subscriptions are USD card only per the Bachs docs, so plans are always charged in USD.
        'plan_currency' => 'USD',
        // [CONFIRM] whether a one-off price override may be attached to a recurring product in the cart. Off: plan coupons are not sent.
        'plan_adhoc_pricing' => (bool) env('BACHS_PLAN_ADHOC_PRICING', false),
    ],

    // What happens to credits when a payment is refunded or charged back: reduce (take back what is unspent) | negative (allow a negative balance and flag).
    'refund_rule' => env('BILLING_REFUND_RULE', 'reduce'),
    // Hosts a checkout form may redirect to (CSP form-action). [CONFIRM] the hosted checkout domain in your Bachs dashboard.
    'checkout_hosts' => env('BILLING_CHECKOUT_HOSTS', 'https://*.bachs.io https://bachs.io'),
    'checkout_expires_minutes' => 60,

    'expiry_grace_days'   => 2,    // days after current_period_end before the scheduler checks/expires a normal subscription
    'past_due_grace_days' => 14,   // past_due subscriptions get longer: Bachs is still retrying the card
    'reminder_days'       => [3, 1],           // trial ending
    'expiry_reminder_days'         => [7, 5, 3, 1], // plans that are set to END: days before the end date
    'renewal_notice_days_yearly'   => [7],          // plans that RENEW by themselves, yearly: "you will be charged on..."
    'renewal_notice_days_monthly'  => [],           // monthly auto-renewals: off by default (one email every month is noisy); e.g. [3] to turn on
];
