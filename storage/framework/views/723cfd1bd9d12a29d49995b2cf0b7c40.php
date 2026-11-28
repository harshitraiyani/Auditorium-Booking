<?php $__env->startSection('content'); ?>
<h4 class="mb-3">My Payments</h4>
<table class="table table-bordered align-middle">
    <thead><tr><th>#</th><th>Booking</th><th>Amount</th><th>Date</th><th>Method</th></tr></thead>
    <tbody>
    <?php $__empty_1 = true; $__currentLoopData = $payments; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
        <tr>
            <td><?php echo e($p->id); ?></td>
            <td>#<?php echo e($p->booking->id); ?> - <?php echo e($p->booking->event_name); ?></td>
            <td><?php echo e(number_format($p->amount, 2)); ?></td>
            <td><?php echo e($p->payment_date); ?></td>
            <td><?php echo e(ucfirst(str_replace('_', ' ', $p->method))); ?></td>
        </tr>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
        <tr><td colspan="5" class="text-center">No payments yet. Payments are recorded by the admin.</td></tr>
    <?php endif; ?>
    </tbody>
</table>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.portal', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\laragon\www\auditorium-booking\resources\views/portal/payments.blade.php ENDPATH**/ ?>