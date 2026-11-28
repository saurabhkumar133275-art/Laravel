

<?php $__env->startSection('title', 'Plan a sprint'); ?>

<?php $__env->startSection('content'); ?>
    <div class="sprint-form-page">
        <div class="breadcrumb"><a href="<?php echo e(route('sprints.index')); ?>">Sprints</a><span>/</span><span>New sprint</span></div>
        <section class="form-heading">
            <div class="heading-icon">✳</div>
            <div><p class="eyebrow">MAKE IT COUNT</p><h1>Plan a sprint</h1><p class="page-description">Set a clear goal and give your team a timeline.</p></div>
        </section>
        <?php echo $__env->make('sprints.form', ['sprint' => null, 'submitLabel' => 'Create sprint'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\laravel\project7352\resources\views/sprints/create.blade.php ENDPATH**/ ?>