<?php $__env->startSection('title', __('Verify your email')); ?>
<?php $__env->startSection('content'); ?>
<span class="icon-chip icon-chip--lg mb16"><?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.icon','data' => ['name' => 'mail','size' => 28]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'mail','size' => 28]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $attributes = $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $component = $__componentOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?></span>
<h1><?php echo e(__('Check your inbox')); ?></h1>
<p class="muted mt8 mb24"><?php echo e(__('We sent a verification link to')); ?> <strong><?php echo e($user->email); ?></strong>. <?php echo e(__('Open it to start using your account.')); ?></p>
<form method="POST" action="<?php echo e(route('verification.send', [], false)); ?>"><?php echo csrf_field(); ?>
  <button class="btn btn--primary btn--block" type="submit" data-loading><?php echo e(__('Resend email')); ?></button>
</form>
<form method="POST" action="<?php echo e(route('logout', [], false)); ?>" class="mt16"><?php echo csrf_field(); ?>
  <button class="btn btn--ghost btn--block" type="submit"><?php echo e(__('Log out')); ?></button>
</form>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.auth', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Admin\Desktop\pagezo\resources\views/auth/verify-email.blade.php ENDPATH**/ ?>