<?php $__env->startSection('title', 'Reports'); ?>
<?php $__env->startSection('content'); ?>
<div class="page-head"><div><h1>Reports</h1><p class="muted">A first version: revenue, subscriptions, sign-ups and credits. Amounts are in USD.</p></div>
  <form method="GET"><select class="select" name="days" aria-label="Period"><?php $__currentLoopData = [7,30,90,365]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $d): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($d); ?>" <?php if($days===$d): echo 'selected'; endif; ?>>Last <?php echo e($d); ?> days</option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></select> <button class="btn btn--dark btn--sm" type="submit">Show</button></form></div>
<div class="stats">
  <div class="stat"><span class="muted small">Revenue</span><strong class="h2">$<?php echo e(number_format($revenue / 100, 2)); ?></strong></div>
  <div class="stat"><span class="muted small">New customers</span><strong class="h2"><?php echo e(number_format($newUsers)); ?></strong><span class="small muted"><?php echo e($verified); ?> verified</span></div>
  <div class="stat"><span class="muted small">Credits sold</span><strong class="h2"><?php echo e(number_format($creditsSold)); ?></strong></div>
  <div class="stat"><span class="muted small">Credits used</span><strong class="h2"><?php echo e(number_format($creditsSpent)); ?></strong></div>
  <div class="stat"><span class="muted small">Refunds</span><strong class="h2"><?php echo e($refunds); ?></strong></div>
  <div class="stat"><span class="muted small">Failed payments</span><strong class="h2"><?php echo e($failed); ?></strong></div>
</div>
<div class="grid cols-2 mt24">
  <div class="card"><h2 class="h3 mb16">Revenue by type</h2><?php $__empty_1 = true; $__currentLoopData = $byKind; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $k): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?><div class="row between small"><span><?php echo e($k->kind === 'plan' ? 'Subscriptions' : 'Credit packs'); ?> (<?php echo e($k->n); ?>)</span><strong>$<?php echo e(number_format($k->usd / 100, 2)); ?></strong></div><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><p class="muted">No payments in this period.</p><?php endif; ?></div>
  <div class="card"><h2 class="h3 mb16">Subscriptions now</h2><?php $__empty_1 = true; $__currentLoopData = $subs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $status => $n): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?><div class="row between small"><span><?php echo e(str_replace('_',' ',$status)); ?></span><strong><?php echo e($n); ?></strong></div><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><p class="muted">No subscriptions yet.</p><?php endif; ?></div>
</div>
<div class="card mt24"><h2 class="h3 mb16">Revenue per day</h2>
<?php $__empty_1 = true; $__currentLoopData = $byDay; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $d): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?><div class="row between small"><span><?php echo e($d->d); ?></span><strong>$<?php echo e(number_format($d->usd / 100, 2)); ?></strong></div><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><p class="muted">Nothing yet.</p><?php endif; ?></div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Admin\Desktop\pagezo\resources\views/admin/reports/index.blade.php ENDPATH**/ ?>