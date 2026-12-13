<?php $__env->startSection('title', 'Tracking'); ?>
<?php $__env->startSection('content'); ?>
<div class="page-head"><div><h1>Ad tracking</h1><p class="muted">Server-side only: events are sent from our servers to X, Meta and TikTok. There are no browser pixels. Keys live in the .env file. Customers who opted out are never sent.</p></div></div>
<form method="POST" action="<?php echo e(route('admin.tracking.update', [], false)); ?>" class="stack g16"><?php echo csrf_field(); ?> <?php echo method_field('PUT'); ?>
<?php $__currentLoopData = $platforms; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
<div class="card stack g12">
  <div class="row between wrap"><h2 class="h3"><?php echo e($p['name']); ?></h2>
    <div class="row g8"><span class="badge <?php echo e($p['configured'] ? 'badge--ok' : 'badge--warn'); ?>"><?php echo e($p['configured'] ? 'Keys found in .env' : 'Keys missing in .env'); ?></span>
    <label class="row g8"><span class="switch"><input type="checkbox" name="platform[<?php echo e($key); ?>][enabled]" value="1" <?php if($p['enabled']): echo 'checked'; endif; ?> aria-label="Send to <?php echo e($p['name']); ?>"><span></span></span> Send events</label></div></div>
  <div class="row g16 wrap"><?php $__currentLoopData = $p['events']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $e => $ev): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><label class="row g8"><input type="checkbox" name="platform[<?php echo e($key); ?>][events][<?php echo e($e); ?>]" value="1" <?php if($ev['on']): echo 'checked'; endif; ?>> <?php echo e($ev['label']); ?></label><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></div>
  <div class="grid cols-2">
    <div class="field"><label class="label" for="rm_<?php echo e($key); ?>">Regions</label><select class="select" id="rm_<?php echo e($key); ?>" name="platform[<?php echo e($key); ?>][region_mode]"><option value="all" <?php if($p['region_mode']==='all'): echo 'selected'; endif; ?>>All countries</option><option value="only" <?php if($p['region_mode']==='only'): echo 'selected'; endif; ?>>Only these countries</option><option value="except" <?php if($p['region_mode']==='except'): echo 'selected'; endif; ?>>All except these countries</option></select></div>
    <div class="field"><label class="label" for="rg_<?php echo e($key); ?>">Country codes</label><input class="input" id="rg_<?php echo e($key); ?>" name="platform[<?php echo e($key); ?>][regions]" value="<?php echo e($p['regions']); ?>" placeholder="NG,GH,KE"></div>
  </div>
  <p class="small muted">Sent <?php echo e($p['counts']['sent'] ?? 0); ?> &middot; waiting <?php echo e($p['counts']['queued'] ?? 0); ?> &middot; failed <?php echo e($p['counts']['failed'] ?? 0); ?> &middot; skipped <?php echo e($p['counts']['skipped'] ?? 0); ?></p>
</div>
<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
<div><button class="btn btn--primary" type="submit">Save</button></div>
</form>

<h2 class="h2 mt24 mb16">Send a test event</h2>
<form method="POST" action="<?php echo e(route('admin.tracking.test', [], false)); ?>" class="card row g12 wrap"><?php echo csrf_field(); ?>
  <select class="select" style="max-width:180px" name="platform" aria-label="Platform"><option value="meta">Meta</option><option value="tiktok">TikTok</option><option value="x">X</option></select>
  <input class="input" style="max-width:280px" type="email" name="email" placeholder="test email" required aria-label="Email">
  <button class="btn btn--outline" type="submit">Send test purchase</button>
  <p class="hint" style="flex-basis:100%">For Meta, set META_TEST_EVENT_CODE in .env first so it shows under Test events. Remove it before going live.</p>
</form>

<h2 class="h2 mt24 mb16">Recent events</h2>
<div class="table-wrap"><table class="table table--stack"><thead><tr><th>When</th><th>Platform</th><th>Event</th><th>Status</th><th>Note</th></tr></thead><tbody>
<?php $__empty_1 = true; $__currentLoopData = $recent; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $r): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?><tr><td data-label="When"><?php echo e($r->created_at->format('j M H:i')); ?></td><td data-label="Platform"><?php echo e($r->platform); ?></td><td data-label="Event"><?php echo e($r->event); ?></td><td data-label="Status"><?php echo e($r->status); ?></td><td data-label="Note"><?php echo e($r->skip_reason ?: (is_array($r->response) ? \Illuminate\Support\Str::limit(json_encode($r->response), 90) : '')); ?></td></tr>
<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><tr><td colspan="5"><?php if (isset($component)) { $__componentOriginal4f22a152e0729cd34293e65bd200d933 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal4f22a152e0729cd34293e65bd200d933 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.empty','data' => ['icon' => 'activity','title' => 'No events yet']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('empty'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['icon' => 'activity','title' => 'No events yet']); ?>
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
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Admin\Desktop\pagezo\resources\views/admin/tracking/index.blade.php ENDPATH**/ ?>