<?php $__env->startSection('title', setting('seo.pricing.title', __('Pricing'))); ?>
<?php $__env->startSection('description', setting('seo.pricing.description', __('Simple plans with free credits to start. Prices shown in your currency, with a discount for yearly billing.'))); ?>
<?php $__env->startSection('canonical', site_url('/pricing')); ?>

<?php
  $audience = ['free' => 'individual', 'starter' => 'individual', 'pro' => 'all', 'business' => 'business'];
  $discount = (int) ($plans->max('yearly_discount_percent') ?? 0);
?>

<?php $__env->startSection('content'); ?>
<div data-pricing>
<section class="hero">
  <div class="container">
    <div class="hero__inner">
      <span class="eyebrow"><?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.icon','data' => ['name' => 'coins','size' => 16]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'coins','size' => 16]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $attributes = $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $component = $__componentOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?> <?php echo e(__('Pricing')); ?></span>
      <h1 class="display" style="font-size:clamp(2.2rem,6vw,4.2rem)"><?php echo e(__('Plans that grow with you')); ?></h1>
      <p class="lead" style="max-width:640px"><?php echo e(__('Start free. Upgrade when you need more credits, longer videos or team seats. Cancel any time.')); ?></p>
      <div class="pricing-toggles">
        <div class="seg" role="group" aria-label="<?php echo e(__('Audience')); ?>">
          <button type="button" data-audience="individual" aria-pressed="true"><?php echo e(__('For individuals')); ?></button>
          <button type="button" data-audience="business" aria-pressed="false"><?php echo e(__('For businesses')); ?></button>
        </div>
        <div class="seg" role="group" aria-label="<?php echo e(__('Billing period')); ?>">
          <button type="button" data-period="monthly" aria-pressed="true"><?php echo e(__('Monthly')); ?></button>
          <button type="button" data-period="yearly" aria-pressed="false"><?php echo e(__('Yearly')); ?> <?php if($discount): ?><span class="save-pill"><?php echo e(__('Save :n%', ['n' => $discount])); ?></span><?php endif; ?></button>
        </div>
      </div>
    </div>
  </div>
</section>

