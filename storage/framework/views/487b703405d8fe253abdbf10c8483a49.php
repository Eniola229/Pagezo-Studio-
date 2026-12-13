<?php $__env->startSection('title', 'Feature manager'); ?>
<?php $__env->startSection('content'); ?>
<div class="page-head"><div><h1>Feature manager</h1><p class="muted">Which plans get which tools, pause a tool without deploying, and give one customer special access. A pause always beats an override.</p></div></div>

<form method="POST" action="<?php echo e(route('admin.features.matrix', [], false)); ?>"><?php echo csrf_field(); ?> <?php echo method_field('PUT'); ?>
<div class="table-wrap"><table class="table"><thead><tr><th>Feature</th><?php $__currentLoopData = $plans; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><th><?php echo e($p->name); ?></th><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></tr></thead><tbody>
<?php $__currentLoopData = $groups; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $group => $items): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
  <tr><td colspan="<?php echo e($plans->count() + 1); ?>"><strong class="eyebrow"><?php echo e($group); ?></strong></td></tr>
  <?php $__currentLoopData = $items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $f): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
  <tr><td><?php echo e($f->name); ?> <?php if($f->status !== 'active'): ?><span class="badge badge--warn"><?php echo e($f->status); ?></span><?php endif; ?><br><span class="muted small"><?php echo e($f->key); ?></span></td>
    <?php $__currentLoopData = $plans; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
      <?php ($c = $cells[$f->getKey()][$p->getKey()] ?? ['enabled' => false, 'limit' => null]); ?>
      <td><label class="switch"><input type="checkbox" name="on[<?php echo e($f->getKey()); ?>][<?php echo e($p->getKey()); ?>]" value="1" <?php if($c['enabled']): echo 'checked'; endif; ?> aria-label="<?php echo e($f->name); ?> on <?php echo e($p->name); ?>"><span></span></label>
        <input class="input" style="max-width:80px;min-height:34px;margin-top:6px" type="number" min="0" name="limit[<?php echo e($f->getKey()); ?>][<?php echo e($p->getKey()); ?>]" value="<?php echo e($c['limit']); ?>" placeholder="limit" aria-label="Limit for <?php echo e($f->name); ?> on <?php echo e($p->name); ?>"></td>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></tr>
  <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
</tbody></table></div>
<p class="hint mt8">The number is an optional limit (for example batch size or brand kits). Empty means no limit.</p>
<div class="mt16"><button class="btn btn--primary" type="submit">Save matrix</button></div>
</form>

<h2 class="h2 mt24 mb16">Pause or retire a tool for everyone</h2>
<div class="table-wrap"><table class="table table--stack"><thead><tr><th>Feature</th><th>State</th><th>Message shown</th><th>Resume at</th><th></th></tr></thead><tbody>
<?php $__currentLoopData = $allFeatures; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $f): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
<tr>
  <td data-label="Feature"><?php echo e($f->name); ?></td>
  <td data-label="State"><select class="select" form="st_<?php echo e($f->getKey()); ?>" name="status" aria-label="State"><option value="active" <?php if($f->status==='active'): echo 'selected'; endif; ?>>Active</option><option value="paused" <?php if($f->status==='paused'): echo 'selected'; endif; ?>>Paused</option><option value="retired" <?php if($f->status==='retired'): echo 'selected'; endif; ?>>Retired</option></select></td>
  <td data-label="Message"><input class="input" form="st_<?php echo e($f->getKey()); ?>" name="pause_message" value="<?php echo e($f->pause_message); ?>" maxlength="255" aria-label="Message"></td>
  <td data-label="Resume at"><input class="input" form="st_<?php echo e($f->getKey()); ?>" name="resume_at" value="<?php echo e(optional($f->resume_at)->format('Y-m-d H:i')); ?>" placeholder="YYYY-MM-DD HH:MM" aria-label="Resume at"></td>
  <td><form id="st_<?php echo e($f->getKey()); ?>" method="POST" action="<?php echo e(route('admin.features.status', $f, false)); ?>"><?php echo csrf_field(); ?> <?php echo method_field('PUT'); ?><button class="btn btn--outline btn--sm" type="submit">Apply</button></form></td></tr>
<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
</tbody></table></div>

