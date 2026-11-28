<?php $__env->startSection('content'); ?>
<div class="d-flex justify-content-between mb-3">
    <h4>All Customers</h4>
    <a href="<?php echo e(route('customers.create')); ?>" class="btn btn-primary">+ New Customer</a>
</div>
<table class="table table-bordered">
    <thead><tr><th>#</th><th>Name</th><th>Email</th><th>Phone</th><th>Bookings</th><th>Action</th></tr></thead>
    <tbody>
    <?php $__empty_1 = true; $__currentLoopData = $customers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $customer): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
        <tr>
            <td><?php echo e($customer->id); ?></td>
            <td><?php echo e($customer->name); ?></td>
            <td><?php echo e($customer->email); ?></td>
            <td><?php echo e($customer->phone); ?></td>
            <td><?php echo e($customer->bookings_count); ?></td>
            <td>
                <a href="<?php echo e(route('customers.edit', $customer)); ?>" class="btn btn-sm btn-warning">Edit</a>
                <form action="<?php echo e(route('customers.destroy', $customer)); ?>" method="POST" class="d-inline"
                      onsubmit="return confirm('Delete this record?')">
                    <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                    <button class="btn btn-sm btn-danger">Delete</button>
                </form>
            </td>
        </tr>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
        <tr><td colspan="6" class="text-center">No records found</td></tr>
    <?php endif; ?>
    </tbody>
</table>
<?php echo e($customers->links()); ?>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\laragon\www\auditorium-booking\resources\views/customers/index.blade.php ENDPATH**/ ?>