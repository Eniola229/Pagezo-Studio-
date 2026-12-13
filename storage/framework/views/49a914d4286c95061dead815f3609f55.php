<?php $__env->startSection('title', 'Setup'); ?>
<?php $__env->startSection('content'); ?>
<?php ($done = collect($items)->where('status', 'ok')->count()); ?>
<div class="page-head"><div><h1>Setup checklist</h1><p class="muted"><?php echo e($done); ?> of <?php echo e(count($items)); ?> items ready for launch.</p></div></div>
<div class="progress mb24"><span style="width:<?php echo e(count($items) ? round($done / count($items) * 100) : 0); ?>%"></span></div>
<div class="card">
  <?php $__currentLoopData = $items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
    <div class="check-item is-<?php echo e($i['status'] === 'ok' ? 'ok' : ($i['status'] === 'todo' ? 'bad' : 'warn')); ?>">
      <span class="check-item__status"><?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.icon','data' => ['name' => $i['status'] === 'ok' ? 'check' : 'alert-triangle','size' => 16]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($i['status'] === 'ok' ? 'check' : 'alert-triangle'),'size' => 16]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $attributes = $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $component = $__componentOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?></span>
      <div class="grow"><strong><?php echo e($i['label']); ?></strong><p class="small muted"><?php echo e($i['detail']); ?></p></div>
      <?php if($i['url'] && $i['status'] !== 'ok'): ?><a class="btn btn--sm btn--outline" href="<?php echo e($i['url']); ?>">Fix</a><?php endif; ?>
    </div>
  <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Admin\Desktop\pagezo\resources\views/admin/setup.blade.php ENDPATH**/ ?>