<form class="panel sprint-form" action="<?php echo e($sprint ? route('sprints.update', $sprint) : route('sprints.store')); ?>" method="POST">
    <?php echo csrf_field(); ?>
    <?php if($sprint): ?>
        <?php echo method_field('PUT'); ?>
    <?php endif; ?>

    <div class="form-section-title"><span>01</span><div><h2>Sprint details</h2><p>Give this sprint a name your team will recognize.</p></div></div>
    <div class="field <?php $__errorArgs = ['name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> has-error <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>">
        <label for="name">Sprint name <span class="required">*</span></label>
        <input id="name" name="name" type="text" value="<?php echo e(old('name', $sprint?->name)); ?>" placeholder="e.g. Checkout experience" maxlength="255" required autofocus aria-invalid="<?php echo e($errors->has('name') ? 'true' : 'false'); ?>">
        <?php $__errorArgs = ['name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><p class="field-error"><?php echo e($message); ?></p><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
    </div>
    <div class="field <?php $__errorArgs = ['goal'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> has-error <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>">
        <label for="goal">Sprint goal <span class="optional">Optional</span></label>
        <textarea id="goal" name="goal" rows="4" maxlength="5000" placeholder="What outcome should the team achieve by the end of this sprint?" aria-invalid="<?php echo e($errors->has('goal') ? 'true' : 'false'); ?>"><?php echo e(old('goal', $sprint?->goal)); ?></textarea>
        <span class="field-hint">A shared goal helps everyone stay focused on the outcome.</span>
        <?php $__errorArgs = ['goal'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><p class="field-error"><?php echo e($message); ?></p><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
    </div>

    <div class="form-section-title section-spaced"><span>02</span><div><h2>Timeline &amp; status</h2><p>Choose when your team will work on this sprint.</p></div></div>
    <div class="field-grid">
        <div class="field <?php $__errorArgs = ['starts_on'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> has-error <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>">
            <label for="starts_on">Start date <span class="required">*</span></label>
            <input id="starts_on" name="starts_on" type="date" value="<?php echo e(old('starts_on', $sprint?->starts_on?->format('Y-m-d'))); ?>" required aria-invalid="<?php echo e($errors->has('starts_on') ? 'true' : 'false'); ?>">
            <?php $__errorArgs = ['starts_on'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><p class="field-error"><?php echo e($message); ?></p><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
        </div>
        <div class="field <?php $__errorArgs = ['ends_on'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> has-error <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>">
            <label for="ends_on">End date <span class="required">*</span></label>
            <input id="ends_on" name="ends_on" type="date" value="<?php echo e(old('ends_on', $sprint?->ends_on?->format('Y-m-d'))); ?>" required aria-invalid="<?php echo e($errors->has('ends_on') ? 'true' : 'false'); ?>">
            <?php $__errorArgs = ['ends_on'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><p class="field-error"><?php echo e($message); ?></p><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
        </div>
    </div>
    <div class="field status-field <?php $__errorArgs = ['status'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> has-error <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>">
        <label for="status">Status <span class="required">*</span></label>
        <select id="status" name="status" required aria-invalid="<?php echo e($errors->has('status') ? 'true' : 'false'); ?>">
            <?php $__currentLoopData = ['planned' => 'Planned', 'active' => 'Active', 'completed' => 'Completed']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $value => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <option value="<?php echo e($value); ?>" <?php if(old('status', $sprint?->status ?? 'planned') === $value): echo 'selected'; endif; ?>><?php echo e($label); ?></option>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </select>
        <?php $__errorArgs = ['status'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><p class="field-error"><?php echo e($message); ?></p><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
    </div>

    <div class="form-actions">
        <a class="button button-quiet" href="<?php echo e($sprint ? route('sprints.show', $sprint) : route('sprints.index')); ?>">Cancel</a>
        <button class="button button-primary" type="submit"><?php echo e($submitLabel); ?> <span aria-hidden="true">→</span></button>
    </div>
</form>
<?php if($errors->any()): ?>
    <div class="validation-summary" role="alert">Please review the highlighted fields and try again.</div>
<?php endif; ?>
<?php /**PATH C:\xampp\htdocs\laravel\project7352\resources\views/sprints/form.blade.php ENDPATH**/ ?>