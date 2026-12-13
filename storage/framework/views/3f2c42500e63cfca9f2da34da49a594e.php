<!DOCTYPE html>
<html lang="en" dir="ltr">
<head>
<?php echo $__env->make('partials.head', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
<link rel="stylesheet" href="<?php echo e(pz_asset('css/site.css')); ?>">
<link rel="stylesheet" href="<?php echo e(pz_asset('css/app.css')); ?>">
<meta name="robots" content="noindex, nofollow">
</head>
<body class="app-body">
<main id="main" style="min-height:100vh;display:grid;place-items:center;padding:24px var(--gutter)">
  <div style="width:100%;max-width:440px">
    <div class="row g12 mb24" style="justify-content:center"><span class="brand__mark" aria-hidden="true"><?php echo e(mb_strtoupper(mb_substr($brand['name'], 0, 1))); ?></span><strong class="h3"><?php echo e($brand['name']); ?> <span class="muted" style="font-weight:500">Admin</span></strong></div>
    <div class="card" style="padding:32px">
      <?php echo $__env->make('components.flash', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
      <?php echo $__env->yieldContent('content'); ?>
    </div>
  </div>
</main>
<script src="<?php echo e(pz_asset('js/pagezo.js')); ?>" defer nonce="<?php echo e($cspNonce ?? ''); ?>"></script>
</body>
</html>
<?php /**PATH C:\Users\Admin\Desktop\pagezo\resources\views/layouts/admin-auth.blade.php ENDPATH**/ ?>