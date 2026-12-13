<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames((['endpoint', 'purpose' => 'library', 'accept' => '', 'maxMb' => 0, 'multiple' => false, 'target' => null, 'label' => null, 'compact' => false]));

foreach ($attributes->all() as $__key => $__value) {
    if (in_array($__key, $__propNames)) {
        $$__key = $$__key ?? $__value;
    } else {
        $__newAttributes[$__key] = $__value;
    }
}

$attributes = new \Illuminate\View\ComponentAttributeBag($__newAttributes);

unset($__propNames);
unset($__newAttributes);

foreach (array_filter((['endpoint', 'purpose' => 'library', 'accept' => '', 'maxMb' => 0, 'multiple' => false, 'target' => null, 'label' => null, 'compact' => false]), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>
<div data-uploader data-endpoint="<?php echo e($endpoint); ?>" data-purpose="<?php echo e($purpose); ?>" data-accept="<?php echo e($accept); ?>" data-max-mb="<?php echo e($maxMb); ?>" <?php if($multiple): ?> data-multiple <?php endif; ?> <?php if($target): ?> data-target="<?php echo e($target); ?>" <?php endif; ?>>
  <label class="dropzone <?php echo e($compact ? 'dropzone--compact' : ''); ?>" tabindex="0">
    <?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.icon','data' => ['name' => 'upload','size' => 28]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'upload','size' => 28]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $attributes = $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $component = $__componentOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?>
    <strong><?php echo e($label ?? __('Drop files here or click to browse')); ?></strong>
    <?php if($maxMb): ?><span class="small muted"><?php echo e(__('Up to :mb MB each', ['mb' => $maxMb])); ?></span><?php endif; ?>
    <input type="file" class="sr-only" tabindex="-1">
  </label>
  <div class="upload-list" aria-live="polite"></div>
</div>
<?php /**PATH C:\Users\Admin\Desktop\pagezo\resources\views/components/uploader.blade.php ENDPATH**/ ?>