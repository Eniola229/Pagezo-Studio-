<?php $__env->startSection('title', ($model->exists ? 'Edit ' : 'Add ').$def['singular']); ?>
<?php $__env->startSection('content'); ?>
<div class="page-head"><div><a class="small muted" href="<?php echo e(route("admin.content.$resource.index", [], false)); ?>"><?php echo e($def['title']); ?></a><h1><?php echo e($model->exists ? 'Edit '.$def['singular'] : 'Add '.$def['singular']); ?></h1></div></div>
<form class="card narrow" method="POST" action="<?php echo e($model->exists ? route("admin.content.$resource.update", ['id' => $model->getKey()], false) : route("admin.content.$resource.store", [], false)); ?>">
  <?php echo csrf_field(); ?> <?php if($model->exists): ?> <?php echo method_field('PUT'); ?> <?php endif; ?>
  <?php $__currentLoopData = $def['fields']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $name => $f): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
    <?php ($id = 'f_'.$name); ?>
    <?php ($val = old($name, $model->exists ? $model->getAttribute($name) : ($f['default'] ?? null))); ?>
    <?php switch($f['type']):
      case ('text'): ?><?php case ('number'): ?>
        <?php if (isset($component)) { $__componentOriginalae4c123bc9806121d87d234de2f27a3b = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalae4c123bc9806121d87d234de2f27a3b = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.field','data' => ['name' => $name,'type' => $f['type'] === 'number' ? 'number' : 'text','label' => $f['label'],'value' => $val,'hint' => $f['hint'] ?? null]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('field'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($name),'type' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($f['type'] === 'number' ? 'number' : 'text'),'label' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($f['label']),'value' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($val),'hint' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($f['hint'] ?? null)]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalae4c123bc9806121d87d234de2f27a3b)): ?>
<?php $attributes = $__attributesOriginalae4c123bc9806121d87d234de2f27a3b; ?>
<?php unset($__attributesOriginalae4c123bc9806121d87d234de2f27a3b); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalae4c123bc9806121d87d234de2f27a3b)): ?>
<?php $component = $__componentOriginalae4c123bc9806121d87d234de2f27a3b; ?>
<?php unset($__componentOriginalae4c123bc9806121d87d234de2f27a3b); ?>
<?php endif; ?><?php break; ?>
      <?php case ('textarea'): ?><?php case ('markdown'): ?>
        <?php if (isset($component)) { $__componentOriginalae4c123bc9806121d87d234de2f27a3b = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalae4c123bc9806121d87d234de2f27a3b = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.field','data' => ['name' => $name,'type' => 'textarea','label' => $f['label'],'value' => $val,'hint' => $f['hint'] ?? null,'rows' => ''.e($f['type'] === 'markdown' ? 12 : 4).'']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('field'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($name),'type' => 'textarea','label' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($f['label']),'value' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($val),'hint' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($f['hint'] ?? null),'rows' => ''.e($f['type'] === 'markdown' ? 12 : 4).'']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalae4c123bc9806121d87d234de2f27a3b)): ?>
<?php $attributes = $__attributesOriginalae4c123bc9806121d87d234de2f27a3b; ?>
<?php unset($__attributesOriginalae4c123bc9806121d87d234de2f27a3b); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalae4c123bc9806121d87d234de2f27a3b)): ?>
<?php $component = $__componentOriginalae4c123bc9806121d87d234de2f27a3b; ?>
<?php unset($__componentOriginalae4c123bc9806121d87d234de2f27a3b); ?>
<?php endif; ?><?php break; ?>
      <?php case ('select'): ?>
        <div class="field"><label class="label" for="<?php echo e($id); ?>"><?php echo e($f['label']); ?></label>
          <select class="select" id="<?php echo e($id); ?>" name="<?php echo e($name); ?>">
            <?php $__currentLoopData = ($f['options'] ?? ($options[$name] ?? [])); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $k => $l): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($k); ?>" <?php if((string) $val === (string) $k): echo 'selected'; endif; ?>><?php echo e($l); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
          </select><?php $__errorArgs = [$name];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><span class="error"><?php echo e($message); ?></span><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?></div><?php break; ?>
      <?php case ('toggle'): ?>
        <div class="field"><label class="check"><input type="checkbox" name="<?php echo e($name); ?>" value="1" <?php if((bool) $val): echo 'checked'; endif; ?>> <span><?php echo e($f['label']); ?></span></label></div><?php break; ?>
      <?php case ('icon'): ?>
        <div class="field"><label class="label" for="<?php echo e($id); ?>"><?php echo e($f['label']); ?></label>
          <select class="select" id="<?php echo e($id); ?>" name="<?php echo e($name); ?>"><?php $__currentLoopData = $icons; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $ic): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($ic); ?>" <?php if($val === $ic): echo 'selected'; endif; ?>><?php echo e($ic); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></select>
          <?php if($val): ?><span class="hint row g8 mt8"><?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.icon','data' => ['name' => $val,'size' => 18]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($val),'size' => 18]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $attributes = $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $component = $__componentOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?> Current icon</span><?php endif; ?>
          <?php $__errorArgs = [$name];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><span class="error"><?php echo e($message); ?></span><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?></div><?php break; ?>
      <?php case ('media'): ?>
        <?php ($slot = $slotRows[$name] ?? null); ?>
        <div class="field"><span class="label"><?php echo e($f['label']); ?></span>
          <?php if($model->exists): ?>
            <?php if($slot?->file): ?><div class="slot__preview mb8" style="max-width:280px"><?php if($slot->file->kind === 'video'): ?><video src="<?php echo e($slot->file->url()); ?>" controls muted></video><?php else: ?><img src="<?php echo e($slot->file->url()); ?>" alt=""><?php endif; ?></div><?php endif; ?>
            <input type="hidden" name="<?php echo e($name); ?>_id" id="mid_<?php echo e($name); ?>" value="">
            <?php if (isset($component)) { $__componentOriginal0131ea20770b880d2c73bd0b6a29847e = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal0131ea20770b880d2c73bd0b6a29847e = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.uploader','data' => ['endpoint' => $uploadEndpoint,'purpose' => 'site','target' => '#mid_'.$name,'accept' => ($f['kind'] ?? 'image') === 'video' ? 'video/mp4,video/webm,image/*' : 'image/*','compact' => true,'label' => 'Upload or replace']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('uploader'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['endpoint' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($uploadEndpoint),'purpose' => 'site','target' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute('#mid_'.$name),'accept' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(($f['kind'] ?? 'image') === 'video' ? 'video/mp4,video/webm,image/*' : 'image/*'),'compact' => true,'label' => 'Upload or replace']); ?>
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
            <span class="hint">After the upload finishes, press Save. This is also listed under Site media.</span>
          <?php else: ?><span class="hint">Save first, then upload the file.</span><?php endif; ?>
        </div><?php break; ?>
    <?php endswitch; ?>
  <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
  <div class="row g12"><button class="btn btn--primary" type="submit">Save</button><a class="btn btn--ghost" href="<?php echo e(route("admin.content.$resource.index", [], false)); ?>">Cancel</a></div>
</form>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Admin\Desktop\pagezo\resources\views/admin/content/form.blade.php ENDPATH**/ ?>