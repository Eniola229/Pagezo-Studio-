<?php $__env->startSection('title', 'Branding'); ?>
<?php $__env->startSection('content'); ?>
<div class="page-head"><div><h1>Branding</h1><p class="muted">Your name, logos and favicon. Changes show on the whole site within a minute.</p></div></div>
<form method="POST" action="<?php echo e(route('admin.settings.branding.update', [], false)); ?>" class="stack g24 narrow">
  <?php echo csrf_field(); ?> <?php echo method_field('PUT'); ?>
  <div class="card"><h2 class="h3 mb16">Name</h2>
    <?php if (isset($component)) { $__componentOriginalae4c123bc9806121d87d234de2f27a3b = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalae4c123bc9806121d87d234de2f27a3b = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.field','data' => ['name' => 'site_name','label' => 'Site name','value' => $name,'required' => true]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('field'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'site_name','label' => 'Site name','value' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($name),'required' => true]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalae4c123bc9806121d87d234de2f27a3b)): ?>
<?php $attributes = $__attributesOriginalae4c123bc9806121d87d234de2f27a3b; ?>
<?php unset($__attributesOriginalae4c123bc9806121d87d234de2f27a3b); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalae4c123bc9806121d87d234de2f27a3b)): ?>
<?php $component = $__componentOriginalae4c123bc9806121d87d234de2f27a3b; ?>
<?php unset($__componentOriginalae4c123bc9806121d87d234de2f27a3b); ?>
<?php endif; ?>
    <?php if (isset($component)) { $__componentOriginalae4c123bc9806121d87d234de2f27a3b = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalae4c123bc9806121d87d234de2f27a3b = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.field','data' => ['name' => 'tagline','label' => 'Tagline','value' => $tagline]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('field'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'tagline','label' => 'Tagline','value' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($tagline)]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalae4c123bc9806121d87d234de2f27a3b)): ?>
<?php $attributes = $__attributesOriginalae4c123bc9806121d87d234de2f27a3b; ?>
<?php unset($__attributesOriginalae4c123bc9806121d87d234de2f27a3b); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalae4c123bc9806121d87d234de2f27a3b)): ?>
<?php $component = $__componentOriginalae4c123bc9806121d87d234de2f27a3b; ?>
<?php unset($__componentOriginalae4c123bc9806121d87d234de2f27a3b); ?>
<?php endif; ?></div>
  <?php $__currentLoopData = $files; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $f): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
    <div class="card"><h2 class="h3 mb8"><?php echo e($f['label']); ?></h2><p class="small muted mb16"><?php echo e($f['hint']); ?></p>
      <?php if($f['url']): ?><div class="mb16 row g16"><div style="padding:16px;border-radius:12px;background:<?php echo e(str_contains($key, 'dark') ? '#0B1120' : 'var(--surface)'); ?>"><img src="<?php echo e($f['url']); ?>" alt="" style="max-height:56px;width:auto"></div>
        <label class="check"><input type="checkbox" name="remove_<?php echo e($key); ?>" value="1"> <span>Remove this file</span></label></div><?php else: ?><p class="small muted mb16">Nothing uploaded yet. A letter mark is used instead.</p><?php endif; ?>
      <input type="hidden" name="<?php echo e($key); ?>_id" id="b_<?php echo e($key); ?>" value="">
      <?php if (isset($component)) { $__componentOriginal0131ea20770b880d2c73bd0b6a29847e = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal0131ea20770b880d2c73bd0b6a29847e = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.uploader','data' => ['endpoint' => $uploadEndpoint,'purpose' => 'branding','target' => '#b_'.$key,'accept' => 'image/png,image/svg+xml,image/jpeg,image/webp,image/x-icon,image/vnd.microsoft.icon','compact' => true,'label' => $f['url'] ? 'Replace' : 'Upload']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('uploader'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['endpoint' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($uploadEndpoint),'purpose' => 'branding','target' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute('#b_'.$key),'accept' => 'image/png,image/svg+xml,image/jpeg,image/webp,image/x-icon,image/vnd.microsoft.icon','compact' => true,'label' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($f['url'] ? 'Replace' : 'Upload')]); ?>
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
      <span class="hint">After the upload finishes, press Save changes below.</span></div>
  <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
  <div><button class="btn btn--primary" type="submit">Save changes</button></div>
</form>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Admin\Desktop\pagezo\resources\views/admin/settings/branding.blade.php ENDPATH**/ ?>