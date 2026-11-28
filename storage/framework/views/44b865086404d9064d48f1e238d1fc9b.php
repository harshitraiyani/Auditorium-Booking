<?php $__env->startSection('content'); ?>
<div class="d-flex justify-content-between mb-3">
    <h4>All Payments</h4>
    <a href="<?php echo e(route('payments.create')); ?>" class="btn btn-primary">+ New Payment</a>
</div>
<table class="table table-bordered align-middle">
    <thead><tr>
        <th>#</th><th>Booking</th><th>Customer</th><th>Amount</th><th>Date</th><th>Method</th><th>Action</th>
    </tr></thead>
    <tbody>
    <?php $__empty_1 = true; $__currentLoopData = $payments; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
        <tr>
            <td><?php echo e($p->id); ?></td>
            <td>#<?php echo e($p->booking->id); ?> - <?php echo e($p->booking->event_name); ?></td>
            <td><?php echo e($p->booking->customer->name); ?></td>
            <td><?php echo e(number_format($p->amount, 2)); ?></td>
            <td><?php echo e($p->payment_date); ?></td>
            <td><?php echo e(ucfirst(str_replace('_', ' ', $p->method))); ?></td>
            <td>
                <a href="<?php echo e(route('payments.edit', $p)); ?>" class="btn btn-sm btn-warning">Edit</a>
                <form action="<?php echo e(route('payments.destroy', $p)); ?>" method="POST" class="d-inline"
                      onsubmit="return confirm('Delete this payment?')">
                    <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                    <button class="btn btn-sm btn-danger">Delete</button>
                </form>
            </td>
        </tr>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
        <tr><td colspan="7" class="text-center">No payments found</td></tr>
    <?php endif; ?>
    </tbody>
</table>
<?php echo e($payments->links()); ?>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\laragon\www\auditorium-booking\resources\views/payments/index.blade.php ENDPATH**/ ?>