<section class="section--tight">
  <div class="container">
    <div class="plans">
      <?php $__currentLoopData = $plans; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $plan): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <div class="plan <?php echo e($plan->badge ? 'plan--featured' : ''); ?>" data-plan-audience="<?php echo e($audience[$plan->slug] ?? 'all'); ?>">
          <?php if($plan->badge): ?><span class="badge badge--coral plan__badge"><?php echo e($plan->badge); ?></span><?php endif; ?>
          <div><h2 class="h3"><?php echo e($plan->name); ?></h2><p class="small muted mt8"><?php echo e($plan->description); ?></p></div>
          <?php if($plan->usd_monthly_cents === 0): ?>
            <div class="plan__price"><span class="plan__amount"><?php echo e(__('Free')); ?></span></div>
            <p class="small muted"><?php echo e(__('No card needed')); ?></p>
          <?php else: ?>
            <div data-show-period="monthly">
              <div class="plan__price"><span class="plan__amount"><?php echo e(money($plan->usd_monthly_cents)); ?></span><span class="muted">/ <?php echo e(__('month')); ?></span></div>
              <p class="small muted"><?php echo e(__('Billed monthly')); ?></p>
            </div>
            <div data-show-period="yearly" hidden>
              <div class="plan__price"><span class="plan__amount"><?php echo e(money($plan->usdYearlyMonthlyCents())); ?></span><span class="muted">/ <?php echo e(__('month')); ?></span><span class="plan__strike"><?php echo e(money($plan->usd_monthly_cents)); ?></span></div>
              <p class="small muted"><?php echo e(__('Billed :amount per year', ['amount' => money($plan->usdYearlyTotalCents())])); ?></p>
            </div>
          <?php endif; ?>
          <p class="strong"><?php echo e(number_format($plan->credits_per_period)); ?> <?php echo e($plan->credits_one_time ? __('credits to start') : __('credits per month')); ?></p>
          <ul class="plan__feats">
            <?php if($plan->trial_days): ?><li><?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.icon','data' => ['name' => 'check','size' => 16]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'check','size' => 16]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $attributes = $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $component = $__componentOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?> <?php echo e(__(':n day free trial', ['n' => $plan->trial_days])); ?></li><?php endif; ?>
            <li><?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.icon','data' => ['name' => 'check','size' => 16]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'check','size' => 16]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $attributes = $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $component = $__componentOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?> <?php echo e(__('Videos up to :n seconds', ['n' => $plan->limit('max_video_seconds', 10)])); ?></li>
            <li><?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.icon','data' => ['name' => 'check','size' => 16]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'check','size' => 16]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $attributes = $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $component = $__componentOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?> <?php echo e($plan->limit('max_resolution', 720)); ?>p <?php echo e(__('exports')); ?></li>
            <li><?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.icon','data' => ['name' => 'check','size' => 16]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'check','size' => 16]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $attributes = $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $component = $__componentOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?> <?php echo e($plan->limit('storage_gb', 1)); ?> GB <?php echo e(__('storage')); ?></li>
            <li><?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.icon','data' => ['name' => ''.e($plan->limit('watermark') ? 'minus' : 'check').'','size' => 16]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => ''.e($plan->limit('watermark') ? 'minus' : 'check').'','size' => 16]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $attributes = $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $component = $__componentOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?> <?php echo e($plan->limit('watermark') ? __('Pagezo watermark') : __('No watermark')); ?></li>
            <?php if($plan->rollover !== 'none'): ?><li><?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.icon','data' => ['name' => 'check','size' => 16]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'check','size' => 16]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $attributes = $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $component = $__componentOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?> <?php echo e($plan->rollover === 'full' ? __('Unused credits roll over') : __(':n% of unused credits roll over', ['n' => $plan->rollover_percent])); ?></li><?php endif; ?>
          </ul>
          <a class="btn <?php echo e($plan->badge ? 'btn--primary' : 'btn--outline'); ?>" href="<?php echo e(app_route('register')); ?>"><?php echo e($plan->usd_monthly_cents === 0 ? __('Start free') : __('Choose :plan', ['plan' => $plan->name])); ?></a>
        </div>
      <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>
    <p class="center small muted mt24"><?php echo e(__('Prices are shown in :currency and converted from US dollars at a daily rate. The amount you are charged is confirmed at checkout.', ['currency' => $pz['currency']])); ?></p>
  </div>
</section>

<?php if($packs->isNotEmpty()): ?>
<section class="section--tight">
  <div class="container">
    <div class="panel tone-butter">
      <div class="section-head"><h2 class="h1"><?php echo e(__('Need more credits?')); ?></h2><p class="lead"><?php echo e(__('Top up any time. Credit packs never expire while your account is active.')); ?></p></div>
      <div class="packs">
        <?php $__currentLoopData = $packs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $pack): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
          <div class="pack">
            <?php if($pack->badge): ?><span class="badge badge--coral" style="align-self:flex-start"><?php echo e($pack->badge); ?></span><?php endif; ?>
            <strong class="h3"><?php echo e($pack->name); ?></strong>
            <span class="plan__amount" style="font-size:2rem"><?php echo e(number_format($pack->totalCredits())); ?></span>
            <span class="small muted"><?php echo e(__('credits')); ?><?php if($pack->bonus_credits): ?> (<?php echo e(__(':n bonus', ['n' => number_format($pack->bonus_credits)])); ?>)<?php endif; ?></span>
            <?php ($pq = app(\App\Services\Billing\PricingService::class)->quote($pack)); ?>
            <span class="strong mt8"><?php if($pq['display']['old']): ?><s class="muted plan__strike"><?php echo e($pq['display']['old']); ?></s> <?php endif; ?><?php echo e($pq['display']['price']); ?><?php if($pq['display']['badge']): ?> <span class="badge badge--ok"><?php echo e($pq['display']['badge']); ?></span><?php endif; ?></span>
          </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
      </div>
    </div>
  </div>
</section>
<?php endif; ?>

