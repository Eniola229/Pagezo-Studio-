<?php $__env->startSection('title', 'Webhooks'); ?>
<?php $__env->startSection('content'); ?>
<div class="page-head"><div><h1>Webhooks</h1><p class="muted">Every event Bachs sent us. Failed ones retry by themselves; you can also retry by hand.</p></div></div>
<form class="row g12 mb24" method="GET"><select class="select" style="max-width:200px" name="status" aria-label="Status"><option value="">Any status</option><?php $__currentLoopData = ['received','processed','failed','ignored']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $s): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option <?php if($status===$s): echo 'selected'; endif; ?>><?php echo e($s); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></select><button class="btn btn--dark" type="submit">Filter</button></form>
<div class="table-wrap"><table class="table table--stack"><thead><tr><th>Received</th><th>Type</th><th>Event ID</th><th>Status</th><th>Tries</th><th>Error</th><th></th></tr></thead><tbody>
<?php $__empty_1 = true; $__currentLoopData = $rows; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $w): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?><tr><td data-label="Received"><?php echo e($w->created_at->format('j M H:i:s')); ?></td><td data-label="Type"><?php echo e($w->type); ?></td><td data-label="Event ID"><?php echo e($w->event_id); ?></td>
  <td data-label="Status"><span class="badge <?php echo e($w->status==='processed' ? 'badge--ok' : ($w->status==='failed' ? 'badge--bad' : '')); ?>"><?php echo e($w->status); ?></span></td><td data-label="Tries"><?php echo e($w->attempts); ?></td><td data-label="Error"><?php echo e(\Illuminate\Support\Str::limit($w->error, 80)); ?></td>
  <td><?php if(in_array($w->status, ['failed','received'])): ?><form method="POST" action="<?php echo e(route('admin.webhooks.retry', $w, false)); ?>"><?php echo csrf_field(); ?><button class="btn btn--outline btn--sm" type="submit">Retry</button></form><?php endif; ?></td></tr>
<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><tr><td colspan="7"><?php if (isset($component)) { $__componentOriginal4f22a152e0729cd34293e65bd200d933 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal4f22a152e0729cd34293e65bd200d933 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.empty','data' => ['icon' => 'zap','title' => 'No webhooks yet']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('empty'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['icon' => 'zap','title' => 'No webhooks yet']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal4f22a152e0729cd34293e65bd200d933)): ?>
<?php $attributes = $__attributesOriginal4f22a152e0729cd34293e65bd200d933; ?>
<?php unset($__attributesOriginal4f22a152e0729cd34293e65bd200d933); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal4f22a152e0729cd34293e65bd200d933)): ?>
<?php $component = $__componentOriginal4f22a152e0729cd34293e65bd200d933; ?>
<?php unset($__componentOriginal4f22a152e0729cd34293e65bd200d933); ?>
<?php endif; ?></td></tr><?php endif; ?>
</tbody></table></div>
<?php echo e($rows->links()); ?>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Admin\Desktop\pagezo\resources\views/admin/webhooks/index.blade.php ENDPATH**/ ?>