<?php $__env->startSection('title', 'Support'); ?>
<?php $__env->startSection('content'); ?>
<div class="page-head"><div><h1>Support inbox</h1><p class="muted">Conversations from the live chat panel.</p></div></div>
<div class="row between wrap g12 mb24">
  <div class="seg">
    <a href="<?php echo e(route('admin.support.index', [], false)); ?>" class="<?php echo e(! $status ? 'is-active' : ''); ?>">Needs reply</a>
    <?php $__currentLoopData = ['open', 'pending', 'resolved', 'closed']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $s): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><a href="<?php echo e(route('admin.support.index', ['status' => $s], false)); ?>" class="<?php echo e($status === $s ? 'is-active' : ''); ?>"><?php echo e(ucfirst($s)); ?> (<?php echo e($counts[$s] ?? 0); ?>)</a><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
  </div>
  <a class="btn btn--sm <?php echo e($mine ? 'btn--dark' : 'btn--outline'); ?>" href="<?php echo e(route('admin.support.index', array_filter(['status' => $status, 'mine' => $mine ? null : 1]), false)); ?>">Assigned to me</a>
</div>
<div class="table-wrap"><table class="table table--stack">
  <thead><tr><th>Subject</th><th>Customer</th><th>Status</th><th>Assigned</th><th>Last message</th></tr></thead><tbody>
  <?php $__empty_1 = true; $__currentLoopData = $tickets; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $t): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
    <tr><td data-label="Subject"><a class="row-link" href="<?php echo e(route('admin.support.show', $t, false)); ?>"><?php echo e($t->subject); ?></a> <?php if($t->admin_unread): ?><span class="badge badge--coral"><?php echo e($t->admin_unread); ?> new</span><?php endif; ?></td>
      <td data-label="Customer"><?php echo e($t->user?->name ?? 'Guest'); ?><div class="small muted"><?php echo e($t->user?->email); ?></div></td>
      <td data-label="Status"><span class="badge"><?php echo e(ucfirst($t->status)); ?></span></td>
      <td data-label="Assigned"><?php echo e($t->assignedAdmin?->name ?? '-'); ?></td>
      <td data-label="Last message"><?php echo e($t->last_message_at?->diffForHumans()); ?></td></tr>
  <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><tr><td colspan="5"><?php if (isset($component)) { $__componentOriginal4f22a152e0729cd34293e65bd200d933 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal4f22a152e0729cd34293e65bd200d933 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.empty','data' => ['icon' => 'life-buoy','title' => 'Nothing waiting','text' => 'New conversations appear here.']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('empty'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['icon' => 'life-buoy','title' => 'Nothing waiting','text' => 'New conversations appear here.']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal4f22a152e0729cd34293e65bd200d933)): ?>
<?php $attributes = $__attributesOriginal4f22a152e0729cd34293e65bd200d933; ?>
<?php unset($__attributesOriginal4f22a152e0729cd34293e65bd200d933); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal4f22a152e0729cd34293e65bd200d933)): ?>
<?php $component = $__componentOriginal4f22a152e0729cd34293e65bd200d933; ?>
<?php unset($__componentOriginal4f22a152e0729cd34293e65bd200d933); ?>
<?php endif; ?></td></tr><?php endif; ?>
  </tbody></table></div>
<?php echo e($tickets->links()); ?>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Admin\Desktop\pagezo\resources\views/admin/support/index.blade.php ENDPATH**/ ?>