<section class="section">
  <div class="container">
    <div class="section-head"><h2 class="h1"><?php echo e(__('Compare plans')); ?></h2></div>
    <div class="compare"><div class="compare__scroll">
      <table>
        <thead><tr><th scope="col"><span class="sr-only"><?php echo e(__('Feature')); ?></span></th><?php $__currentLoopData = $plans; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $plan): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><th scope="col"><?php echo e($plan->name); ?><div class="small muted" style="font-weight:500"><?php echo e($plan->usd_monthly_cents === 0 ? __('Free') : money($plan->usd_monthly_cents).' / '.__('month')); ?></div></th><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></tr></thead>
        <tbody>
          <tr class="grp"><th colspan="<?php echo e($plans->count() + 1); ?>" scope="colgroup"><?php echo e(__('Usage')); ?></th></tr>
          <tr><th scope="row"><?php echo e(__('Credits')); ?></th><?php $__currentLoopData = $plans; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $plan): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><td><?php echo e(number_format($plan->credits_per_period)); ?><?php if($plan->credits_one_time): ?> <span class="small muted">(<?php echo e(__('one time')); ?>)</span><?php endif; ?></td><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></tr>
          <tr><th scope="row"><?php echo e(__('Longest video')); ?></th><?php $__currentLoopData = $plans; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $plan): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><td><?php echo e($plan->limit('max_video_seconds', 10)); ?> <?php echo e(__('sec')); ?></td><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></tr>
          <tr><th scope="row"><?php echo e(__('Resolution')); ?></th><?php $__currentLoopData = $plans; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $plan): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><td><?php echo e($plan->limit('max_resolution', 720)); ?>p</td><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></tr>
          <tr><th scope="row"><?php echo e(__('Jobs at the same time')); ?></th><?php $__currentLoopData = $plans; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $plan): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><td><?php echo e($plan->limit('concurrent_jobs', 1)); ?></td><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></tr>
          <tr><th scope="row"><?php echo e(__('Storage')); ?></th><?php $__currentLoopData = $plans; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $plan): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><td><?php echo e($plan->limit('storage_gb', 1)); ?> GB</td><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></tr>
          <?php $__currentLoopData = $groups; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $group => $features): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <tr class="grp"><th colspan="<?php echo e($plans->count() + 1); ?>" scope="colgroup"><?php echo e($group); ?></th></tr>
            <?php $__currentLoopData = $features; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $feature): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
              <tr>
                <th scope="row"><?php echo e($feature->name); ?><?php if($feature->description): ?><div class="small muted"><?php echo e($feature->description); ?></div><?php endif; ?></th>
                <?php $__currentLoopData = $plans; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $plan): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                  <?php ($v = $matrix[$feature->getKey()][$plan->getKey()] ?? null); ?>
                  <td>
                    <?php if($v === null): ?><span class="no"><?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.icon','data' => ['name' => 'minus','size' => 18]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'minus','size' => 18]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $attributes = $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $component = $__componentOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?><span class="sr-only"><?php echo e(__('Not included')); ?></span></span>
                    <?php elseif($v === true): ?><span class="yes"><?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.icon','data' => ['name' => 'check','size' => 18]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'check','size' => 18]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $attributes = $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $component = $__componentOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?><span class="sr-only"><?php echo e(__('Included')); ?></span></span>
                    <?php else: ?><span><?php echo e(number_format($v)); ?></span><?php endif; ?>
                  </td>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
              </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
          <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </tbody>
      </table>
    </div></div>
  </div>
</section>

<?php if($faqs->isNotEmpty()): ?>
<section class="section">
  <div class="container faq-layout">
    <div class="faq-layout__head"><h2 class="h1"><?php echo e(__('Pricing questions')); ?></h2><p class="lead mt16"><?php echo e(__('Still unsure which plan fits? Talk to us.')); ?></p><a class="btn btn--dark mt24" href="<?php echo e(route('contact')); ?>"><?php echo e(__('Contact us')); ?></a></div>
    <div class="faq"><?php $__currentLoopData = $faqs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $f): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><details><summary><?php echo e($f->question); ?> <?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.icon','data' => ['name' => 'chevron-down','size' => 20]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'chevron-down','size' => 20]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $attributes = $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $component = $__componentOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?></summary><div class="faq__a"><?php echo e($f->answer); ?></div></details><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></div>
  </div>
</section>
<?php endif; ?>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.marketing', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Admin\Desktop\pagezo\resources\views/marketing/pricing.blade.php ENDPATH**/ ?>