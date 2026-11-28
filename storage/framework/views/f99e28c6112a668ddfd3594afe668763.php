

<?php $__env->startSection('title', 'Reports'); ?>

<?php $__env->startSection('content'); ?>
    <section class="page-heading">
        <div>
            <p class="eyebrow">INSIGHT CENTER</p>
            <h1>Reports</h1>
            <p class="page-description">Measure monthly sprint momentum, delivery health and features.</p>
        </div>
    </section>

    <section class="toolbar">
        <form class="filter-form" method="GET" action="<?php echo e(route('reports')); ?>">
            <label class="select-box" for="month-filter">
                <span>Month</span>
                <input id="month-filter" type="month" name="month" value="<?php echo e($selectedMonth); ?>">
            </label>
            <button class="button button-primary button-small" type="submit">View Report</button>
            <?php if($selectedMonth !== now()->format('Y-m')): ?>
                <a class="button button-quiet button-small" href="<?php echo e(route('reports')); ?>">Current Month</a>
            <?php endif; ?>
        </form>
    </section>

    <section class="stats-grid compact-grid">
        <article class="stat-card stat-violet">
            <span class="stat-icon">◎</span>
            <div>
                <p>Total Sprints</p>
                <strong><?php echo e($stats['total']); ?></strong>
            </div>
        </article>

        <article class="stat-card stat-amber">
            <span class="stat-icon">◌</span>
            <div>
                <p>Planned</p>
                <strong><?php echo e($stats['planned']); ?></strong>
            </div>
        </article>

        <article class="stat-card stat-green">
            <span class="stat-icon">◔</span>
            <div>
                <p>Active</p>
                <strong><?php echo e($stats['active']); ?></strong>
            </div>
        </article>

        <article class="stat-card stat-blue">
            <span class="stat-icon">▣</span>
            <div>
                <p>Completed</p>
                <strong><?php echo e($stats['completed']); ?></strong>
            </div>
        </article>
    </section>

    <section class="panel">
        <div class="panel-heading">
            <div>
                <h2><?php echo e($monthLabel); ?> Sprint Report</h2>
                <p>Sprint-wise feature and goal details</p>
            </div>
            <span class="count-pill"><?php echo e($stats['total']); ?> sprints</span>
        </div>

        <?php if($monthlySprints->isEmpty()): ?>
            <div class="empty-state">
                <div class="empty-icon">◷</div>
                <h3>No sprints in <?php echo e($monthLabel); ?></h3>
                <p>Select another month or create a sprint that starts in this month.</p>
            </div>
        <?php else: ?>
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>Sprint</th>
                            <th>Feature / Goal</th>
                            <th>Dates</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $__currentLoopData = $monthlySprints; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $sprint): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <tr>
                                <td>
                                    <a class="sprint-name" href="<?php echo e(route('sprints.show', $sprint)); ?>"><?php echo e($sprint->name); ?></a>
                                </td>
                                <td>
                                    <span class="sprint-goal"><?php echo e($sprint->goal ?: 'No feature or goal specified'); ?></span>
                                </td>
                                <td class="timeline">
                                    <span><?php echo e($sprint->starts_on->format('M j')); ?></span>
                                    <span class="date-arrow">→</span>
                                    <span><?php echo e($sprint->ends_on->format('M j, Y')); ?></span>
                                </td>
                                <td><span class="status status-<?php echo e($sprint->status); ?>"><?php echo e(ucfirst($sprint->status)); ?></span></td>
                            </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </section>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\laravel\project7352\resources\views/reports/index.blade.php ENDPATH**/ ?>