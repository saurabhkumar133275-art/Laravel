

<?php $__env->startSection('title', 'Edit sprint'); ?>

<?php $__env->startSection('content'); ?>
    <div class="sprint-form-page">
        <div class="breadcrumb"><a href="<?php echo e(route('sprints.index')); ?>">Sprints</a><span>/</span><a href="<?php echo e(route('sprints.show', $sprint)); ?>"><?php echo e($sprint->name); ?></a><span>/</span><span>Edit</span></div>
        <section class="form-heading">
            <div class="heading-icon">✎</div>
            <div><p class="eyebrow">KEEP IT CURRENT</p><h1>Edit sprint</h1><p class="page-description">Update the sprint details as plans evolve.</p></div>
        </section>
        <?php echo $__env->make('sprints.form', ['sprint' => $sprint, 'submitLabel' => 'Save changes'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\laravel\project7352\resources\views/sprints/edit.blade.php ENDPATH**/ ?>