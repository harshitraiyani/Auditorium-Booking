<?php $__env->startSection('content'); ?>
<div class="d-flex justify-content-between mb-3">
    <h4>My Bookings</h4>
    <a href="<?php echo e(route('portal.bookings.create')); ?>" class="btn btn-primary">+ Request Booking</a>
</div>
<div class="table-responsive">
<table class="table table-bordered table-sm align-middle">
    <thead><tr>
        <th>#</th><th>Auditorium</th><th>Event</th><th>Date</th><th>Time</th>
        <th>Amount</th><th>Paid</th><th>Balance</th><th>Status</th><th>Action</th>
    </tr></thead>
    <tbody>
    <?php $__empty_1 = true; $__currentLoopData = $bookings; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $b): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
        <tr>
            <td><?php echo e($b->id); ?></td>
            <td><?php echo e($b->auditorium->name); ?></td>
            <td><?php echo e($b->event_name); ?><br><small class="text-muted"><?php echo e($b->eventType->name); ?></small></td>
            <td><?php echo e($b->event_date); ?></td>
            <td><?php echo e(substr($b->start_time, 0, 5)); ?> - <?php echo e(substr($b->end_time, 0, 5)); ?></td>
            <td><?php echo e(number_format($b->total_amount, 2)); ?></td>
            <td><?php echo e(number_format($b->paid_amount, 2)); ?></td>
            <td><?php echo e(number_format($b->balance, 2)); ?></td>
            <td>
                <span class="badge bg-<?php echo e(['pending' => 'warning', 'confirmed' => 'success', 'cancelled' => 'secondary'][$b->status]); ?>">
                    <?php echo e($b->status == 'pending' ? 'Pending (waiting for admin)' : ucfirst($b->status)); ?>

                </span>
            </td>
            <td>
                <?php if(in_array($b->status, ['pending', 'confirmed']) && $b->event_date >= date('Y-m-d')): ?>
                    <form action="<?php echo e(route('portal.bookings.cancel', $b)); ?>" method="POST"
                          onsubmit="return confirm('Cancel this booking?')">
                        <?php echo csrf_field(); ?>
                        <button class="btn btn-sm btn-danger">Cancel</button>
                    </form>
                <?php endif; ?>
            </td>
        </tr>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
        <tr><td colspan="10" class="text-center">You have no bookings yet</td></tr>
    <?php endif; ?>
    </tbody>
</table>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.portal', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\laragon\www\auditorium-booking\resources\views/portal/home.blade.php ENDPATH**/ ?>