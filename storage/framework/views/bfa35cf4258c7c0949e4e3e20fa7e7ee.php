<?php $__env->startSection('title', 'Customers'); ?>
<?php $__env->startSection('content'); ?>
<div class="page-head"><div><h1>Customers</h1><p class="muted"><?php echo e(number_format($users->total())); ?> total</p></div></div>
<form class="row g12 wrap mb24" method="GET">
  <input class="input" style="max-width:320px" type="search" name="q" value="<?php echo e($q); ?>" placeholder="Search name or email" aria-label="Search">
  <select class="select" style="max-width:180px" name="status" aria-label="Status"><option value="">Any status</option><option value="active" <?php if($status === 'active'): echo 'selected'; endif; ?>>Active</option><option value="suspended" <?php if($status === 'suspended'): echo 'selected'; endif; ?>>Suspended</option></select>
  <select class="select" style="max-width:200px" name="verified" aria-label="Email"><option value="">Any email state</option><option value="yes" <?php if($verified === 'yes'): echo 'selected'; endif; ?>>Verified</option><option value="no" <?php if($verified === 'no'): echo 'selected'; endif; ?>>Not verified</option></select>
  <button class="btn btn--dark" type="submit">Filter</button>
</form>
<div class="table-wrap"><table class="table table--stack">
  <thead><tr><th>Name</th><th>Email</th><th>Status</th><th>Joined</th><th></th></tr></thead>
  <tbody>
  <?php $__empty_1 = true; $__currentLoopData = $users; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $u): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
    <tr><td data-label="Name"><a class="row-link" href="<?php echo e(route('admin.customers.show', $u, false)); ?>"><?php echo e($u->name); ?></a></td>
      <td data-label="Email"><?php echo e($u->email); ?> <?php if (! ($u->email_verified_at)): ?><span class="badge badge--warn">Unverified</span><?php endif; ?></td>
      <td data-label="Status"><span class="badge <?php echo e($u->status === 'active' ? 'badge--ok' : 'badge--bad'); ?>"><?php echo e(ucfirst($u->status)); ?></span></td>
      <td data-label="Joined"><?php echo e($u->created_at->format('j M Y')); ?></td>
      <td><a class="btn btn--ghost btn--sm" href="<?php echo e(route('admin.customers.show', $u, false)); ?>">View</a></td></tr>
  <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
    <tr><td colspan="5"><?php if (isset($component)) { $__componentOriginal4f22a152e0729cd34293e65bd200d933 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal4f22a152e0729cd34293e65bd200d933 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.empty','data' => ['icon' => 'users','title' => 'No customers found']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('empty'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['icon' => 'users','title' => 'No customers found']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal4f22a152e0729cd34293e65bd200d933)): ?>
<?php $attributes = $__attributesOriginal4f22a152e0729cd34293e65bd200d933; ?>
<?php unset($__attributesOriginal4f22a152e0729cd34293e65bd200d933); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal4f22a152e0729cd34293e65bd200d933)): ?>
<?php $component = $__componentOriginal4f22a152e0729cd34293e65bd200d933; ?>
<?php unset($__componentOriginal4f22a152e0729cd34293e65bd200d933); ?>
<?php endif; ?></td></tr>
  <?php endif; ?>
  </tbody></table></div>
<?php echo e($users->links()); ?>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Admin\Desktop\pagezo\resources\views/admin/customers/index.blade.php ENDPATH**/ ?>