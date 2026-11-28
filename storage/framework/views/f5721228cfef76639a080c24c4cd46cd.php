<?php $__env->startSection('content'); ?>
<h4>Booking Report</h4>

<form method="GET" action="<?php echo e(route('reports.index')); ?>" class="row g-3 mb-4">
    <div class="col-md-3">
        <label class="form-label">From</label>
        <input type="date" name="from" value="<?php echo e(request('from')); ?>"
               class="form-control <?php $__errorArgs = ['from'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>">
        <?php $__errorArgs = ['from'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="invalid-feedback"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
    </div>
    <div class="col-md-3">
        <label class="form-label">To</label>
        <input type="date" name="to" value="<?php echo e(request('to')); ?>"
               class="form-control <?php $__errorArgs = ['to'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>">
        <?php $__errorArgs = ['to'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="invalid-feedback"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
    </div>
    <div class="col-md-3">
        <label class="form-label">Status</label>
        <select name="status" class="form-select">
            <option value="">All</option>
            <?php $__currentLoopData = ['pending', 'confirmed', 'cancelled']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $s): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <option value="<?php echo e($s); ?>" <?php if(request('status') == $s): echo 'selected'; endif; ?>><?php echo e(ucfirst($s)); ?></option>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </select>
    </div>
    <div class="col-md-3 d-flex align-items-end">
        <button class="btn btn-primary me-2">Show</button>
        <a href="<?php echo e(route('reports.index')); ?>" class="btn btn-secondary">Reset</a>
    </div>
</form>

<table class="table table-bordered table-sm">
    <thead><tr>
        <th>#</th><th>Date</th><th>Customer</th><th>Auditorium</th><th>Event Type</th>
        <th>Status</th><th>Amount</th><th>Paid</th><th>Balance</th>
    </tr></thead>
    <tbody>
    <?php $__empty_1 = true; $__currentLoopData = $bookings; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $b): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
        <tr>
            <td><?php echo e($b->id); ?></td>
            <td><?php echo e($b->event_date); ?></td>
            <td><?php echo e($b->customer->name); ?></td>
            <td><?php echo e($b->auditorium->name); ?></td>
            <td><?php echo e($b->eventType->name); ?></td>
            <td><?php echo e(ucfirst($b->status)); ?></td>
            <td><?php echo e(number_format($b->total_amount, 2)); ?></td>
            <td><?php echo e(number_format($b->paid_amount, 2)); ?></td>
            <td><?php echo e(number_format($b->balance, 2)); ?></td>
        </tr>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
        <tr><td colspan="9" class="text-center">No bookings found</td></tr>
    <?php endif; ?>
    </tbody>
    <tfoot>
        <tr class="fw-bold">
            <td colspan="6" class="text-end">Total (<?php echo e($bookings->count()); ?> bookings)</td>
            <td><?php echo e(number_format($totalAmount, 2)); ?></td>
            <td><?php echo e(number_format($totalPaid, 2)); ?></td>
            <td><?php echo e(number_format($totalAmount - $totalPaid, 2)); ?></td>
        </tr>
    </tfoot>
</table>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\laragon\www\auditorium-booking\resources\views/reports/index.blade.php ENDPATH**/ ?>