<?php $__env->startSection('content'); ?>
<h4 class="mb-3">Auditoriums</h4>
<div class="row g-3">
    <?php $__currentLoopData = $auditoriums; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $a): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <div class="col-md-6">
            <div class="card h-100">
                <div class="card-body">
                    <h5 class="card-title"><?php echo e($a->name); ?></h5>
                    <p class="card-text mb-1">Capacity: <b><?php echo e($a->capacity); ?></b> people</p>
                    <p class="card-text mb-1">Price: <b><?php echo e(number_format($a->price_per_hour, 2)); ?></b> per hour</p>
                    <?php if($a->location): ?><p class="card-text mb-1">Location: <?php echo e($a->location); ?></p><?php endif; ?>
                    <?php if($a->description): ?><p class="card-text text-muted"><?php echo e($a->description); ?></p><?php endif; ?>
                    <a href="<?php echo e(route('portal.availability', ['auditorium_id' => $a->id])); ?>" class="btn btn-sm btn-outline-primary">Check availability</a>
                    <a href="<?php echo e(route('portal.bookings.create', ['auditorium_id' => $a->id])); ?>" class="btn btn-sm btn-primary">Request booking</a>
                </div>
            </div>
        </div>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.portal', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\laragon\www\auditorium-booking\resources\views/portal/auditoriums.blade.php ENDPATH**/ ?>