<?php $__env->startSection('title', 'Site media'); ?>
<?php $__env->startSection('content'); ?>
<div class="page-head"><div><h1>Site media</h1>
  <p class="muted">Every image and video on the public website lives here. Upload a file to any slot and it goes live straight away. <?php echo e($filled); ?> of <?php echo e($total); ?> slots have media.</p></div></div>
<div class="progress mb24"><span style="width:<?php echo e($total ? round($filled / $total * 100) : 0); ?>%"></span></div>

<form class="row g12 wrap mb32" method="GET">
  <input class="input" style="max-width:280px" type="search" name="q" value="<?php echo e($filters['q']); ?>" placeholder="Search slots" aria-label="Search slots">
  <select class="select" style="max-width:200px" name="group" aria-label="Page"><option value="">All pages</option><?php $__currentLoopData = $groups; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $g): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($g); ?>" <?php if($filters['group'] === $g): echo 'selected'; endif; ?>><?php echo e($g); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></select>
  <select class="select" style="max-width:150px" name="kind" aria-label="Type"><option value="">Images and videos</option><option value="image" <?php if($filters['kind'] === 'image'): echo 'selected'; endif; ?>>Images</option><option value="video" <?php if($filters['kind'] === 'video'): echo 'selected'; endif; ?>>Videos</option></select>
  <label class="check"><input type="checkbox" name="empty" value="1" <?php if($filters['emptyOnly']): echo 'checked'; endif; ?>> <span>Empty only</span></label>
  <button class="btn btn--dark" type="submit">Filter</button>
</form>

