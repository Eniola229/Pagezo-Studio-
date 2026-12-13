
<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames((['key', 'icon' => 'image', 'ar' => null, 'alt' => null, 'eager' => false, 'autoplay' => true, 'play' => false]));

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

foreach (array_filter((['key', 'icon' => 'image', 'ar' => null, 'alt' => null, 'eager' => false, 'autoplay' => true, 'play' => false]), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>
<?php ($m = site_media($key)); ?>
<?php ($style = $ar ? '--ar:'.$ar : null); ?>
<?php if($m && $m['url'] && $m['kind'] === 'video'): ?>
  <video class="site-media <?php echo e($attributes->get('class')); ?>" <?php if($style): ?> style="<?php echo e($style); ?>" <?php endif; ?> src="<?php echo e($m['url']); ?>" <?php if($m['poster']): ?> poster="<?php echo e($m['poster']); ?>" <?php endif; ?> <?php if($autoplay): ?> autoplay muted loop <?php else: ?> controls <?php endif; ?> playsinline preload="<?php echo e($eager ? 'auto' : 'metadata'); ?>" aria-label="<?php echo e($alt ?? $m['alt']); ?>"></video>
<?php elseif($m && $m['url']): ?>
  <img class="site-media <?php echo e($attributes->get('class')); ?>" <?php if($style): ?> style="<?php echo e($style); ?>" <?php endif; ?> src="<?php echo e($m['url']); ?>" alt="<?php echo e($alt ?? $m['alt'] ?? ''); ?>" loading="<?php echo e($eager ? 'eager' : 'lazy'); ?>" decoding="async">
<?php else: ?>
  <div class="media-ph <?php echo e($attributes->get('class')); ?>" <?php if($style): ?> style="<?php echo e($style); ?>" <?php endif; ?> role="img" aria-label="<?php echo e($alt ?? ''); ?>" data-slot="<?php echo e($key); ?>"><?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.icon','data' => ['name' => $icon,'size' => 40]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($icon),'size' => 40]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $attributes = $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $component = $__componentOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?></div>
<?php endif; ?>
<?php /**PATH C:\Users\Admin\Desktop\pagezo\resources\views/components/site-media.blade.php ENDPATH**/ ?>