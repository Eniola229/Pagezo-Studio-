<?php

/*
| Server-side ad measurement (X, Meta, TikTok). No browser pixels exist anywhere; the CSP blocks them.
| Keys come from .env. The owner switches platforms, events and regions in Admin > Tracking (stored as settings).
| [CONFIRM] API versions and event names below follow each platform's current docs as understood at build time; check them in
| Events Manager / Business Center before going live. Use the test-event buttons in Admin > Tracking.
*/
return [
    'events' => ['signup' => 'Sign up', 'trial_started' => 'Trial started', 'purchase' => 'Purchase'],

    'platforms' => [
        'meta' => [
            'name' => 'Meta (Facebook and Instagram)',
            'dataset_id' => env('META_DATASET_ID'),
            'access_token' => env('META_ACCESS_TOKEN'),
            'test_event_code' => env('META_TEST_EVENT_CODE'),
            'api_version' => env('META_API_VERSION', 'v23.0'),
            'event_names' => ['signup' => 'CompleteRegistration', 'trial_started' => 'StartTrial', 'purchase' => 'Purchase'],
            'batch' => 200,
        ],
        'tiktok' => [
            'name' => 'TikTok',
            'pixel_code' => env('TIKTOK_PIXEL_CODE'),
            'access_token' => env('TIKTOK_ACCESS_TOKEN'),
            'api_url' => env('TIKTOK_API_URL', 'https://business-api.tiktok.com/open_api/v1.3/event/track/'),
            'event_names' => ['signup' => 'CompleteRegistration', 'trial_started' => 'Subscribe', 'purchase' => 'CompletePayment'],
            'batch' => 50,
        ],
        'x' => [
            'name' => 'X (Twitter)',
            'pixel_id' => env('X_PIXEL_ID'),
            'consumer_key' => env('X_CONSUMER_KEY'),
            'consumer_secret' => env('X_CONSUMER_SECRET'),
            'access_token' => env('X_ACCESS_TOKEN'),
            'access_secret' => env('X_ACCESS_SECRET'),
            'api_version' => env('X_API_VERSION', '12'),
            // X needs an event ID created in X Events Manager for each event type.
            'event_ids' => ['signup' => env('X_EVENT_ID_SIGNUP'), 'trial_started' => env('X_EVENT_ID_TRIAL'), 'purchase' => env('X_EVENT_ID_PURCHASE')],
            'batch' => 100,
        ],
    ],

    'max_attempts' => 5,
];
