<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Auditorium Booking - Customer Portal</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-primary mb-4">
    <div class="container">
        <a class="navbar-brand" href="<?php echo e(route('home')); ?>">Auditorium Booking</a>
        <?php if(auth()->guard('customer')->check()): ?>
            <ul class="navbar-nav flex-row flex-wrap gap-3 me-auto ms-4">
                <li class="nav-item"><a class="nav-link" href="<?php echo e(route('portal.home')); ?>">My Bookings</a></li>
                <li class="nav-item"><a class="nav-link" href="<?php echo e(route('portal.auditoriums')); ?>">Auditoriums</a></li>
                <li class="nav-item"><a class="nav-link" href="<?php echo e(route('portal.availability')); ?>">Check Availability</a></li>
                <li class="nav-item"><a class="nav-link" href="<?php echo e(route('portal.bookings.create')); ?>">Request Booking</a></li>
                <li class="nav-item"><a class="nav-link" href="<?php echo e(route('portal.payments')); ?>">My Payments</a></li>
            </ul>
            <span class="navbar-text me-3"><?php echo e(auth('customer')->user()->name); ?></span>
            <form action="<?php echo e(route('portal.logout')); ?>" method="POST">
                <?php echo csrf_field(); ?>
                <button class="btn btn-sm btn-outline-light">Logout</button>
            </form>
        <?php endif; ?>
    </div>
</nav>

<div class="container">
    <?php if(session('success')): ?>
        <div class="alert alert-success"><?php echo e(session('success')); ?></div>
    <?php endif; ?>
    <?php if(session('error')): ?>
        <div class="alert alert-danger"><?php echo e(session('error')); ?></div>
    <?php endif; ?>

    <?php echo $__env->yieldContent('content'); ?>
</div>
</body>
</html>
<?php /**PATH C:\laragon\www\auditorium-booking\resources\views/layouts/portal.blade.php ENDPATH**/ ?>