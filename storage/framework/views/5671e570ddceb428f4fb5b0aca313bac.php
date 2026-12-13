<?php $__env->startSection('title', 'Currency'); ?>
<?php $__env->startSection('content'); ?>
<div class="page-head"><div><h1>Currency</h1><p class="muted">Prices are set in US dollars and shown in the visitor's currency. Rates refresh every day.</p></div>
  <form method="POST" action="<?php echo e(route('admin.settings.currency.refresh', [], false)); ?>"><?php echo csrf_field(); ?><button class="btn btn--outline" type="submit"><?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.icon','data' => ['name' => 'refresh','size' => 18]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'refresh','size' => 18]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $attributes = $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $component = $__componentOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?> Refresh rates now</button></form></div>
<?php if($stale): ?><div class="alert alert--warning"><?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.icon','data' => ['name' => 'alert-triangle']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'alert-triangle']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $attributes = $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $component = $__componentOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?><div>Rates are older than <?php echo e($staleHours); ?> hours or missing. The estimated starting rates are in use until a refresh succeeds.</div></div>
<?php else: ?><p class="small muted mb16">Rates last updated <?php echo e($latest->diffForHumans()); ?>.</p><?php endif; ?>
<form method="POST" action="<?php echo e(route('admin.settings.currency.update', [], false)); ?>"><?php echo csrf_field(); ?> <?php echo method_field('PUT'); ?>
<div class="table-wrap"><table class="table table--stack"><thead><tr><th>On</th><th>Currency</th><th>Rate (per 1 USD)</th><th>Source</th><th>Round to</th></tr></thead><tbody>
  <?php $__currentLoopData = $currencies; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $c): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
    <?php ($r = $rates[$c->code] ?? null); ?>
    <tr><td data-label="On"><label class="switch"><input type="checkbox" name="enabled[]" value="<?php echo e($c->code); ?>" <?php if($c->enabled): echo 'checked'; endif; ?> <?php if($c->code === 'USD'): echo 'disabled'; endif; ?> aria-label="Enable <?php echo e($c->code); ?>"><span></span></label></td>
      <td data-label="Currency"><strong><?php echo e($c->code); ?></strong> <span class="muted small"><?php echo e($c->name); ?> (<?php echo e($c->symbol); ?>)</span></td>
      <td data-label="Rate"><?php if($c->code === 'USD'): ?>1@else<input class="input" style="max-width:160px;min-height:38px" name="rate[<?php echo e($c->code); ?>]" value="<?php echo e($r ? rtrim(rtrim(number_format((float) $r->rate, 6, '.', ''), '0'), '.') : ''); ?>" inputmode="decimal" aria-label="Rate for <?php echo e($c->code); ?>"><?php endif; ?></td>
      <td data-label="Source"><span class="badge <?php echo e(($r->source ?? '') === 'manual' ? 'badge--warn' : ''); ?>"><?php echo e($r->source ?? '-'); ?></span></td>
      <td data-label="Round to"><input class="input" style="max-width:110px;min-height:38px" type="number" min="0" name="step[<?php echo e($c->code); ?>]" value="<?php echo e($c->rounding_step); ?>" aria-label="Rounding step for <?php echo e($c->code); ?>"></td></tr>
  <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
</tbody></table></div>
<p class="hint mt8">Round to is in whole currency units (for example 50 rounds NGN prices to the nearest 50 naira). Use 0 for exact conversion. A manual rate stays until the next daily refresh replaces it.</p>
<div class="mt24"><button class="btn btn--primary" type="submit">Save</button></div>
</form>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Admin\Desktop\pagezo\resources\views/admin/settings/currency.blade.php ENDPATH**/ ?>