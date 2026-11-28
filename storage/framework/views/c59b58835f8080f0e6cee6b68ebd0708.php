<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Auditorium Booking</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4">
    <div class="container">
        <a class="navbar-brand" href="<?php echo e(route('home')); ?>">Auditorium Booking</a>
        <?php if(auth()->guard()->check()): ?>
            <ul class="navbar-nav flex-row flex-wrap gap-3 me-auto ms-4">
                <li class="nav-item"><a class="nav-link" href="<?php echo e(route('bookings.index')); ?>">Bookings</a></li>
                <li class="nav-item"><a class="nav-link" href="<?php echo e(route('customers.index')); ?>">Customers</a></li>
                <li class="nav-item"><a class="nav-link" href="<?php echo e(route('auditoriums.index')); ?>">Auditoriums</a></li>
                <li class="nav-item"><a class="nav-link" href="<?php echo e(route('event-types.index')); ?>">Event Types</a></li>
                <li class="nav-item"><a class="nav-link" href="<?php echo e(route('payments.index')); ?>">Payments</a></li>
                <li class="nav-item"><a class="nav-link" href="<?php echo e(route('reports.index')); ?>">Reports</a></li>
            </ul>
            <form action="<?php echo e(route('logout')); ?>" method="POST">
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
<?php /**PATH C:\laragon\www\auditorium-booking\resources\views/layouts/app.blade.php ENDPATH**/ ?>