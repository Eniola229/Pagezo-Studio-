<?php $__env->startSection('title', 'Payment'); ?>
<?php $__env->startSection('content'); ?>
<?php ($m = app(\App\Services\CurrencyService::class)->money()); ?>
<div class="page-head"><div><a class="small muted" href="<?php echo e(route('admin.payments.index', [], false)); ?>">Payments</a><h1>Payment</h1><p class="muted"><?php echo e($p->user->email ?? ''); ?></p></div><span class="badge"><?php echo e(str_replace('_',' ',$p->status)); ?></span></div>
<div class="grid cols-2">
  <div class="card"><h2 class="h3 mb16">Amounts</h2><dl class="stack g8 small">
    <div class="row between"><dt class="muted">Original price</dt><dd><?php echo e($m->format((int) $p->original_amount_minor, $p->original_currency)); ?></dd></div>
    <div class="row between"><dt class="muted">Charged</dt><dd><?php echo e($m->format((int) $p->charged_amount_minor, $p->charged_currency)); ?></dd></div>
    <div class="row between"><dt class="muted">Exchange rate used</dt><dd><?php echo e(rtrim(rtrim((string) $p->exchange_rate, '0'), '.')); ?></dd></div>
    <div class="row between"><dt class="muted">USD equivalent</dt><dd>$<?php echo e(number_format($p->usd_cents / 100, 2)); ?></dd></div>
    <div class="row between"><dt class="muted">Discount (USD)</dt><dd>$<?php echo e(number_format($p->discount_usd_cents / 100, 2)); ?></dd></div>
    <div class="row between"><dt class="muted">Refunded</dt><dd><?php echo e($m->format((int) $p->refunded_minor, $p->charged_currency)); ?></dd></div>
    <div class="row between"><dt class="muted">Credits granted</dt><dd><?php echo e(number_format($p->credits_granted)); ?></dd></div></dl></div>
  <div class="card"><h2 class="h3 mb16">Provider</h2><dl class="stack g8 small">
    <div class="row between"><dt class="muted">Checkout</dt><dd><?php echo e($p->provider_checkout_id ?: '-'); ?></dd></div>
    <div class="row between"><dt class="muted">Charge</dt><dd><?php echo e($p->provider_payment_id ?: '-'); ?></dd></div>
    <div class="row between"><dt class="muted">Paid</dt><dd><?php echo e(optional($p->paid_at)->format('j M Y H:i') ?: '-'); ?></dd></div>
    <div class="row between"><dt class="muted">Invoice</dt><dd><?php echo e($p->invoice->number ?? '-'); ?></dd></div></dl>
    <p class="hint mt16">Refund this charge in the Bachs dashboard. When Bachs sends the refund.paid event, the status here updates and the credits it granted are taken back (up to what is unspent).</p></div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Admin\Desktop\pagezo\resources\views/admin/payments/show.blade.php ENDPATH**/ ?>