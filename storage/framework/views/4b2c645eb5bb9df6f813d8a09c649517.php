<?php ($b = brand()->all()); ?>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
<?php ($pageTitle = trim($__env->yieldContent('title'))); ?>
<title><?php echo e($pageTitle ? $pageTitle.' | '.$b['name'] : $b['name'].' - '.$b['tagline']); ?></title>
<?php if (! empty(trim($__env->yieldContent('description')))): ?><meta name="description" content="<?php echo $__env->yieldContent('description'); ?>"><?php endif; ?>
<?php if (! empty(trim($__env->yieldContent('noindex')))): ?><meta name="robots" content="noindex, nofollow"><?php endif; ?>
<?php if (! empty(trim($__env->yieldContent('canonical')))): ?><link rel="canonical" href="<?php echo $__env->yieldContent('canonical'); ?>"><?php endif; ?>
<meta property="og:site_name" content="<?php echo e($b['name']); ?>">
<meta property="og:title" content="<?php echo e($pageTitle ?: $b['name']); ?>">
<?php if (! empty(trim($__env->yieldContent('description')))): ?><meta property="og:description" content="<?php echo $__env->yieldContent('description'); ?>"><?php endif; ?>
<meta property="og:type" content="website">
<meta property="og:url" content="<?php echo e(url()->current()); ?>">
<?php if($b['og']): ?><meta property="og:image" content="<?php echo e($b['og']); ?>"><meta name="twitter:card" content="summary_large_image"><?php endif; ?>
<meta name="theme-color" content="#0F172A">
<?php if($b['favicon']): ?><link rel="icon" href="<?php echo e($b['favicon']); ?>"><?php else: ?><link rel="icon" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 32 32'%3E%3Crect width='32' height='32' rx='9' fill='%23FF6B5B'/%3E%3Ctext x='16' y='23' font-size='20' font-weight='800' text-anchor='middle' font-family='sans-serif' fill='%230F172A'%3EP%3C/text%3E%3C/svg%3E"><?php endif; ?>

<script nonce="<?php echo e($cspNonce ?? ''); ?>">(function(){var m=<?php echo e(\Illuminate\Support\Js::from($pz['theme'] ?? 'system')); ?>;if(m==='light'||m==='dark')document.documentElement.setAttribute('data-theme',m);window.PZ_PREF_URL='/preferences';window.PZ_COOKIE_DOMAIN=<?php echo e(\Illuminate\Support\Js::from(config('pagezo.cookie_domain') ?: '')); ?>;})();</script>
<link rel="stylesheet" href="<?php echo e(pz_asset('css/core.css')); ?>">
<?php /**PATH C:\Users\Admin\Desktop\pagezo\resources\views/partials/head.blade.php ENDPATH**/ ?>