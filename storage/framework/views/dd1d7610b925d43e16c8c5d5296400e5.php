<?php $__env->startSection('content'); ?>
<h4 class="mb-3">Check Availability</h4>
<form method="GET" action="<?php echo e(route('portal.availability')); ?>" class="row g-3 mb-4">
    <div class="col-md-5">
        <label class="form-label">Auditorium</label>
        <select name="auditorium_id" class="form-select <?php $__errorArgs = ['auditorium_id'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>">
            <option value="">-- Select --</option>
            <?php $__currentLoopData = $auditoriums; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $a): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <option value="<?php echo e($a->id); ?>" <?php if(request('auditorium_id') == $a->id): echo 'selected'; endif; ?>><?php echo e($a->name); ?></option>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </select>
        <?php $__errorArgs = ['auditorium_id'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="invalid-feedback"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
    </div>
    <div class="col-md-4">
        <label class="form-label">Date</label>
        <input type="date" name="date" value="<?php echo e(request('date')); ?>"
               class="form-control <?php $__errorArgs = ['date'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>">
        <?php $__errorArgs = ['date'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="invalid-feedback"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
    </div>
    <div class="col-md-3 d-flex align-items-end">
        <button class="btn btn-primary">Check</button>
    </div>
</form>

<?php if(! is_null($booked)): ?>
    <?php if($booked->isEmpty()): ?>
        <div class="alert alert-success">The auditorium is free for the whole day.</div>
    <?php else: ?>
        <p>Already booked time slots on <?php echo e(request('date')); ?>:</p>
        <table class="table table-bordered w-50">
            <thead><tr><th>Time</th><th>Status</th></tr></thead>
            <tbody>
            <?php $__currentLoopData = $booked; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $b): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <tr>
                    <td><?php echo e(substr($b->start_time, 0, 5)); ?> - <?php echo e(substr($b->end_time, 0, 5)); ?></td>
                    <td><?php echo e(ucfirst($b->status)); ?></td>
                </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </tbody>
        </table>
    <?php endif; ?>
<?php endif; ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.portal', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\laragon\www\auditorium-booking\resources\views/portal/availability.blade.php ENDPATH**/ ?>