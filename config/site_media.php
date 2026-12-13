<?php

/*
| Every image and video on the public site is a slot defined here (tools and templates add their own).
| key => [label, group, kind (image|video), aspect, hint]. The admin uploads the files in Admin > Site media.
| Until a file is uploaded the page shows a designed placeholder, so the site never looks broken.
*/
$slot = fn (string $label, string $group, string $kind, string $aspect, string $hint = '') => compact('label', 'group', 'kind', 'aspect', 'hint');

return [
    'slots' => [
        'home.hero.left' => $slot('Hero showcase, left video', 'Home', 'video', '4/5', 'Vertical clip shown at the left of the hero carousel.'),
        'home.hero.center' => $slot('Hero showcase, centre video', 'Home', 'video', '16/9', 'The main hero video. Looping, muted, under 15 seconds works best.'),
        'home.hero.right' => $slot('Hero showcase, right video', 'Home', 'video', '4/5', 'Vertical clip shown at the right of the hero carousel.'),
        'home.how.1' => $slot('How it works, step 1', 'Home', 'image', '4/3', 'Upload step.'),
        'home.how.2' => $slot('How it works, step 2', 'Home', 'image', '4/3', 'Choose a style step.'),
        'home.how.3' => $slot('How it works, step 3', 'Home', 'image', '4/3', 'Download and share step.'),
        'home.feature.clipper' => $slot('Spotlight: clipper', 'Home', 'video', '9/16', 'Vertical demo of a long video turning into short clips.'),
        'home.feature.audio' => $slot('Spotlight: audio to video', 'Home', 'video', '16/9', 'Demo of audio becoming a captioned video.'),
        'home.feature.recorder' => $slot('Spotlight: record and polish', 'Home', 'video', '16/9', 'Demo of a raw recording becoming a polished video.'),
        'home.before' => $slot('Before and after: before', 'Home', 'image', '4/5', 'The original phone photo.'),
        'home.after' => $slot('Before and after: after', 'Home', 'image', '4/5', 'The finished result.'),
        'home.audience.sellers' => $slot('Who it is for: sellers', 'Home', 'image', '1/1'),
        'home.audience.founders' => $slot('Who it is for: founders', 'Home', 'image', '1/1'),
        'home.audience.creators' => $slot('Who it is for: creators and clippers', 'Home', 'image', '1/1'),
        'home.audience.agencies' => $slot('Who it is for: agencies', 'Home', 'image', '1/1'),
        'home.audience.community' => $slot('Who it is for: coaches, churches and NGOs', 'Home', 'image', '1/1'),
        'home.cta.art' => $slot('Closing call to action artwork', 'Home', 'image', '3/2'),

        'tools.hero.art' => $slot('Tools page hero artwork', 'Tools page', 'image', '4/3'),
        'templates.hero.art' => $slot('Templates page hero artwork', 'Templates page', 'image', '4/3'),
        'pricing.hero.art' => $slot('Pricing page hero artwork', 'Pricing', 'image', '1/1', 'Decorative artwork at the right of the pricing hero.'),
        'about.hero' => $slot('About page hero', 'About', 'image', '16/9'),
        'about.story' => $slot('About page story image', 'About', 'image', '4/3'),
        'help.hero.art' => $slot('Help centre hero artwork', 'Help centre', 'image', '4/3'),

        'auth.side' => $slot('Sign-in side panel (default)', 'Sign in and register', 'image', '3/4', 'Background of the left panel on all sign-in and register pages when no page-specific file is set.'),
        'auth.side.login' => $slot('Login page side panel', 'Sign in and register', 'video', '4/5', 'Shown beside the login form on large screens.'),
        'auth.side.register' => $slot('Register page side panel', 'Sign in and register', 'video', '4/5', 'Shown beside the register form on large screens.'),

        'app.home.banner' => $slot('Dashboard home banner', 'User dashboard', 'image', '21/9', 'Announcement banner at the top of the dashboard.'),
        'app.empty.projects' => $slot('Empty projects illustration', 'User dashboard', 'image', '1/1'),
    ],
];