<h2 class="h2 mt24 mb16">Scoped pauses</h2>
<form method="POST" action="<?php echo e(route('admin.features.pauses.add', [], false)); ?>" class="card stack g12"><?php echo csrf_field(); ?>
  <div class="grid cols-2">
    <div class="field"><label class="label" for="pf">Feature</label><select class="select" id="pf" name="feature_id"><?php $__currentLoopData = $allFeatures; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $f): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($f->getKey()); ?>"><?php echo e($f->name); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></select></div>
    <div class="field"><label class="label" for="ps">Applies to</label><select class="select" id="ps" name="scope"><option value="all">Everyone</option><option value="plan">One plan (slug)</option><option value="country">One country (code)</option><option value="user">One customer (email)</option></select></div>
    <?php if (isset($component)) { $__componentOriginalae4c123bc9806121d87d234de2f27a3b = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalae4c123bc9806121d87d234de2f27a3b = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.field','data' => ['name' => 'scope_value','label' => 'Plan slug, country code or customer email','placeholder' => 'pro, NG or name@email.com']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('field'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'scope_value','label' => 'Plan slug, country code or customer email','placeholder' => 'pro, NG or name@email.com']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalae4c123bc9806121d87d234de2f27a3b)): ?>
<?php $attributes = $__attributesOriginalae4c123bc9806121d87d234de2f27a3b; ?>
<?php unset($__attributesOriginalae4c123bc9806121d87d234de2f27a3b); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalae4c123bc9806121d87d234de2f27a3b)): ?>
<?php $component = $__componentOriginalae4c123bc9806121d87d234de2f27a3b; ?>
<?php unset($__componentOriginalae4c123bc9806121d87d234de2f27a3b); ?>
<?php endif; ?>
    <?php if (isset($component)) { $__componentOriginalae4c123bc9806121d87d234de2f27a3b = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalae4c123bc9806121d87d234de2f27a3b = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.field','data' => ['name' => 'resume_at','label' => 'Resume at (optional)','placeholder' => 'YYYY-MM-DD HH:MM']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('field'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'resume_at','label' => 'Resume at (optional)','placeholder' => 'YYYY-MM-DD HH:MM']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalae4c123bc9806121d87d234de2f27a3b)): ?>
<?php $attributes = $__attributesOriginalae4c123bc9806121d87d234de2f27a3b; ?>
<?php unset($__attributesOriginalae4c123bc9806121d87d234de2f27a3b); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalae4c123bc9806121d87d234de2f27a3b)): ?>
<?php $component = $__componentOriginalae4c123bc9806121d87d234de2f27a3b; ?>
<?php unset($__componentOriginalae4c123bc9806121d87d234de2f27a3b); ?>
<?php endif; ?>
  </div>
  <?php if (isset($component)) { $__componentOriginalae4c123bc9806121d87d234de2f27a3b = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalae4c123bc9806121d87d234de2f27a3b = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.field','data' => ['name' => 'message','label' => 'Message customers see','placeholder' => 'Voice cloning is paused while we upgrade it.']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('field'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'message','label' => 'Message customers see','placeholder' => 'Voice cloning is paused while we upgrade it.']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalae4c123bc9806121d87d234de2f27a3b)): ?>
<?php $attributes = $__attributesOriginalae4c123bc9806121d87d234de2f27a3b; ?>
<?php unset($__attributesOriginalae4c123bc9806121d87d234de2f27a3b); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalae4c123bc9806121d87d234de2f27a3b)): ?>
<?php $component = $__componentOriginalae4c123bc9806121d87d234de2f27a3b; ?>
<?php unset($__componentOriginalae4c123bc9806121d87d234de2f27a3b); ?>
<?php endif; ?>
  <div><button class="btn btn--primary btn--sm" type="submit">Add pause</button></div>
</form>
<?php if($pauses->isNotEmpty()): ?><div class="table-wrap mt16"><table class="table"><thead><tr><th>Feature</th><th>Scope</th><th>Message</th><th>Resumes</th><th></th></tr></thead><tbody>
<?php $__currentLoopData = $pauses; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $x): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><tr><td><?php echo e($x->feature->name ?? '-'); ?></td><td><?php echo e($x->scope); ?> <?php echo e($x->scope_value); ?></td><td><?php echo e($x->message); ?></td><td><?php echo e($x->resume_at ?? 'manual'); ?></td>
  <td><form method="POST" action="<?php echo e(route('admin.features.pauses.remove', $x, false)); ?>"><?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?><button class="btn btn--ghost btn--sm" type="submit">Lift</button></form></td></tr><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
</tbody></table></div><?php endif; ?>

