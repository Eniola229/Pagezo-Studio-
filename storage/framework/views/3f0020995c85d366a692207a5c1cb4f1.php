<?php $__env->startSection('title', setting('seo.about.title') ?: __('About')); ?>
<?php $__env->startSection('description', setting('seo.about.description') ?: __('We make professional photos, ads and videos possible for everyone.')); ?>
<?php $__env->startSection('content'); ?>
<section class="hero"><div class="container"><div class="hero__inner">
  <span class="eyebrow"><?php echo e(__('About us')); ?></span>
  <h1 class="display"><?php echo e(__('Great content should not need a studio.')); ?></h1>
  <p class="lead" style="max-width:62ch"><?php echo e(__(':app turns a phone photo, a script or a long video into finished product photos, ads and clips, so one person can do the work of a small creative team.', ['app' => $brand['name']])); ?></p>
</div>
<div class="hero__stage"><div class="media-frame" style="--ar:21/9"><?php if (isset($component)) { $__componentOriginal5453cba5fe20a58ec4fd08c2b320f92b = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal5453cba5fe20a58ec4fd08c2b320f92b = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.site-media','data' => ['key' => 'about.hero','icon' => 'sparkles','ar' => '21/9']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('site-media'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['key' => 'about.hero','icon' => 'sparkles','ar' => '21/9']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal5453cba5fe20a58ec4fd08c2b320f92b)): ?>
<?php $attributes = $__attributesOriginal5453cba5fe20a58ec4fd08c2b320f92b; ?>
<?php unset($__attributesOriginal5453cba5fe20a58ec4fd08c2b320f92b); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal5453cba5fe20a58ec4fd08c2b320f92b)): ?>
<?php $component = $__componentOriginal5453cba5fe20a58ec4fd08c2b320f92b; ?>
<?php unset($__componentOriginal5453cba5fe20a58ec4fd08c2b320f92b); ?>
<?php endif; ?></div></div></div></section>
<section class="section"><div class="container">
  <div class="split"><div><h2 class="h2"><?php echo e(__('Why we built it')); ?></h2><p class="lead mt16"><?php echo e(__('Small sellers, creators and teams need new content every week. A photographer, a designer and an editor cost too much and take too long. We wanted one place where the whole job gets done.')); ?></p></div>
  <div class="split__media"><?php if (isset($component)) { $__componentOriginal5453cba5fe20a58ec4fd08c2b320f92b = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal5453cba5fe20a58ec4fd08c2b320f92b = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.site-media','data' => ['key' => 'about.story','icon' => 'image','ar' => '4/3']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('site-media'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['key' => 'about.story','icon' => 'image','ar' => '4/3']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal5453cba5fe20a58ec4fd08c2b320f92b)): ?>
<?php $attributes = $__attributesOriginal5453cba5fe20a58ec4fd08c2b320f92b; ?>
<?php unset($__attributesOriginal5453cba5fe20a58ec4fd08c2b320f92b); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal5453cba5fe20a58ec4fd08c2b320f92b)): ?>
<?php $component = $__componentOriginal5453cba5fe20a58ec4fd08c2b320f92b; ?>
<?php unset($__componentOriginal5453cba5fe20a58ec4fd08c2b320f92b); ?>
<?php endif; ?></div></div>
</div></section>
<section class="section--tight"><div class="container"><div class="grid cols-3">
  <?php $__currentLoopData = [['shield-check', __('Honest by design'), __('Prices and phone numbers are placed by code, so every digit is exactly what you typed.')], ['zap', __('Fast and simple'), __('From phone photo to finished ad in minutes, with the cost shown before you start.')], ['heart', __('Made for sellers'), __('Sizes for WhatsApp, Instagram and marketplaces, and prices in your own currency.')]]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as [$i, $t, $d]): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
    <div class="card"><span class="icon-chip mb16"><?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.icon','data' => ['name' => $i,'size' => 22]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($i),'size' => 22]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $attributes = $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $component = $__componentOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?></span><div class="card__title"><?php echo e($t); ?></div><p class="small muted"><?php echo e($d); ?></p></div>
  <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
</div>
<div class="cta-band mt48"><h2 class="h2"><?php echo e(__('Try it free')); ?></h2><p><?php echo e(__('Create your account and make something in the next five minutes.')); ?></p><a class="btn btn--primary btn--lg" href="<?php echo e(app_route('register')); ?>"><?php echo e(__('Get started')); ?></a></div></div></section>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.marketing', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Admin\Desktop\pagezo\resources\views/marketing/about.blade.php ENDPATH**/ ?>