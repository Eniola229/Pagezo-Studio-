<?php

/* Admin sidebar. Every item is permission-gated; Super Admin sees everything. */
return [
    ['label' => null, 'items' => [
        ['label' => 'Home', 'route' => 'admin.dashboard', 'icon' => 'home', 'permission' => null, 'match' => 'admin.dashboard'],
        ['label' => 'Setup', 'route' => 'admin.setup', 'icon' => 'check-circle', 'permission' => null, 'match' => 'admin.setup'],
    ]],
    ['label' => 'People', 'items' => [
        ['label' => 'Customers', 'route' => 'admin.customers.index', 'icon' => 'users', 'permission' => 'customers.view', 'match' => 'admin.customers.*'],
        ['label' => 'Support', 'route' => 'admin.support.index', 'icon' => 'life-buoy', 'permission' => 'support.reply', 'match' => 'admin.support.*'],
        ['label' => 'Admin team', 'route' => 'admin.admins.index', 'icon' => 'shield', 'permission' => 'admins.manage', 'match' => 'admin.admins.*'],
    ]],
    ['label' => 'Money', 'items' => [
        ['label' => 'Payments', 'route' => 'admin.payments.index', 'icon' => 'credit-card', 'permission' => 'payments.view', 'match' => 'admin.payments.*'],
        ['label' => 'Plans', 'route' => 'admin.plans.index', 'icon' => 'layers', 'permission' => 'plans.edit', 'match' => 'admin.plans.*'],
        ['label' => 'Credit packs', 'route' => 'admin.content.credit-packs.index', 'icon' => 'coins', 'permission' => 'plans.edit', 'match' => 'admin.content.credit-packs.*'],
        ['label' => 'Coupons', 'route' => 'admin.content.coupons.index', 'icon' => 'tag', 'permission' => 'plans.edit', 'match' => 'admin.content.coupons.*'],
        ['label' => 'Feature manager', 'route' => 'admin.features.index', 'icon' => 'toggle-left', 'permission' => 'features.manage', 'match' => 'admin.features.*'],
        ['label' => 'Reports', 'route' => 'admin.reports.index', 'icon' => 'bar-chart', 'permission' => 'reports.view', 'match' => 'admin.reports.*'],
    ]],
    ['label' => 'Website', 'items' => [
        ['label' => 'Site media', 'route' => 'admin.site-media.index', 'icon' => 'image', 'permission' => 'media.manage', 'match' => 'admin.site-media.*'],
        ['label' => 'Tools', 'route' => 'admin.content.tools.index', 'icon' => 'sparkles', 'permission' => 'content.manage', 'match' => 'admin.content.tools.*'],
        ['label' => 'Templates', 'route' => 'admin.content.templates.index', 'icon' => 'layout', 'permission' => 'content.manage', 'match' => 'admin.content.templates.*'],
        ['label' => 'FAQs', 'route' => 'admin.content.faqs.index', 'icon' => 'help-circle', 'permission' => 'content.manage', 'match' => 'admin.content.faqs.*'],
        ['label' => 'Testimonials', 'route' => 'admin.content.testimonials.index', 'icon' => 'message-square', 'permission' => 'content.manage', 'match' => 'admin.content.testimonials.*'],
        ['label' => 'Help articles', 'route' => 'admin.content.help-articles.index', 'icon' => 'book-open', 'permission' => 'content.manage', 'match' => 'admin.content.help-articles.*'],
        ['label' => 'Help categories', 'route' => 'admin.content.help-categories.index', 'icon' => 'folder', 'permission' => 'content.manage', 'match' => 'admin.content.help-categories.*'],
        ['label' => 'Page SEO', 'route' => 'admin.seo.index', 'icon' => 'search', 'permission' => 'content.manage', 'match' => 'admin.seo.*'],
        ['label' => 'Legal documents', 'route' => 'admin.legal.index', 'icon' => 'file-text', 'permission' => 'legal.manage', 'match' => 'admin.legal.*'],
        ['label' => 'Languages', 'route' => 'admin.languages.index', 'icon' => 'globe', 'permission' => 'languages.manage', 'match' => 'admin.languages.*'],
        ['label' => 'Media library', 'route' => 'admin.media.index', 'icon' => 'folder-open', 'permission' => 'media.manage', 'match' => 'admin.media.*'],
    ]],
    ['label' => 'System', 'items' => [
        ['label' => 'Branding', 'route' => 'admin.settings.branding', 'icon' => 'palette', 'permission' => 'branding.manage', 'match' => 'admin.settings.branding*'],
        ['label' => 'Settings', 'route' => 'admin.settings.general', 'icon' => 'settings', 'permission' => 'settings.manage', 'match' => 'admin.settings.general*'],
        ['label' => 'Currency', 'route' => 'admin.settings.currency', 'icon' => 'coins', 'permission' => 'settings.manage', 'match' => 'admin.settings.currency*'],
        ['label' => 'Tracking', 'route' => 'admin.tracking.index', 'icon' => 'activity', 'permission' => 'tracking.manage', 'match' => 'admin.tracking.*'],
        ['label' => 'Webhooks', 'route' => 'admin.webhooks.index', 'icon' => 'zap', 'permission' => 'webhooks.view', 'match' => 'admin.webhooks.*'],
        ['label' => 'Audit log', 'route' => 'admin.audit.index', 'icon' => 'clipboard-list', 'permission' => 'audit.view', 'match' => 'admin.audit.*'],
    ]],
];
