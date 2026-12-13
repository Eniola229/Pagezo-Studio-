<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames((['href' => null, 'mode' => 'auto', 'class' => '']));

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

foreach (array_filter((['href' => null, 'mode' => 'auto', 'class' => '']), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>
<?php ($b = brand()->all()); ?>
<a href="<?php echo e($href ?? site_url('/')); ?>" class="brand <?php echo e($class); ?>" aria-label="<?php echo e($b['name']); ?>">
  <?php if($b['logo_light'] || $b['logo_dark']): ?>
    <?php if($b['logo_light']): ?><img src="<?php echo e($b['logo_light']); ?>" alt="<?php echo e($b['name']); ?>" class="logo-light" height="32"><?php endif; ?>
    <?php if($b['logo_dark'] || $b['logo_light']): ?><img src="<?php echo e($b['logo_dark'] ?: $b['logo_light']); ?>" alt="" class="logo-dark" height="32" aria-hidden="true"><?php endif; ?>
  <?php else: ?>
    <span class="brand__mark" aria-hidden="true"><?php echo e(mb_strtoupper(mb_substr($b['name'], 0, 1))); ?></span><span class="brand__name"><?php echo e($b['name']); ?></span>
  <?php endif; ?>
</a>
<?php /**PATH C:\Users\Admin\Desktop\pagezo\resources\views/components/brand.blade.php ENDPATH**/ ?>