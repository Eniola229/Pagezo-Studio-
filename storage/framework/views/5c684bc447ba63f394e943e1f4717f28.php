<?php $__env->startSection('title', __('Preferences')); ?>
<?php $__env->startSection('content'); ?>
<div class="page-head"><h1><?php echo e(__('Settings')); ?></h1></div>
<div class="subnav-layout"><?php echo $__env->make('app.settings._nav', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
  <form class="card narrow" method="POST" action="<?php echo e(route('app.settings.preferences.update', [], false)); ?>" novalidate>
    <?php echo csrf_field(); ?> <?php echo method_field('PUT'); ?>
    <h2 class="h3 mb16"><?php echo e(__('Preferences')); ?></h2>
    <div class="field"><label class="label" for="locale"><?php echo e(__('Language')); ?></label>
      <select class="select" id="locale" name="locale"><?php $__currentLoopData = $pz['languages']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $code => $l): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($code); ?>" <?php if(old('locale', $user->locale ?? $pz['locale']) === $code): echo 'selected'; endif; ?>><?php echo e($l['native']); ?> (<?php echo e($l['name']); ?>)</option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></select></div>
    <div class="field"><label class="label" for="display_currency"><?php echo e(__('Currency')); ?></label>
      <select class="select" id="display_currency" name="display_currency"><?php $__currentLoopData = $pz['currencies']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $code => $c): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($code); ?>" <?php if(old('display_currency', $user->display_currency ?? $pz['currency']) === $code): echo 'selected'; endif; ?>><?php echo e($code); ?> - <?php echo e($c['name']); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></select></div>
    <div class="field"><label class="label" for="theme"><?php echo e(__('Appearance')); ?></label>
      <select class="select" id="theme" name="theme"><?php $__currentLoopData = ['system' => __('System'), 'light' => __('Light'), 'dark' => __('Dark')]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $v => $l): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($v); ?>" <?php if(old('theme', $user->theme ?? $pz['theme']) === $v): echo 'selected'; endif; ?>><?php echo e($l); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></select></div>
    <?php if (isset($component)) { $__componentOriginalae4c123bc9806121d87d234de2f27a3b = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalae4c123bc9806121d87d234de2f27a3b = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.field','data' => ['name' => 'country','label' => __('Country code'),'value' => $user->country,'maxlength' => '2','hint' => __('Two letters, for example NG. Used to pick your currency.')]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('field'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'country','label' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(__('Country code')),'value' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($user->country),'maxlength' => '2','hint' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(__('Two letters, for example NG. Used to pick your currency.'))]); ?>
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
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.field','data' => ['name' => 'timezone','label' => __('Time zone'),'value' => $user->timezone,'placeholder' => 'Africa/Lagos']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('field'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'timezone','label' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(__('Time zone')),'value' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($user->timezone),'placeholder' => 'Africa/Lagos']); ?>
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
    <div class="field"><label class="check"><input type="checkbox" name="marketing_opt_in" value="1" <?php if(old('marketing_opt_in', $user->marketing_opt_in)): echo 'checked'; endif; ?>> <span><?php echo e(__('Send me product tips and offers.')); ?></span></label></div>
    <button class="btn btn--primary" type="submit" data-loading><?php echo e(__('Save preferences')); ?></button>
  </form>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Admin\Desktop\pagezo\resources\views/app/settings/preferences.blade.php ENDPATH**/ ?>