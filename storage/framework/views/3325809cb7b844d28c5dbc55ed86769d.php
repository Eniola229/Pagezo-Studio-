<?php $__env->startSection('title', 'Languages'); ?>
<?php $__env->startSection('content'); ?>
<div class="page-head"><div><h1>Languages</h1><p class="muted">These appear in the globe popup on the website and in the app. Text lives in <span class="mono">lang/CODE.json</span>.</p></div></div>
<?php if($missing): ?><div class="alert alert--warning"><?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.icon','data' => ['name' => 'alert-triangle']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'alert-triangle']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $attributes = $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $component = $__componentOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?><div>No translation file yet for: <?php echo e(implode(', ', $missing)); ?>. English shows until you add one.</div></div><?php endif; ?>
<div class="stack g12">
<?php $__currentLoopData = $languages; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $l): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
  <form class="card row g12 wrap" method="POST" action="<?php echo e(route('admin.languages.update', $l, false)); ?>"><?php echo csrf_field(); ?> <?php echo method_field('PUT'); ?>
    <input class="input" style="max-width:90px" value="<?php echo e($l->code); ?>" disabled aria-label="Code">
    <input class="input" style="max-width:180px" name="name" value="<?php echo e($l->name); ?>" required aria-label="Name">
    <input class="input" style="max-width:180px" name="native_name" value="<?php echo e($l->native_name); ?>" required aria-label="Native name">
    <select class="select" style="max-width:110px" name="direction" aria-label="Direction"><option value="ltr" <?php if($l->direction === 'ltr'): echo 'selected'; endif; ?>>LTR</option><option value="rtl" <?php if($l->direction === 'rtl'): echo 'selected'; endif; ?>>RTL</option></select>
    <input class="input" style="max-width:80px" type="number" name="sort" value="<?php echo e($l->sort); ?>" aria-label="Order">
    <label class="check"><input type="checkbox" name="active" value="1" <?php if($l->active): echo 'checked'; endif; ?>> <span>Active</span></label>
    <label class="check"><input type="checkbox" name="is_default" value="1" <?php if($l->is_default): echo 'checked'; endif; ?>> <span>Default</span></label>
    <button class="btn btn--sm btn--primary" type="submit">Save</button>
    <?php if (! ($l->is_default)): ?><button class="btn btn--sm btn--ghost" type="submit" form="del-<?php echo e($l->getKey()); ?>" aria-label="Delete"><?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.icon','data' => ['name' => 'trash','size' => 16]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'trash','size' => 16]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $attributes = $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $component = $__componentOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?></button><?php endif; ?>
  </form>
  <?php if (! ($l->is_default)): ?><form id="del-<?php echo e($l->getKey()); ?>" method="POST" action="<?php echo e(route('admin.languages.destroy', $l, false)); ?>" data-confirm="Remove <?php echo e($l->name); ?>?"><?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?></form><?php endif; ?>
<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
</div>
<form class="card mt32 row g12 wrap" method="POST" action="<?php echo e(route('admin.languages.store', [], false)); ?>"><?php echo csrf_field(); ?>
  <strong class="grow" style="flex-basis:100%">Add a language</strong>
  <input class="input" style="max-width:100px" name="code" placeholder="de" required aria-label="Code"><input class="input" style="max-width:180px" name="name" placeholder="German" required aria-label="Name"><input class="input" style="max-width:180px" name="native_name" placeholder="Deutsch" required aria-label="Native name">
  <select class="select" style="max-width:110px" name="direction" aria-label="Direction"><option value="ltr">LTR</option><option value="rtl">RTL</option></select>
  <button class="btn btn--primary" type="submit">Add</button>
</form>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Admin\Desktop\pagezo\resources\views/admin/languages/index.blade.php ENDPATH**/ ?>