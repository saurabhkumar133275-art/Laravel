

<?php $__env->startSection('title', 'All Sprints'); ?>

<?php $__env->startSection('content'); ?>
    <section class="page-heading">
        <div>
            <p class="eyebrow">TEAM OPERATIONS</p>
            <h1>All Sprints</h1>
            <p class="page-description">Keep delivery on track, one sprint at a time.</p>
        </div>
        <a class="button button-primary" href="<?php echo e(route('sprints.create')); ?>">＋ Create New Sprint</a>
    </section>

    <section class="toolbar">
        <form class="filter-form" method="GET" action="<?php echo e(route('sprints.index')); ?>">
            <label class="search-box" for="sprint-search">
                <span>⌕</span>
                <input id="sprint-search" type="search" name="search" value="<?php echo e(request('search')); ?>" placeholder="Search sprint name or goal">
            </label>

            <label class="select-box" for="status-filter">
                <span>Status</span>
                <select id="status-filter" name="status">
                    <option value="all" <?php echo e(request('status') === 'all' || ! request('status') ? 'selected' : ''); ?>>All</option>
                    <option value="planned" <?php echo e(request('status') === 'planned' ? 'selected' : ''); ?>>Planned</option>
                    <option value="active" <?php echo e(request('status') === 'active' ? 'selected' : ''); ?>>Active</option>
                    <option value="completed" <?php echo e(request('status') === 'completed' ? 'selected' : ''); ?>>Completed</option>
                </select>
            </label>

            <button class="button button-primary button-small" type="submit">Apply</button>

            <?php if(request()->has('search') || (request('status') && request('status') !== 'all')): ?>
                <a class="button button-quiet button-small" href="<?php echo e(route('sprints.index')); ?>">Clear</a>
            <?php endif; ?>
        </form>
    </section>

    <section class="panel">
        <div class="panel-heading">
            <div>
                <h2>Sprint overview</h2>
                <p>Tracked work across sprint status categories</p>
            </div>
            <span class="count-pill"><?php echo e($sprints->total()); ?> total</span>
        </div>

        <?php if($sprints->isEmpty()): ?>
            <div class="empty-state">
                <div class="empty-icon">＋</div>
                <h3>No matching sprints</h3>
                <p>Try a different keyword or create your first sprint to get your delivery plan started.</p>
                <a class="button button-primary" href="<?php echo e(route('sprints.create')); ?>">Create Sprint</a>
            </div>
        <?php else: ?>
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Sprint Name</th>
                            <th>Sprint Goal</th>
                            <th>Start Date</th>
                            <th>End Date</th>
                            <th>Status</th>
                            <th class="actions-heading">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $__currentLoopData = $sprints; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $sprint): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <tr>
                                <td>#<?php echo e($sprint->id); ?></td>
                                <td>
                                    <a class="sprint-name" href="<?php echo e(route('sprints.show', $sprint)); ?>"><?php echo e($sprint->name); ?></a>
                                </td>
                                <td>
                                    <span class="sprint-goal"><?php echo e($sprint->goal ?: 'No goal specified'); ?></span>
                                </td>
                                <td><?php echo e($sprint->starts_on->format('M d, Y')); ?></td>
                                <td><?php echo e($sprint->ends_on->format('M d, Y')); ?></td>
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

            <?php if($sprints->hasPages()): ?>
                <div class="pagination-wrap">
                    <?php echo e($sprints->links()); ?>

                </div>
            <?php endif; ?>
        <?php endif; ?>
    </section>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\laravel\project7352\resources\views/sprints/index.blade.php ENDPATH**/ ?>