<?php $__env->startSection('content'); ?>
<div class="d-flex justify-content-between mb-3">
    <h4>All Auditoriums</h4>
    <a href="<?php echo e(route('auditoriums.create')); ?>" class="btn btn-primary">+ New Auditorium</a>
</div>
<table class="table table-bordered">
    <thead><tr><th>#</th><th>Name</th><th>Capacity</th><th>Location</th><th>Price / Hour</th><th>Bookings</th><th>Action</th></tr></thead>
    <tbody>
    <?php $__empty_1 = true; $__currentLoopData = $auditoriums; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $auditorium): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
        <tr>
            <td><?php echo e($auditorium->id); ?></td>
            <td><?php echo e($auditorium->name); ?></td>
            <td><?php echo e($auditorium->capacity); ?></td>
            <td><?php echo e($auditorium->location); ?></td>
            <td><?php echo e(number_format($auditorium->price_per_hour, 2)); ?></td>
            <td><?php echo e($auditorium->bookings_count); ?></td>
            <td>
                <a href="<?php echo e(route('auditoriums.edit', $auditorium)); ?>" class="btn btn-sm btn-warning">Edit</a>
                <form action="<?php echo e(route('auditoriums.destroy', $auditorium)); ?>" method="POST" class="d-inline"
                      onsubmit="return confirm('Delete this record?')">
                    <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                    <button class="btn btn-sm btn-danger">Delete</button>
                </form>
            </td>
        </tr>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
        <tr><td colspan="7" class="text-center">No records found</td></tr>
    <?php endif; ?>
    </tbody>
</table>
<?php echo e($auditoriums->links()); ?>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\laragon\www\auditorium-booking\resources\views/auditoriums/index.blade.php ENDPATH**/ ?>