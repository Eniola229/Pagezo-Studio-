<?php $__env->startSection('title', $doc->title); ?>
<?php $__env->startSection('description', $doc->title.' - '.$brand['name']); ?>
<?php $__env->startSection('content'); ?>
<section class="section--tight"><div class="container container--narrow">
  <h1 class="h1"><?php echo e($doc->title); ?></h1>
  <p class="small muted mt8 mb32"><?php echo e(__('Version :v', ['v' => $doc->version])); ?> <?php if($doc->published_at): ?> - <?php echo e(__('Effective :d', ['d' => $doc->published_at->translatedFormat('j F Y')])); ?><?php endif; ?></p>
  <article class="prose"><?php echo $html; ?></article>
  <?php if(count($navLegal) > 1): ?><hr><div class="row wrap g16 small"><?php $__currentLoopData = $navLegal; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $d): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if($d->slug !== $doc->slug): ?><a href="<?php echo e(route('legal.show', $d->slug, false)); ?>"><?php echo e($d->title); ?></a><?php endif; ?> <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></div><?php endif; ?>
</div></section>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.marketing', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Admin\Desktop\pagezo\resources\views/marketing/legal.blade.php ENDPATH**/ ?>