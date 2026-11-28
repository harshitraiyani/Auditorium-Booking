<?php $__env->startSection('content'); ?>
<div class="d-flex justify-content-between mb-3">
    <h4>All Bookings</h4>
    <a href="<?php echo e(route('bookings.create')); ?>" class="btn btn-primary">+ New Booking</a>
</div>
<div class="table-responsive">
<table class="table table-bordered table-sm align-middle">
    <thead><tr>
        <th>#</th><th>Customer</th><th>Auditorium</th><th>Event</th><th>Date</th><th>Time</th>
        <th>Guests</th><th>Amount</th><th>Paid</th><th>Status</th><th>Action</th>
    </tr></thead>
    <tbody>
    <?php $__empty_1 = true; $__currentLoopData = $bookings; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $b): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
        <tr>
            <td><?php echo e($b->id); ?></td>
            <td><?php echo e($b->customer->name); ?></td>
            <td><?php echo e($b->auditorium->name); ?></td>
            <td><?php echo e($b->event_name); ?><br><small class="text-muted"><?php echo e($b->eventType->name); ?></small></td>
            <td><?php echo e($b->event_date); ?></td>
            <td><?php echo e(substr($b->start_time, 0, 5)); ?> - <?php echo e(substr($b->end_time, 0, 5)); ?></td>
            <td><?php echo e($b->attendees); ?></td>
            <td><?php echo e(number_format($b->total_amount, 2)); ?></td>
            <td><?php echo e(number_format($b->paid_amount, 2)); ?></td>
            <td>
                <span class="badge bg-<?php echo e(['pending' => 'warning', 'confirmed' => 'success', 'cancelled' => 'secondary'][$b->status]); ?>">
                    <?php echo e(ucfirst($b->status)); ?>

                </span>
            </td>
            <td>
                <a href="<?php echo e(route('bookings.edit', $b)); ?>" class="btn btn-sm btn-warning">Edit</a>
                <form action="<?php echo e(route('bookings.destroy', $b)); ?>" method="POST" class="d-inline"
                      onsubmit="return confirm('Delete this booking and its payments?')">
                    <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                    <button class="btn btn-sm btn-danger">Delete</button>
                </form>
            </td>
        </tr>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
        <tr><td colspan="11" class="text-center">No bookings found</td></tr>
    <?php endif; ?>
    </tbody>
</table>
</div>
<?php echo e($bookings->links()); ?>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\laragon\www\auditorium-booking\resources\views/bookings/index.blade.php ENDPATH**/ ?>