<?php $__env->startSection('title', __('Billing')); ?>
<?php $__env->startSection('content'); ?>
<?php ($user = auth()->user()); ?>
<?php ($bucketNames = ['plan' => __('Plan credits'), 'bonus' => __('Bonus credits'), 'purchased' => __('Purchased credits')]); ?>
<div class="page-head"><div><h1><?php echo e(__('Billing')); ?></h1></div></div>
<div class="subnav-layout">
  <?php echo $__env->make('app.settings._nav', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
  <div class="stack g16">
    <?php if($status === 'success'): ?>
      <div class="alert alert--success"><?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.icon','data' => ['name' => 'check-circle']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'check-circle']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $attributes = $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $component = $__componentOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?><div><?php echo e(__('Thank you. Your payment is being confirmed and your credits appear here in a moment.')); ?></div></div>
    <?php elseif($status === 'cancelled'): ?>
      <div class="alert alert--info"><?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.icon','data' => ['name' => 'info']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'info']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $attributes = $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $component = $__componentOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?><div><?php echo e(__('Checkout was cancelled. You were not charged.')); ?></div></div>
    <?php endif; ?>
    <?php if($sub && $sub->status === 'past_due'): ?>
      <div class="alert alert--error"><?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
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
<?php endif; ?><div><?php echo e(__('Your last payment failed. Please update your card to keep your plan. If it keeps failing, your account moves to the Free plan; your files and purchased credits stay safe.')); ?>

        <a class="btn btn--sm btn--primary" href="<?php echo e(route('app.billing.portal', [], false)); ?>"><?php echo e(__('Update card')); ?></a></div></div>
    <?php endif; ?>
    <?php if($sub && $sub->status === 'cancel_at_period_end'): ?>
      <div class="alert alert--info"><?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.icon','data' => ['name' => 'info']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'info']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $attributes = $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $component = $__componentOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?><div><?php echo e(__('Your plan ends on :d and then moves to Free.', ['d' => optional($sub->current_period_end)->format('j M Y')])); ?></div></div>
    <?php endif; ?>
    <?php if($sub && $sub->status === 'trialing'): ?>
      <div class="alert alert--info"><?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.icon','data' => ['name' => 'info']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'info']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $attributes = $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $component = $__componentOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?><div><?php echo e(__('Your free trial ends on :d. You are charged then unless you cancel first.', ['d' => optional($sub->trial_ends_at)->format('j M Y')])); ?></div></div>
    <?php endif; ?>

    <div class="card">
      <div class="row between wrap g16">
        <div><span class="muted small"><?php echo e(__('Current plan')); ?></span><div class="h3"><?php echo e($plan->name ?? __('Free')); ?></div>
          <?php if($sub && $sub->current_period_end): ?><span class="muted small"><?php echo e(__('Renews or ends :d', ['d' => $sub->current_period_end->format('j M Y')])); ?></span><?php endif; ?></div>
        <div><span class="muted small"><?php echo e(__('Credits')); ?></span><div class="h3"><?php echo e(number_format($user->creditBalance())); ?></div></div>
        <div class="row g8 wrap">
          <?php if($sub && $sub->bachs_subscription_id): ?><a class="btn btn--outline" href="<?php echo e(route('app.billing.portal', [], false)); ?>"><?php echo e(__('Manage card')); ?></a><?php endif; ?>
        </div>
      </div>
      <div class="divider-text"></div>
      <div class="row g16 wrap">
        <?php $__currentLoopData = $bucketNames; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $k => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
          <div><span class="muted small"><?php echo e($label); ?></span><div><strong><?php echo e(number_format($buckets[$k] ?? 0)); ?></strong></div></div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
      </div>
      <?php if($watermark): ?><p class="hint mt8"><?php echo e(__('Exports on the Free plan carry a small Pagezo watermark. Any paid plan removes it.')); ?></p><?php endif; ?>
    </div>

    <div class="card">
      <h2 class="card__title"><?php echo e(__('Plans')); ?></h2>
      <p class="hint"><?php echo e(__('Subscriptions are charged in US dollars by card.')); ?></p>
      <div class="auto-grid">
        <?php $__currentLoopData = $plans; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
          <?php ($q = $planQuotes[$p->getKey()]); ?>
          <div class="panel stack g8">
            <div class="row between"><strong><?php echo e($p->name); ?></strong><?php if($plan && $plan->getKey() === $p->getKey()): ?><span class="badge badge--ok"><?php echo e(__('Current')); ?></span><?php elseif($p->badge): ?><span class="badge"><?php echo e($p->badge); ?></span><?php endif; ?></div>
            <div>
              <?php if($q['monthly']['display']['old']): ?><s class="muted"><?php echo e($q['monthly']['display']['old']); ?></s><?php endif; ?>
              <span class="h3"><?php echo e($q['monthly']['display']['price']); ?></span> <span class="muted small">/ <?php echo e(__('month')); ?></span>
              <?php if($q['monthly']['display']['badge']): ?><span class="badge badge--ok"><?php echo e($q['monthly']['display']['badge']); ?></span><?php endif; ?>
            </div>
            <span class="muted small"><?php echo e(number_format($p->credits_per_period)); ?> <?php echo e(__('credits per period')); ?><?php if($p->trial_days > 0 && ! $user->trial_used_at): ?> &middot; <?php echo e($p->trial_days); ?> <?php echo e(__('day free trial')); ?><?php endif; ?></span>
            <div class="row g8 wrap">
              <form method="post" action="<?php echo e(route('app.billing.plan', $p, false)); ?>"><?php echo csrf_field(); ?><input type="hidden" name="period" value="monthly"><button class="btn btn--primary btn--sm" type="submit"><?php echo e(__('Monthly')); ?></button></form>
              <form method="post" action="<?php echo e(route('app.billing.plan', $p, false)); ?>"><?php echo csrf_field(); ?><input type="hidden" name="period" value="yearly"><button class="btn btn--outline btn--sm" type="submit"><?php echo e(__('Yearly')); ?> (<?php echo e($q['yearly']['display']['price']); ?>)</button></form>
            </div>
          </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
      </div>
    </div>

    <div class="card">
      <h2 class="card__title"><?php echo e(__('Credit packs')); ?></h2>
      <p class="hint"><?php echo e(__('Purchased credits never expire and are kept if you change plan.')); ?></p>
      <div class="auto-grid">
        <?php $__currentLoopData = $packs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $pk): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
          <?php ($q = $quotes[$pk->getKey()]); ?>
          <form method="post" action="<?php echo e(route('app.billing.pack', $pk, false)); ?>" class="panel stack g8"><?php echo csrf_field(); ?>
            <div class="row between"><strong><?php echo e($pk->name); ?></strong><?php if($pk->badge): ?><span class="badge"><?php echo e($pk->badge); ?></span><?php endif; ?></div>
            <div><?php if($q['display']['old']): ?><s class="muted"><?php echo e($q['display']['old']); ?></s><?php endif; ?> <span class="h3"><?php echo e($q['display']['price']); ?></span>
              <?php if($q['display']['badge']): ?><span class="badge badge--ok"><?php echo e($q['display']['badge']); ?></span><?php endif; ?></div>
            <span class="muted small"><?php echo e(number_format($pk->credits)); ?> <?php if($pk->bonus_credits): ?>+ <?php echo e(number_format($pk->bonus_credits)); ?> <?php echo e(__('bonus')); ?><?php endif; ?> <?php echo e(__('credits')); ?></span>
            <input class="input" name="code" placeholder="<?php echo e(__('Promo code (optional)')); ?>" maxlength="60" autocomplete="off">
            <button class="btn btn--primary btn--sm" type="submit"><?php echo e(__('Buy')); ?></button>
          </form>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
      </div>
    </div>

    <?php if($sub && in_array($sub->status, ['trialing', 'active', 'past_due'])): ?>
    <details class="card">
      <summary><strong><?php echo e(__('Cancel subscription')); ?></strong></summary>
      <form method="post" action="<?php echo e(route('app.billing.cancel', [], false)); ?>" class="stack g8 mt8"><?php echo csrf_field(); ?>
        <p class="hint"><?php echo e(__('You keep your files and purchased credits. Other options: pick a cheaper plan above, or cancel at the end of the period and keep everything until then.')); ?></p>
        <select class="select" name="reason">
          <option value=""><?php echo e(__('Why are you leaving? (optional)')); ?></option>
          <?php $__currentLoopData = ['Too expensive', 'Missing a feature', 'Not using it enough', 'Quality was not good enough', 'Switching to another tool', 'Other']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $r): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option><?php echo e($r); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </select>
        <select class="select" name="when"><option value="period_end"><?php echo e(__('Cancel at the end of the period (recommended)')); ?></option><option value="now"><?php echo e(__('Cancel immediately')); ?></option></select>
        <button class="btn btn--danger btn--sm" type="submit"><?php echo e(__('Cancel subscription')); ?></button>
      </form>
    </details>
    <?php endif; ?>

    <div class="card">
      <h2 class="card__title"><?php echo e(__('Billing details')); ?></h2>
      <form method="post" action="<?php echo e(route('app.billing.profile', [], false)); ?>" class="stack g8"><?php echo csrf_field(); ?> <?php echo method_field('PUT'); ?>
        <?php if (isset($component)) { $__componentOriginalae4c123bc9806121d87d234de2f27a3b = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalae4c123bc9806121d87d234de2f27a3b = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.field','data' => ['name' => 'billing_name','label' => __('Name or company on invoices'),'value' => $user->billing_name]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('field'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'billing_name','label' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(__('Name or company on invoices')),'value' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($user->billing_name)]); ?>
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
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.field','data' => ['name' => 'billing_address','type' => 'textarea','label' => __('Address'),'value' => $user->billing_address]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('field'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'billing_address','type' => 'textarea','label' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(__('Address')),'value' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($user->billing_address)]); ?>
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
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.field','data' => ['name' => 'billing_tax_id','label' => __('Tax ID (optional)'),'value' => $user->billing_tax_id]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('field'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'billing_tax_id','label' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(__('Tax ID (optional)')),'value' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($user->billing_tax_id)]); ?>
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
        <div><button class="btn btn--primary btn--sm" type="submit"><?php echo e(__('Save')); ?></button></div>
      </form>
    </div>

    <div class="card">
      <h2 class="card__title"><?php echo e(__('Invoices')); ?></h2>
      <?php if($invoices->isEmpty()): ?><p class="muted"><?php echo e(__('No invoices yet.')); ?></p><?php else: ?>
      <div class="table-wrap"><table class="table"><thead><tr><th><?php echo e(__('Number')); ?></th><th><?php echo e(__('Date')); ?></th><th><?php echo e(__('Amount')); ?></th><th></th></tr></thead><tbody>
        <?php $__currentLoopData = $invoices; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $inv): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><tr><td><?php echo e($inv->number); ?></td><td><?php echo e($inv->issued_at->format('j M Y')); ?></td><td><?php echo e(app(\App\Services\CurrencyService::class)->money()->format($inv->amount_minor, $inv->currency)); ?></td>
          <td><a class="btn btn--ghost btn--sm" href="<?php echo e(route('app.billing.invoice', $inv, false)); ?>" target="_blank" rel="noopener"><?php echo e(__('View')); ?></a></td></tr><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
      </tbody></table></div><?php endif; ?>
    </div>

    <div class="card">
      <h2 class="card__title"><?php echo e(__('Credit history')); ?></h2>
      <?php if($ledger->isEmpty()): ?><p class="muted"><?php echo e(__('No credit activity yet.')); ?></p><?php else: ?>
      <div class="table-wrap"><table class="table"><thead><tr><th><?php echo e(__('Date')); ?></th><th><?php echo e(__('What')); ?></th><th><?php echo e(__('Credits')); ?></th><th><?php echo e(__('Balance')); ?></th></tr></thead><tbody>
        <?php $__currentLoopData = $ledger; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $row): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><tr><td><?php echo e($row->created_at->format('j M, H:i')); ?></td><td><?php echo e($row->reason); ?></td><td><?php echo e($row->amount > 0 ? '+' : ''); ?><?php echo e($row->amount); ?></td><td><?php echo e($row->balance_after); ?></td></tr><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
      </tbody></table></div><?php endif; ?>
    </div>
  </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Admin\Desktop\pagezo\resources\views/app/billing.blade.php ENDPATH**/ ?>