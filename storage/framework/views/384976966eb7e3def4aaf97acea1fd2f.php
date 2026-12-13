<?php $__env->startSection('title', $tool->name); ?>
<?php $__env->startSection('description', $tool->summary); ?>
<?php $__env->startSection('canonical', site_url('/tools/'.$tool->slug)); ?>

<?php $__env->startSection('content'); ?>
<section class="hero">
  <div class="container">
    <div class="breadcrumb" style="justify-content:center"><a href="<?php echo e(route('tools.index')); ?>"><?php echo e(__('Tools')); ?></a><?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.icon','data' => ['name' => 'chevron-right','size' => 14,'class' => 'arrow-flip']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'chevron-right','size' => 14,'class' => 'arrow-flip']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $attributes = $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $component = $__componentOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?><span><?php echo e($label); ?></span></div>
    <div class="hero__inner">
      <span class="icon-chip icon-chip--lg"><?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.icon','data' => ['name' => $tool->icon,'size' => 28]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($tool->icon),'size' => 28]); ?>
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
      <h1 class="display" style="font-size:clamp(2.2rem,6vw,4rem)"><?php echo e($tool->name); ?></h1>
      <p class="lead" style="max-width:680px"><?php echo e($tool->summary); ?></p>
      <?php if (! ($tool->available)): ?><span class="badge badge--warn"><?php echo e(__('Coming soon')); ?></span><?php endif; ?>
      <div class="hero__cta">
        <a class="btn btn--primary btn--lg" href="<?php echo e(app_route('register')); ?>"><?php echo e($tool->available ? __('Try it free') : __('Create a free account')); ?></a>
        <a class="btn btn--outline btn--lg" href="<?php echo e(route('pricing')); ?>"><?php echo e(__('See pricing')); ?></a>
      </div>
    </div>
    <div class="hero__stage"><div class="showcase" style="grid-template-columns:1fr"><div class="showcase__main" style="aspect-ratio:16/9"><?php if (isset($component)) { $__componentOriginal5453cba5fe20a58ec4fd08c2b320f92b = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal5453cba5fe20a58ec4fd08c2b320f92b = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.site-media','data' => ['key' => 'tool.'.$tool->slug.'.hero','icon' => $tool->icon,'ar' => '16/9','eager' => true,'alt' => $tool->name]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('site-media'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['key' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute('tool.'.$tool->slug.'.hero'),'icon' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($tool->icon),'ar' => '16/9','eager' => true,'alt' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($tool->name)]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal5453cba5fe20a58ec4fd08c2b320f92b)): ?>
<?php $attributes = $__attributesOriginal5453cba5fe20a58ec4fd08c2b320f92b; ?>
<?php unset($__attributesOriginal5453cba5fe20a58ec4fd08c2b320f92b); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal5453cba5fe20a58ec4fd08c2b320f92b)): ?>
<?php $component = $__componentOriginal5453cba5fe20a58ec4fd08c2b320f92b; ?>
<?php unset($__componentOriginal5453cba5fe20a58ec4fd08c2b320f92b); ?>
<?php endif; ?></div></div></div>
  </div>
</section>
<section class="section--tight">
  <div class="container container--narrow"><div class="prose"><?php echo $body; ?></div></div>
</section>
<?php if($related->isNotEmpty()): ?>
<section class="section--tight"><div class="container">
  <h2 class="h2 mb24"><?php echo e(__('More in :cat', ['cat' => $label])); ?></h2>
  <div class="grid cols-3"><?php $__currentLoopData = $related; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $t): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
    <a class="tool-card" href="<?php echo e(route('tools.show', $t->slug)); ?>"><div class="tool-card__media"><?php if (isset($component)) { $__componentOriginal5453cba5fe20a58ec4fd08c2b320f92b = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal5453cba5fe20a58ec4fd08c2b320f92b = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.site-media','data' => ['key' => 'tool.'.$t->slug.'.card','icon' => $t->icon,'ar' => '16/10','alt' => $t->name]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('site-media'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['key' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute('tool.'.$t->slug.'.card'),'icon' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($t->icon),'ar' => '16/10','alt' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($t->name)]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal5453cba5fe20a58ec4fd08c2b320f92b)): ?>
<?php $attributes = $__attributesOriginal5453cba5fe20a58ec4fd08c2b320f92b; ?>
<?php unset($__attributesOriginal5453cba5fe20a58ec4fd08c2b320f92b); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal5453cba5fe20a58ec4fd08c2b320f92b)): ?>
<?php $component = $__componentOriginal5453cba5fe20a58ec4fd08c2b320f92b; ?>
<?php unset($__componentOriginal5453cba5fe20a58ec4fd08c2b320f92b); ?>
<?php endif; ?></div><div class="tool-card__body"><h3><?php echo e($t->name); ?></h3><p><?php echo e($t->summary); ?></p></div></a>
  <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></div>
</div></section>
<?php endif; ?>
<section class="section--tight"><div class="container"><div class="cta-band"><h2 class="h1"><?php echo e(__('Ready to try :tool?', ['tool' => $tool->name])); ?></h2><a class="btn btn--primary btn--lg" href="<?php echo e(app_route('register')); ?>"><?php echo e(__('Start free')); ?></a></div></div></section>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.marketing', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Admin\Desktop\pagezo\resources\views/marketing/tools/show.blade.php ENDPATH**/ ?>