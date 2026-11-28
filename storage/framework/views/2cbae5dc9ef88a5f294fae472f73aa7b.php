

<?php $__env->startSection('title', $sprint->name); ?>

<?php $__env->startSection('content'); ?>
    <div class="breadcrumb"><a href="<?php echo e(route('sprints.index')); ?>">Sprints</a><span>/</span><span><?php echo e($sprint->name); ?></span></div>

    <section class="detail-heading">
        <div>
            <p class="eyebrow">SPRINT DETAILS</p>
            <h1><?php echo e($sprint->name); ?></h1>
            <span class="status status-<?php echo e($sprint->status); ?>"><?php echo e(ucfirst($sprint->status)); ?></span>
        </div>
        <div class="detail-actions">
            <a class="button button-quiet" href="<?php echo e(route('sprints.index')); ?>">Back to Sprints</a>
            <a class="button button-primary" href="<?php echo e(route('sprints.edit', $sprint)); ?>">Edit Sprint</a>
            <form action="<?php echo e(route('sprints.destroy', $sprint)); ?>" method="POST" onsubmit="return confirm('Delete <?php echo e($sprint->name); ?>? This action cannot be undone.')">
                <?php echo csrf_field(); ?>
                <?php echo method_field('DELETE'); ?>
                <button class="button button-danger" type="submit">Delete</button>
            </form>
        </div>
    </section>

    <section class="panel detail-panel">
        <div class="detail-block">
            <span class="detail-label">SPRINT GOAL</span>
            <p class="detail-goal"><?php echo e($sprint->goal ?: 'No goal has been set for this sprint.'); ?></p>
        </div>

        <div class="detail-grid">
            <div class="detail-block">
                <span class="detail-label">START DATE</span>
                <strong><?php echo e($sprint->starts_on->format('F j, Y')); ?></strong>
            </div>

            <div class="detail-block">
                <span class="detail-label">END DATE</span>
                <strong><?php echo e($sprint->ends_on->format('F j, Y')); ?></strong>
            </div>
        </div>

        <div class="detail-meta">
            Created <?php echo e($sprint->created_at->format('F j, Y')); ?> · Last updated <?php echo e($sprint->updated_at->diffForHumans()); ?>

        </div>
    </section>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\laravel\project7352\resources\views/sprints/show.blade.php ENDPATH**/ ?>