<?php $__empty_1 = true; $__currentLoopData = $grouped; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $group => $slots): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
  <h2 class="h3 mb16 mt32"><?php echo e($group); ?></h2>
  <div class="stack g16">
  <?php $__currentLoopData = $slots; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $s): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
    <?php ($url = $s->file?->url() ?: $s->fallback_url); ?>
    <form class="slot" id="slot-<?php echo e($s->getKey()); ?>" method="POST" action="<?php echo e(route('admin.site-media.update', $s, false)); ?>" data-autosubmit>
      <?php echo csrf_field(); ?> <?php echo method_field('PUT'); ?>
      <input type="hidden" name="media_file_id" id="file-<?php echo e($s->getKey()); ?>" value="">
      <input type="hidden" name="poster_media_file_id" id="poster-<?php echo e($s->getKey()); ?>" value="">
      <div>
        <div class="slot__preview" <?php if($s->aspect): ?> style="aspect-ratio:<?php echo e($s->aspect); ?>" <?php endif; ?>>
          <?php if($url && ($s->file?->kind === 'video')): ?><video src="<?php echo e($url); ?>" <?php if($s->poster): ?> poster="<?php echo e($s->poster->url()); ?>" <?php endif; ?> controls muted preload="metadata"></video>
          <?php elseif($url): ?><img src="<?php echo e($url); ?>" alt="">
          <?php else: ?><div class="media-ph"><?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.icon','data' => ['name' => $s->kind === 'video' ? 'video' : 'image','size' => 32]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($s->kind === 'video' ? 'video' : 'image'),'size' => 32]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $attributes = $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $component = $__componentOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?></div><?php endif; ?>
        </div>
        <div class="mt8"><?php if($url): ?><span class="badge badge--ok">In use</span><?php else: ?><span class="badge badge--warn">Empty</span><?php endif; ?> <span class="badge"><?php echo e(ucfirst($s->kind)); ?></span> <?php if($s->aspect): ?><span class="badge"><?php echo e(str_replace('/', ':', $s->aspect)); ?></span><?php endif; ?></div>
      </div>
      <div class="stack g12">
        <div><strong><?php echo e($s->label); ?></strong><div class="small muted mono"><?php echo e($s->key); ?></div><?php if($s->hint): ?><p class="small muted mt8"><?php echo e($s->hint); ?></p><?php endif; ?></div>
        <?php if (isset($component)) { $__componentOriginal0131ea20770b880d2c73bd0b6a29847e = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal0131ea20770b880d2c73bd0b6a29847e = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.uploader','data' => ['endpoint' => $uploadEndpoint,'purpose' => 'site','target' => '#file-'.$s->getKey(),'accept' => $s->kind === 'video' ? 'video/mp4,video/webm,image/*' : 'image/*','compact' => true,'label' => $url ? 'Replace '.($s->kind === 'video' ? 'video' : 'image') : 'Upload '.($s->kind === 'video' ? 'a video' : 'an image')]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('uploader'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['endpoint' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($uploadEndpoint),'purpose' => 'site','target' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute('#file-'.$s->getKey()),'accept' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($s->kind === 'video' ? 'video/mp4,video/webm,image/*' : 'image/*'),'compact' => true,'label' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($url ? 'Replace '.($s->kind === 'video' ? 'video' : 'image') : 'Upload '.($s->kind === 'video' ? 'a video' : 'an image'))]); ?>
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
        <?php if($s->kind === 'video'): ?>
          <details <?php if($s->poster): ?> open <?php endif; ?>><summary class="small strong" style="cursor:pointer">Poster image (shown before the video plays)</summary>
            <div class="mt8"><?php if (isset($component)) { $__componentOriginal0131ea20770b880d2c73bd0b6a29847e = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal0131ea20770b880d2c73bd0b6a29847e = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.uploader','data' => ['endpoint' => $uploadEndpoint,'purpose' => 'site','target' => '#poster-'.$s->getKey(),'accept' => 'image/*','compact' => true,'label' => 'Upload poster']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('uploader'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['endpoint' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($uploadEndpoint),'purpose' => 'site','target' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute('#poster-'.$s->getKey()),'accept' => 'image/*','compact' => true,'label' => 'Upload poster']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal0131ea20770b880d2c73bd0b6a29847e)): ?>
<?php $attributes = $__attributesOriginal0131ea20770b880d2c73bd0b6a29847e; ?>
<?php unset($__attributesOriginal0131ea20770b880d2c73bd0b6a29847e); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal0131ea20770b880d2c73bd0b6a29847e)): ?>
<?php $component = $__componentOriginal0131ea20770b880d2c73bd0b6a29847e; ?>
<?php unset($__componentOriginal0131ea20770b880d2c73bd0b6a29847e); ?>
<?php endif; ?></div></details>
        <?php endif; ?>
        <div class="grid cols-2">
          <div class="field" style="margin:0"><label class="label" for="alt-<?php echo e($s->getKey()); ?>">Alt text</label><input class="input" id="alt-<?php echo e($s->getKey()); ?>" name="alt" value="<?php echo e($s->alt); ?>" maxlength="255" placeholder="Describe what is shown"></div>
          <div class="field" style="margin:0"><label class="label" for="fb-<?php echo e($s->getKey()); ?>">Or use a link</label><input class="input" id="fb-<?php echo e($s->getKey()); ?>" name="fallback_url" value="<?php echo e($s->fallback_url); ?>" maxlength="500" placeholder="https://..."></div>
        </div>
        <div class="row g8 wrap">
          <button class="btn btn--primary btn--sm" type="submit">Save</button>
          <?php if($url): ?><button class="btn btn--outline btn--sm" type="submit" form="clear-<?php echo e($s->getKey()); ?>" data-confirm-btn>Remove</button><?php endif; ?>
        </div>
      </div>
    </form>
    <?php if($url): ?><form id="clear-<?php echo e($s->getKey()); ?>" method="POST" action="<?php echo e(route('admin.site-media.clear', $s, false)); ?>" data-confirm="Remove this file and show the placeholder again?"><?php echo csrf_field(); ?></form><?php endif; ?>
  <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
  </div>
<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
  <div class="card"><?php if (isset($component)) { $__componentOriginal4f22a152e0729cd34293e65bd200d933 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal4f22a152e0729cd34293e65bd200d933 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.empty','data' => ['icon' => 'image','title' => 'No slots match','text' => 'Try clearing the filters.']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('empty'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['icon' => 'image','title' => 'No slots match','text' => 'Try clearing the filters.']); ?>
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
<?php endif; ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Admin\Desktop\pagezo\resources\views/admin/site-media/index.blade.php ENDPATH**/ ?>