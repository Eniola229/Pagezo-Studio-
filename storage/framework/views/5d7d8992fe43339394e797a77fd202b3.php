<?php $__env->startSection('title', $def['title']); ?>
<?php $__env->startSection('content'); ?>
<div class="page-head"><div><h1><?php echo e($def['title']); ?></h1><p class="muted"><?php echo e($def['description'] ?? ''); ?></p></div>
  <a class="btn btn--primary" href="<?php echo e(route("admin.content.$resource.create", [], false)); ?>"><?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.icon','data' => ['name' => 'plus','size' => 18]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'plus','size' => 18]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $attributes = $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $component = $__componentOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?> Add <?php echo e($def['singular']); ?></a></div>
<form class="row g12 mb24" method="GET"><input class="input" style="max-width:320px" type="search" name="q" value="<?php echo e($q); ?>" placeholder="Search" aria-label="Search"><button class="btn btn--dark" type="submit">Search</button></form>
<div class="table-wrap"><table class="table table--stack">
  <thead><tr><?php $__currentLoopData = $def['columns']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $col => $c): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><th><?php echo e(is_array($c) ? $c['label'] : $c); ?></th><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><th></th></tr></thead><tbody>
  <?php $__empty_1 = true; $__currentLoopData = $rows; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $row): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
    <tr>
      <?php $__currentLoopData = $def['columns']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $col => $c): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <?php ($label = is_array($c) ? $c['label'] : $c); ?>
        <?php ($val = $row->getAttribute($col)); ?>
        <td data-label="<?php echo e($label); ?>">
          <?php if(is_array($c) && ($c['type'] ?? null) === 'bool'): ?><span class="badge <?php echo e($val ? 'badge--ok' : ''); ?>"><?php echo e($val ? ($c['true'] ?? 'Yes') : ($c['false'] ?? 'No')); ?></span>
          <?php elseif($loop->first): ?><a class="row-link" href="<?php echo e(route("admin.content.$resource.edit", ['id' => $row->getKey()], false)); ?>"><?php echo e(\Illuminate\Support\Str::limit((string) $val, 70)); ?></a>
          <?php else: ?><?php echo e(\Illuminate\Support\Str::limit((string) $val, 70)); ?><?php endif; ?>
        </td>
      <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
      <td><div class="row g8"><a class="btn btn--sm btn--outline" href="<?php echo e(route("admin.content.$resource.edit", ['id' => $row->getKey()], false)); ?>">Edit</a>
        <form method="POST" action="<?php echo e(route("admin.content.$resource.destroy", ['id' => $row->getKey()], false)); ?>" data-confirm="Delete this <?php echo e($def['singular']); ?>?"><?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?><button class="btn btn--sm btn--ghost" type="submit" aria-label="Delete"><?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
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
<?php endif; ?></button></form></div></td>
    </tr>
  <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><tr><td colspan="<?php echo e(count($def['columns']) + 1); ?>"><?php if (isset($component)) { $__componentOriginal4f22a152e0729cd34293e65bd200d933 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal4f22a152e0729cd34293e65bd200d933 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.empty','data' => ['icon' => 'folder-open','title' => 'Nothing here yet']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('empty'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['icon' => 'folder-open','title' => 'Nothing here yet']); ?>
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

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Admin\Desktop\pagezo\resources\views/admin/content/index.blade.php ENDPATH**/ ?>