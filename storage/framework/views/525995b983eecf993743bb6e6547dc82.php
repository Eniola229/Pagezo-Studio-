<?php $__env->startSection('title', 'Payments'); ?>
<?php $__env->startSection('content'); ?>
<div class="page-head"><div><h1>Payments</h1><p class="muted">Every payment with the original price, the amount charged and the USD equivalent.</p></div></div>
<form class="row g12 wrap mb24" method="GET">
  <input class="input" style="max-width:300px" type="search" name="q" value="<?php echo e($f['q'] ?? ''); ?>" placeholder="Customer email" aria-label="Customer email">
  <select class="select" style="max-width:180px" name="status" aria-label="Status"><option value="">Any status</option><?php $__currentLoopData = ['open','succeeded','failed','refunded','partially_refunded']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $s): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($s); ?>" <?php if(($f['status'] ?? '') === $s): echo 'selected'; endif; ?>><?php echo e(ucfirst(str_replace('_',' ',$s))); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></select>
  <select class="select" style="max-width:160px" name="kind" aria-label="Type"><option value="">Plans and packs</option><option value="plan" <?php if(($f['kind'] ?? '') === 'plan'): echo 'selected'; endif; ?>>Plans</option><option value="pack" <?php if(($f['kind'] ?? '') === 'pack'): echo 'selected'; endif; ?>>Packs</option></select>
  <button class="btn btn--dark" type="submit">Filter</button>
</form>
<?php ($m = app(\App\Services\CurrencyService::class)->money()); ?>
<div class="table-wrap"><table class="table table--stack"><thead><tr><th>Date</th><th>Customer</th><th>For</th><th>Charged</th><th>USD</th><th>Status</th><th></th></tr></thead><tbody>
<?php $__empty_1 = true; $__currentLoopData = $rows; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
<tr><td data-label="Date"><?php echo e($p->created_at->format('j M Y H:i')); ?></td><td data-label="Customer"><?php echo e($p->user->email ?? '-'); ?></td>
  <td data-label="For"><?php echo e($p->kind === 'plan' ? ($p->plan->name ?? 'Plan') : ($p->pack->name ?? 'Pack')); ?></td>
  <td data-label="Charged"><?php echo e($m->format((int) $p->charged_amount_minor, $p->charged_currency)); ?></td><td data-label="USD">$<?php echo e(number_format($p->usd_cents / 100, 2)); ?></td>
  <td data-label="Status"><span class="badge <?php echo e($p->status === 'succeeded' ? 'badge--ok' : (in_array($p->status, ['failed','refunded']) ? 'badge--bad' : 'badge--warn')); ?>"><?php echo e(str_replace('_',' ',$p->status)); ?></span></td>
  <td><a class="btn btn--ghost btn--sm" href="<?php echo e(route('admin.payments.show', $p, false)); ?>">View</a></td></tr>
<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><tr><td colspan="7"><?php if (isset($component)) { $__componentOriginal4f22a152e0729cd34293e65bd200d933 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal4f22a152e0729cd34293e65bd200d933 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.empty','data' => ['icon' => 'credit-card','title' => 'No payments yet']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('empty'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['icon' => 'credit-card','title' => 'No payments yet']); ?>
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
<?php echo e($rows->links()); ?>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Admin\Desktop\pagezo\resources\views/admin/payments/index.blade.php ENDPATH**/ ?>