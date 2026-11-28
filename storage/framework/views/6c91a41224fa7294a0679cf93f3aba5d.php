

<?php $__env->startSection('title', 'Dashboard'); ?>

<?php $__env->startSection('content'); ?>
    <section class="page-heading">
        <div>
            <p class="eyebrow">SPRINT INSIGHTS</p>
            <h1>Dashboard</h1>
            <p class="page-description">Track your sprints. Deliver better, faster.</p>
        </div>
        <a class="button button-primary" href="<?php echo e(route('sprints.create')); ?>">＋ Create New Sprint</a>
    </section>

    <?php
        $totalSprints = \App\Models\Sprint::count();
        $plannedSprints = \App\Models\Sprint::where('status', 'planned')->count();
        $activeSprints = \App\Models\Sprint::where('status', 'active')->count();
        $completedSprints = \App\Models\Sprint::where('status', 'completed')->count();
        $total = max($totalSprints, 1);
    ?>

    <section class="stats-grid" aria-label="Sprint statistics">
        <article class="stat-card stat-violet">
            <span class="stat-icon">◷</span>
            <div>
                <p>Total Sprints</p>
                <strong><?php echo e($totalSprints); ?></strong>
            </div>
        </article>

        <article class="stat-card stat-amber">
            <span class="stat-icon">◌</span>
            <div>
                <p>Planned Sprints</p>
                <strong><?php echo e($plannedSprints); ?></strong>
            </div>
        </article>

        <article class="stat-card stat-green">
            <span class="stat-icon">✓</span>
            <div>
                <p>Active Sprints</p>
                <strong><?php echo e($activeSprints); ?></strong>
            </div>
        </article>

        <article class="stat-card stat-blue">
            <span class="stat-icon">▣</span>
            <div>
                <p>Completed Sprints</p>
                <strong><?php echo e($completedSprints); ?></strong>
            </div>
        </article>
    </section>

    <section class="dashboard-grid">
        <article class="panel panel-strong">
            <div class="panel-heading">
                <div>
                    <h2>Sprint progress overview</h2>
                    <p>Current sprint mix across your workspace</p>
                </div>
            </div>

            <div class="progress-stack">
                <div class="progress-row">
                    <div class="progress-labels">
                        <span>Planned</span>
                        <strong><?php echo e($plannedSprints); ?></strong>
                    </div>
                    <div class="progress-bar"><span style="width: <?php echo e(($plannedSprints / $total) * 100); ?>%"></span></div>
                </div>

                <div class="progress-row">
                    <div class="progress-labels">
                        <span>Active</span>
                        <strong><?php echo e($activeSprints); ?></strong>
                    </div>
                    <div class="progress-bar green"><span style="width: <?php echo e(($activeSprints / $total) * 100); ?>%"></span></div>
                </div>

                <div class="progress-row">
                    <div class="progress-labels">
                        <span>Completed</span>
                        <strong><?php echo e($completedSprints); ?></strong>
                    </div>
                    <div class="progress-bar blue"><span style="width: <?php echo e(($completedSprints / $total) * 100); ?>%"></span></div>
                </div>
            </div>
        </article>

        <article class="panel panel-strong">
            <div class="panel-heading">
                <div>
                    <h2>Delivery focus</h2>
                    <p>Momentum at a glance</p>
                </div>
            </div>

            <div class="focus-list">
                <div class="focus-item">
                    <span class="focus-badge focus-violet">P</span>
                    <div>
                        <strong><?php echo e($plannedSprints); ?> planned</strong>
                        <small>Upcoming sprint work</small>
                    </div>
                </div>
                <div class="focus-item">
                    <span class="focus-badge focus-green">A</span>
                    <div>
                        <strong><?php echo e($activeSprints); ?> active</strong>
                        <small>Currently in motion</small>
                    </div>
                </div>
                <div class="focus-item">
                    <span class="focus-badge focus-blue">C</span>
                    <div>
                        <strong><?php echo e($completedSprints); ?> completed</strong>
                        <small>Successfully shipped</small>
                    </div>
                </div>
            </div>
        </article>
    </section>

    <section class="panel">
        <div class="panel-heading">
            <div>
                <h2>Recent Sprints</h2>
                <p>Latest sprint activity in your workspace</p>
            </div>
            <a class="link-quiet" href="<?php echo e(route('sprints.index')); ?>">View All</a>
        </div>

        <?php if($recentSprints->isEmpty()): ?>
            <div class="empty-state">
                <div class="empty-icon">＋</div>
                <h3>No sprints yet</h3>
                <p>Start by creating your first sprint and map the work that matters most.</p>
                <a class="button button-primary" href="<?php echo e(route('sprints.create')); ?>">Create your first sprint</a>
            </div>
        <?php else: ?>
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>Sprint</th>
                            <th>Goal</th>
                            <th>Dates</th>
                            <th>Status</th>
                            <th class="actions-heading">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $__currentLoopData = $recentSprints; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $sprint): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <tr>
                                <td>
                                    <a class="sprint-name" href="<?php echo e(route('sprints.show', $sprint)); ?>"><?php echo e($sprint->name); ?></a>
                                </td>
                                <td>
                                    <span class="sprint-goal"><?php echo e($sprint->goal ?: 'No specific goal added yet'); ?></span>
                                </td>
                                <td class="timeline">
                                    <span><?php echo e($sprint->starts_on->format('M j, Y')); ?></span>
                                    <span class="date-arrow">→</span>
                                    <span><?php echo e($sprint->ends_on->format('M j, Y')); ?></span>
                                </td>
                                <td><span class="status status-<?php echo e($sprint->status); ?>"><?php echo e(ucfirst($sprint->status)); ?></span></td>
                                <td>
                                    <div class="row-actions">
                                        <a href="<?php echo e(route('sprints.show', $sprint)); ?>">View</a>
                                        <a href="<?php echo e(route('sprints.edit', $sprint)); ?>">Edit</a>
                                        <form action="<?php echo e(route('sprints.destroy', $sprint)); ?>" method="POST" onsubmit="return confirm('Delete this sprint? This action cannot be undone.')">
                                            <?php echo csrf_field(); ?>
                                            <?php echo method_field('DELETE'); ?>
                                            <button class="link-danger" type="submit">Delete</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </section>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\laravel\project7352\resources\views/dashboard.blade.php ENDPATH**/ ?>