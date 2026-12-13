<?php $__env->startSection('title', __('Library')); ?>
<?php $__env->startSection('content'); ?>
<div class="page-head"><div><h1><?php echo e(__('Library')); ?></h1><p class="muted"><?php echo e(number_format($used / 1048576, 1)); ?> MB / <?php echo e(number_format($quota / 1048576)); ?> MB <?php echo e(__('used')); ?></p></div>
  <div class="seg" role="group">
    <a href="<?php echo e(route('app.library.index', [], false)); ?>" class="<?php echo e(! $kind ? 'is-active' : ''); ?>"><?php echo e(__('All')); ?></a>
    <a href="<?php echo e(route('app.library.index', ['kind' => 'image'], false)); ?>" class="<?php echo e($kind === 'image' ? 'is-active' : ''); ?>"><?php echo e(__('Images')); ?></a>
    <a href="<?php echo e(route('app.library.index', ['kind' => 'video'], false)); ?>" class="<?php echo e($kind === 'video' ? 'is-active' : ''); ?>"><?php echo e(__('Videos')); ?></a>
    <a href="<?php echo e(route('app.library.index', ['kind' => 'audio'], false)); ?>" class="<?php echo e($kind === 'audio' ? 'is-active' : ''); ?>"><?php echo e(__('Audio')); ?></a>
  </div></div>
<?php if (isset($component)) { $__componentOriginal0131ea20770b880d2c73bd0b6a29847e = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal0131ea20770b880d2c73bd0b6a29847e = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.uploader','data' => ['endpoint' => '/uploads','purpose' => 'library','multiple' => true,'maxMb' => $maxMb,'accept' => 'image/*,video/*,audio/*']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('uploader'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['endpoint' => '/uploads','purpose' => 'library','multiple' => true,'max-mb' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($maxMb),'accept' => 'image/*,video/*,audio/*']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal0131ea20770b880d2c73bd0b6a29847e)): ?>
<?php $attributes = $__attributesOriginal0131ea20770b880d2c73bd0b6a29847e; ?>
<?php unset($__attributesOriginal0131ea20770b880d2c73bd0b6a29847e); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal0131ea20770b880d2c73bd0b6a29847e)): ?>
<?php $component = $__componentOriginal0131ea20770b880d2c73bd0b6a29847e; ?>
<?php unset($__componentOriginal0131ea20770b880d2c73bd0b6a29847e); ?>
<?php endif; ?>
<div class="mt32">
<?php if($files->isEmpty()): ?>
  <div class="card"><?php if (isset($component)) { $__componentOriginal4f22a152e0729cd34293e65bd200d933 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal4f22a152e0729cd34293e65bd200d933 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.empty','data' => ['icon' => 'folder-open','title' => __('Your library is empty'),'text' => __('Files you upload will appear here.')]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('empty'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['icon' => 'folder-open','title' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(__('Your library is empty')),'text' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(__('Files you upload will appear here.'))]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal4f22a152e0729cd34293e65bd200d933)): ?>
<?php $attributes = $__attributesOriginal4f22a152e0729cd34293e65bd200d933; ?>
<?php unset($__attributesOriginal4f22a152e0729cd34293e65bd200d933); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal4f22a152e0729cd34293e65bd200d933)): ?>
<?php $component = $__componentOriginal4f22a152e0729cd34293e65bd200d933; ?>
<?php unset($__componentOriginal4f22a152e0729cd34293e65bd200d933); ?>
<?php endif; ?></div>
<?php else: ?>
  <div class="media-grid">
    <?php $__currentLoopData = $files; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $f): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
      <div class="media-card">
        <div class="media-card__thumb">
          <?php if($f->kind === 'image'): ?><img src="<?php echo e($f->url()); ?>" alt="" loading="lazy">
          <?php elseif($f->kind === 'video'): ?><video src="<?php echo e($f->url()); ?>" preload="metadata" muted></video>
          <?php else: ?><?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.icon','data' => ['name' => 'headphones','size' => 36]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'headphones','size' => 36]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $attributes = $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $component = $__componentOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?><?php endif; ?>
        </div>
        <div class="media-card__meta">
          <strong title="<?php echo e($f->original_name); ?>"><?php echo e($f->original_name); ?></strong>
          <div class="row between"><span class="muted"><?php echo e(number_format($f->size / 1048576, 1)); ?> MB</span>
            <form method="POST" action="<?php echo e(route('app.library.destroy', $f, false)); ?>" data-confirm="<?php echo e(__('Delete this file for good?')); ?>"><?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?><button class="btn btn--ghost btn--icon btn--sm" type="submit" aria-label="<?php echo e(__('Delete')); ?>"><?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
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
<?php endif; ?></button></form></div>
        </div>
      </div>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
  </div>
  <?php echo e($files->links()); ?>

<?php endif; ?>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Admin\Desktop\pagezo\resources\views/app/library.blade.php ENDPATH**/ ?>