<?php $__env->startSection('content'); ?>
<div class="text-center mb-4">
    <h2>Auditorium Booking System</h2>
    <p class="text-muted">Book an auditorium for your event, or manage the bookings as admin.</p>
</div>
<div class="row justify-content-center g-4">
    <div class="col-md-5">
        <div class="card h-100">
            <div class="card-body text-center">
                <h5 class="card-title">Customer Portal</h5>
                <p class="card-text">Check availability, send a booking request and see your bookings and payments.</p>
                <a href="<?php echo e(route('portal.login')); ?>" class="btn btn-primary">Customer Login</a>
                <a href="<?php echo e(route('portal.register')); ?>" class="btn btn-outline-primary">Register</a>
            </div>
        </div>
    </div>
    <div class="col-md-5">
        <div class="card h-100">
            <div class="card-body text-center">
                <h5 class="card-title">Admin Panel</h5>
                <p class="card-text">Manage customers, auditoriums, event types, bookings, payments and reports.</p>
                <a href="<?php echo e(route('login')); ?>" class="btn btn-dark">Admin Login</a>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\laragon\www\auditorium-booking\resources\views/home.blade.php ENDPATH**/ ?>