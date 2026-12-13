<?php $__env->startSection('title', 'Audit log'); ?>
<?php $__env->startSection('content'); ?>
<div class="page-head"><div><h1>Audit log</h1><p class="muted">Every sensitive action: who did it, when, and from where.</p></div></div>
<form class="row g12 wrap mb24" method="GET">
  <input class="input" style="max-width:280px" type="search" name="q" value="<?php echo e($q); ?>" placeholder="Search action or person" aria-label="Search">
  <select class="select" style="max-width:160px" name="actor" aria-label="Actor"><option value="">Anyone</option><?php $__currentLoopData = ['admin', 'user', 'system']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $a): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($a); ?>" <?php if($actor === $a): echo 'selected'; endif; ?>><?php echo e(ucfirst($a)); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></select>
  <input class="input" style="max-width:170px" type="date" name="from" value="<?php echo e($from); ?>" aria-label="From"><input class="input" style="max-width:170px" type="date" name="to" value="<?php echo e($to); ?>" aria-label="To">
  <button class="btn btn--dark" type="submit">Filter</button>
</form>
<div class="table-wrap"><table class="table table--stack"><thead><tr><th>When</th><th>Who</th><th>Action</th><th>Subject</th><th>IP</th></tr></thead><tbody>
  <?php $__empty_1 = true; $__currentLoopData = $logs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $l): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
    <tr><td data-label="When" class="nowrap"><?php echo e($l->created_at->format('j M Y, H:i')); ?></td><td data-label="Who"><?php echo e($l->actor_label); ?></td><td data-label="Action"><span class="mono"><?php echo e($l->action); ?></span></td>
      <td data-label="Subject"><?php echo e($l->subject_type ? class_basename($l->subject_type) : '-'); ?></td><td data-label="IP" class="mono"><?php echo e($l->ip); ?></td></tr>
  <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><tr><td colspan="5"><?php if (isset($component)) { $__componentOriginal4f22a152e0729cd34293e65bd200d933 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal4f22a152e0729cd34293e65bd200d933 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.empty','data' => ['icon' => 'clipboard-list','title' => 'No entries']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('empty'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['icon' => 'clipboard-list','title' => 'No entries']); ?>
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
<?php echo e($logs->links()); ?>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Admin\Desktop\pagezo\resources\views/admin/audit/index.blade.php ENDPATH**/ ?>