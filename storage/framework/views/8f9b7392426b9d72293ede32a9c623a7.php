<?php $__env->startSection('title', setting('seo.tools.title', __('AI tools for photos, videos and clips'))); ?>
<?php $__env->startSection('description', setting('seo.tools.description', __('Background remover, scene maker, flyer maker, script to video, audio to video, AI clipper and more in one studio.'))); ?>
<?php $__env->startSection('canonical', site_url('/tools')); ?>

<?php $__env->startSection('content'); ?>
<section class="hero">
  <div class="container"><div class="hero__inner">
    <span class="eyebrow"><?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.icon','data' => ['name' => 'sparkles','size' => 16]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'sparkles','size' => 16]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $attributes = $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $component = $__componentOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?> <?php echo e(__('AI tools')); ?></span>
    <h1 class="display" style="font-size:clamp(2.2rem,6vw,4.2rem)"><?php echo e(__('One studio. Every tool you need.')); ?></h1>
    <p class="lead" style="max-width:680px"><?php echo e(__('Photos, ads, videos, clips and recordings share one library and one credit balance.')); ?></p>
    <div class="media-frame" style="width:min(680px,100%);--ar:16/9;border-radius:var(--r-xl)"><?php if (isset($component)) { $__componentOriginal5453cba5fe20a58ec4fd08c2b320f92b = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal5453cba5fe20a58ec4fd08c2b320f92b = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.site-media','data' => ['key' => 'tools.hero.art','icon' => 'sparkles','ar' => '16/9','eager' => true,'alt' => '']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('site-media'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['key' => 'tools.hero.art','icon' => 'sparkles','ar' => '16/9','eager' => true,'alt' => '']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal5453cba5fe20a58ec4fd08c2b320f92b)): ?>
<?php $attributes = $__attributesOriginal5453cba5fe20a58ec4fd08c2b320f92b; ?>
<?php unset($__attributesOriginal5453cba5fe20a58ec4fd08c2b320f92b); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal5453cba5fe20a58ec4fd08c2b320f92b)): ?>
<?php $component = $__componentOriginal5453cba5fe20a58ec4fd08c2b320f92b; ?>
<?php unset($__componentOriginal5453cba5fe20a58ec4fd08c2b320f92b); ?>
<?php endif; ?></div>
  </div></div>
</section>
<?php $__currentLoopData = $groups; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cat => $tools): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
<section class="section--tight" id="<?php echo e($cat); ?>">
  <div class="container">
    <h2 class="h2 mb24"><?php echo e(__($labels[$cat] ?? ucfirst($cat))); ?></h2>
    <div class="grid cols-3">
      <?php $__currentLoopData = $tools; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $t): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <a class="tool-card" href="<?php echo e(route('tools.show', $t->slug)); ?>">
          <div class="tool-card__media"><?php if (isset($component)) { $__componentOriginal5453cba5fe20a58ec4fd08c2b320f92b = $component; } ?>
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
<?php endif; ?><?php if (! ($t->available)): ?><span class="badge tool-card__tag"><?php echo e(__('Soon')); ?></span><?php endif; ?></div>
          <div class="tool-card__body"><h3><?php echo e($t->name); ?></h3><p><?php echo e($t->summary); ?></p></div>
        </a>
      <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>
  </div>
</section>
<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
<section class="section--tight"><div class="container"><div class="cta-band"><h2 class="h1"><?php echo e(__('Try them free')); ?></h2><p><?php echo e(__('Create a free account and get credits to test the photo tools.')); ?></p><a class="btn btn--primary btn--lg" href="<?php echo e(app_route('register')); ?>"><?php echo e(__('Start free')); ?></a></div></div></section>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.marketing', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Admin\Desktop\pagezo\resources\views/marketing/tools/index.blade.php ENDPATH**/ ?>