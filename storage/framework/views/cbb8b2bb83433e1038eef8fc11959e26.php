<?php $__env->startSection('content'); ?>
<div class="d-flex justify-content-between mb-3">
    <h4>All Event Types</h4>
    <a href="<?php echo e(route('event-types.create')); ?>" class="btn btn-primary">+ New Event Type</a>
</div>
<table class="table table-bordered">
    <thead><tr><th>#</th><th>Name</th><th>Description</th><th>Bookings</th><th>Action</th></tr></thead>
    <tbody>
    <?php $__empty_1 = true; $__currentLoopData = $eventTypes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $eventType): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
        <tr>
            <td><?php echo e($eventType->id); ?></td>
            <td><?php echo e($eventType->name); ?></td>
            <td><?php echo e($eventType->description); ?></td>
            <td><?php echo e($eventType->bookings_count); ?></td>
            <td>
                <a href="<?php echo e(route('event-types.edit', $eventType)); ?>" class="btn btn-sm btn-warning">Edit</a>
                <form action="<?php echo e(route('event-types.destroy', $eventType)); ?>" method="POST" class="d-inline"
                      onsubmit="return confirm('Delete this record?')">
                    <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                    <button class="btn btn-sm btn-danger">Delete</button>
                </form>
            </td>
        </tr>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
        <tr><td colspan="5" class="text-center">No records found</td></tr>
    <?php endif; ?>
    </tbody>
</table>
<?php echo e($eventTypes->links()); ?>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\laragon\www\auditorium-booking\resources\views/event_types/index.blade.php ENDPATH**/ ?>