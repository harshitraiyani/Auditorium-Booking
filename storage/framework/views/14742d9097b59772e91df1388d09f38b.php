<?php
    $fields = [
        ['name', 'Name', 'text'],
        ['email', 'Email', 'email'],
        ['phone', 'Phone', 'text'],
        ['address', 'Address', 'text'],
        ['password', 'Portal Password (optional, min 6)', 'password'],
    ];
?>

<div class="row g-3">
    <?php $__currentLoopData = $fields; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as [$field, $label, $type]): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <div class="col-md-6">
            <label class="form-label"><?php echo e($label); ?></label>
            <input type="<?php echo e($type); ?>" name="<?php echo e($field); ?>" step="any"
                   class="form-control <?php $__errorArgs = [$field];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                   <?php if($type !== 'password'): ?> value="<?php echo e(old($field, $customer->$field ?? '')); ?>" <?php endif; ?>>
            <?php $__errorArgs = [$field];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="invalid-feedback"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
        </div>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
</div>
<button class="btn btn-success mt-3">Save</button>
<a href="<?php echo e(route('customers.index')); ?>" class="btn btn-secondary mt-3">Back</a>
<?php /**PATH C:\laragon\www\auditorium-booking\resources\views/customers/_form.blade.php ENDPATH**/ ?>