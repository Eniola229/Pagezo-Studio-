<?php $__env->startSection('title', 'Legal documents'); ?>
<?php $__env->startSection('content'); ?>
<div class="page-head"><div><h1>Legal documents</h1><p class="muted">Publishing creates a new version and keeps the old ones. New sign-ups accept the version that is current.</p></div></div>
<div class="table-wrap"><table class="table table--stack"><thead><tr><th>Document</th><th>Version</th><th>Published</th><th></th></tr></thead><tbody>
  <?php $__currentLoopData = $docs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $d): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><tr><td data-label="Document"><a class="row-link" href="<?php echo e(route('admin.legal.edit', $d->slug, false)); ?>"><?php echo e($d->title); ?></a></td><td data-label="Version">v<?php echo e($d->version); ?> <span class="muted small">(<?php echo e($counts[$d->slug] ?? 1); ?> total)</span></td><td data-label="Published"><?php echo e($d->published_at?->format('j M Y')); ?></td><td><a class="btn btn--sm btn--outline" href="<?php echo e(route('admin.legal.edit', $d->slug, false)); ?>">Edit</a></td></tr><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
</tbody></table></div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Admin\Desktop\pagezo\resources\views/admin/legal/index.blade.php ENDPATH**/ ?>