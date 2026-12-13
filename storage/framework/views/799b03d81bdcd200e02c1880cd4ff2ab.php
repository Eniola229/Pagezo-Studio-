<!doctype html>
<html lang="<?php echo e(app()->getLocale()); ?>"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><meta name="robots" content="noindex">
<title><?php echo e($invoice->number); ?></title>
<link rel="stylesheet" href="<?php echo e(pz_asset('css/core.css')); ?>">
<style>body{background:#fff;color:#111}.inv{max-width:760px;margin:32px auto;padding:0 20px}.inv table{width:100%;border-collapse:collapse}.inv td,.inv th{padding:10px 8px;border-bottom:1px solid #e5e5e5;text-align:left}.inv .r{text-align:right}@media print{.noprint{display:none}}</style>
</head><body><div class="inv">
  <div class="noprint" style="text-align:right;margin-bottom:12px"><button class="btn btn--primary" data-print><?php echo e(__('Print or save as PDF')); ?></button></div>
  <h1><?php echo e(__('Invoice')); ?> <?php echo e($invoice->number); ?></h1>
  <p><?php echo e(brand()->name()); ?><br><?php echo e(__('Issued')); ?>: <?php echo e($invoice->issued_at->format('j M Y')); ?></p>
  <p><strong><?php echo e(__('Billed to')); ?></strong><br><?php echo e($invoice->billed_to['name'] ?? ''); ?><br><?php echo e($invoice->billed_to['email'] ?? ''); ?><br><?php echo nl2br(e($invoice->billed_to['address'] ?? '')); ?><?php if(!empty($invoice->billed_to['tax_id'])): ?><br><?php echo e(__('Tax ID')); ?>: <?php echo e($invoice->billed_to['tax_id']); ?><?php endif; ?></p>
  <table><thead><tr><th><?php echo e(__('Description')); ?></th><th class="r"><?php echo e(__('Amount')); ?></th></tr></thead><tbody>
    <?php $__currentLoopData = $invoice->lines; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $l): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><tr><td><?php echo e($l['description']); ?></td><td class="r"><?php echo e(app(\App\Services\CurrencyService::class)->money()->format((int) $l['amount_minor'], $invoice->currency, false)); ?></td></tr><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    <tr><td><strong><?php echo e(__('Total paid')); ?></strong></td><td class="r"><strong><?php echo e(app(\App\Services\CurrencyService::class)->money()->format($invoice->amount_minor, $invoice->currency, false)); ?></strong></td></tr>
  </tbody></table>
</div><script src="<?php echo e(pz_asset('js/pagezo.js')); ?>" defer nonce="<?php echo e($cspNonce ?? ''); ?>"></script></body></html>
<?php /**PATH C:\Users\Admin\Desktop\pagezo\resources\views/app/invoice.blade.php ENDPATH**/ ?>