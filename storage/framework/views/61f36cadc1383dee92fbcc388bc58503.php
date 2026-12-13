<?php $__env->startSection('title', 'Plans'); ?>
<?php $__env->startSection('content'); ?>
<div class="page-head"><div><h1>Plans</h1><p class="muted">Prices are in US dollars. Features per plan are in the Feature manager.</p></div></div>
<div class="table-wrap"><table class="table table--stack"><thead><tr><th>Plan</th><th>Monthly</th><th>Credits</th><th>Trial</th><th>Bachs monthly</th><th>Bachs yearly</th><th>Status</th><th></th></tr></thead><tbody>
<?php $__currentLoopData = $plans; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
<tr><td data-label="Plan"><strong><?php echo e($p->name); ?></strong></td><td data-label="Monthly">$<?php echo e(number_format($p->usd_monthly_cents / 100, 2)); ?></td><td data-label="Credits"><?php echo e(number_format($p->credits_per_period)); ?></td><td data-label="Trial"><?php echo e($p->trial_days ?: '-'); ?></td>
<td data-label="Bachs monthly"><?php if($p->usd_monthly_cents == 0): ?>n/a@else<span class="badge <?php echo e($p->bachs_price_monthly_id ? 'badge--ok' : 'badge--warn'); ?>"><?php echo e($p->bachs_price_monthly_id ?: 'not set'); ?></span><?php endif; ?></td>
<td data-label="Bachs yearly"><?php if($p->usd_monthly_cents == 0): ?>n/a@else<span class="badge <?php echo e($p->bachs_price_yearly_id ? 'badge--ok' : 'badge--warn'); ?>"><?php echo e($p->bachs_price_yearly_id ?: 'not set'); ?></span><?php endif; ?></td>
<td data-label="Status"><?php echo e($p->status); ?></td><td><a class="btn btn--ghost btn--sm" href="<?php echo e(route('admin.plans.edit', $p, false)); ?>">Edit</a></td></tr>
<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
</tbody></table></div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Admin\Desktop\pagezo\resources\views/admin/plans/index.blade.php ENDPATH**/ ?>