<h2 class="h2 mt24 mb16">Customer overrides</h2>
<form method="POST" action="<?php echo e(route('admin.features.overrides.add', [], false)); ?>" class="card stack g12"><?php echo csrf_field(); ?>
  <div class="grid cols-2">
    <?php if (isset($component)) { $__componentOriginalae4c123bc9806121d87d234de2f27a3b = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalae4c123bc9806121d87d234de2f27a3b = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.field','data' => ['name' => 'email','type' => 'email','label' => 'Customer email','required' => true]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('field'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'email','type' => 'email','label' => 'Customer email','required' => true]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalae4c123bc9806121d87d234de2f27a3b)): ?>
<?php $attributes = $__attributesOriginalae4c123bc9806121d87d234de2f27a3b; ?>
<?php unset($__attributesOriginalae4c123bc9806121d87d234de2f27a3b); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalae4c123bc9806121d87d234de2f27a3b)): ?>
<?php $component = $__componentOriginalae4c123bc9806121d87d234de2f27a3b; ?>
<?php unset($__componentOriginalae4c123bc9806121d87d234de2f27a3b); ?>
<?php endif; ?>
    <div class="field"><label class="label" for="of">Feature</label><select class="select" id="of" name="feature_id"><?php $__currentLoopData = $allFeatures; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $f): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($f->getKey()); ?>"><?php echo e($f->name); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></select></div>
    <div class="field"><label class="label" for="oe">Access</label><select class="select" id="oe" name="enabled"><option value="1">Give access</option><option value="0">Block access</option></select></div>
    <?php if (isset($component)) { $__componentOriginalae4c123bc9806121d87d234de2f27a3b = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalae4c123bc9806121d87d234de2f27a3b = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.field','data' => ['name' => 'limit_value','type' => 'number','min' => '0','label' => 'Limit (optional)']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('field'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'limit_value','type' => 'number','min' => '0','label' => 'Limit (optional)']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalae4c123bc9806121d87d234de2f27a3b)): ?>
<?php $attributes = $__attributesOriginalae4c123bc9806121d87d234de2f27a3b; ?>
<?php unset($__attributesOriginalae4c123bc9806121d87d234de2f27a3b); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalae4c123bc9806121d87d234de2f27a3b)): ?>
<?php $component = $__componentOriginalae4c123bc9806121d87d234de2f27a3b; ?>
<?php unset($__componentOriginalae4c123bc9806121d87d234de2f27a3b); ?>
<?php endif; ?>
    <?php if (isset($component)) { $__componentOriginalae4c123bc9806121d87d234de2f27a3b = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalae4c123bc9806121d87d234de2f27a3b = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.field','data' => ['name' => 'expires_at','label' => 'Expires (optional)','placeholder' => 'YYYY-MM-DD HH:MM']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('field'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'expires_at','label' => 'Expires (optional)','placeholder' => 'YYYY-MM-DD HH:MM']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalae4c123bc9806121d87d234de2f27a3b)): ?>
<?php $attributes = $__attributesOriginalae4c123bc9806121d87d234de2f27a3b; ?>
<?php unset($__attributesOriginalae4c123bc9806121d87d234de2f27a3b); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalae4c123bc9806121d87d234de2f27a3b)): ?>
<?php $component = $__componentOriginalae4c123bc9806121d87d234de2f27a3b; ?>
<?php unset($__componentOriginalae4c123bc9806121d87d234de2f27a3b); ?>
<?php endif; ?>
    <?php if (isset($component)) { $__componentOriginalae4c123bc9806121d87d234de2f27a3b = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalae4c123bc9806121d87d234de2f27a3b = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.field','data' => ['name' => 'reason','label' => 'Reason (optional)']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('field'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'reason','label' => 'Reason (optional)']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalae4c123bc9806121d87d234de2f27a3b)): ?>
<?php $attributes = $__attributesOriginalae4c123bc9806121d87d234de2f27a3b; ?>
<?php unset($__attributesOriginalae4c123bc9806121d87d234de2f27a3b); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalae4c123bc9806121d87d234de2f27a3b)): ?>
<?php $component = $__componentOriginalae4c123bc9806121d87d234de2f27a3b; ?>
<?php unset($__componentOriginalae4c123bc9806121d87d234de2f27a3b); ?>
<?php endif; ?>
  </div>
  <div><button class="btn btn--primary btn--sm" type="submit">Save override</button></div>
</form>
<?php if($overrides->isNotEmpty()): ?><div class="table-wrap mt16"><table class="table"><thead><tr><th>Customer</th><th>Feature</th><th>Access</th><th>Expires</th><th></th></tr></thead><tbody>
<?php $__currentLoopData = $overrides; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $o): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><tr><td><?php echo e($o->user->email ?? '-'); ?></td><td><?php echo e($o->feature->name ?? '-'); ?></td><td><?php echo e($o->enabled ? 'Allowed' : 'Blocked'); ?></td><td><?php echo e($o->expires_at ?? 'never'); ?></td>
  <td><form method="POST" action="<?php echo e(route('admin.features.overrides.remove', $o, false)); ?>"><?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?><button class="btn btn--ghost btn--sm" type="submit">Remove</button></form></td></tr><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
</tbody></table></div><?php endif; ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Admin\Desktop\pagezo\resources\views/admin/features/index.blade.php ENDPATH**/ ?>