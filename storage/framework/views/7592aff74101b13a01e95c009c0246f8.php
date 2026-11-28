<!DOCTYPE html>
<html lang="<?php echo e(str_replace('_', '-', app()->getLocale())); ?>">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?php echo $__env->yieldContent('title', 'Sprintboard'); ?> · <?php echo e(config('app.name', 'Sprintboard')); ?></title>
    <meta name="description" content="Sprintboard agile sprint management system">
    <link rel="stylesheet" href="<?php echo e(asset('css/sprints.css')); ?>">
</head>
<body>
    <div class="app-shell">
        <aside class="sidebar" id="sidebar">
            <div class="brand-box">
                <div class="brand-mark">S</div>
                <div>
                    <div class="brand-name">Sprintboard</div>
                    <div class="brand-subtitle">Agile Sprint System</div>
                </div>
            </div>

            <nav class="sidebar-nav" aria-label="Sidebar navigation">
                <a class="nav-link <?php echo e(request()->routeIs('dashboard') ? 'active' : ''); ?>" href="<?php echo e(route('dashboard')); ?>">
                    <span class="nav-icon">⌂</span>
                    <span>Dashboard</span>
                </a>
                <a class="nav-link <?php echo e(request()->routeIs('sprints.index') || request()->routeIs('sprints.show') || request()->routeIs('sprints.edit') ? 'active' : ''); ?>" href="<?php echo e(route('sprints.index')); ?>">
                    <span class="nav-icon">◫</span>
                    <span>All Sprints</span>
                </a>
                <a class="nav-link <?php echo e(request()->routeIs('sprints.create') ? 'active' : ''); ?>" href="<?php echo e(route('sprints.create')); ?>">
                    <span class="nav-icon">＋</span>
                    <span>Create Sprint</span>
                </a>
                <a class="nav-link <?php echo e(request()->routeIs('reports') ? 'active' : ''); ?>" href="<?php echo e(route('reports')); ?>">
                    <span class="nav-icon">◔</span>
                    <span>Reports</span>
                </a>
                <a class="nav-link <?php echo e(request()->routeIs('settings') ? 'active' : ''); ?>" href="<?php echo e(route('settings')); ?>">
                    <span class="nav-icon">⚙</span>
                    <span>Settings</span>
                </a>
            </nav>

            <div class="sidebar-card">
                <p>Active sprint cycles</p>
                <strong><?php echo e(\App\Models\Sprint::count()); ?></strong>
                <span>Across your workspace</span>
            </div>
        </aside>

        <div class="app-main">
            <header class="topbar">
                <button type="button" class="mobile-menu-btn" aria-label="Toggle navigation" aria-expanded="false" data-sidebar-toggle>
                    ☰
                </button>

                <form class="topbar-search" method="GET" action="<?php echo e(route('sprints.index')); ?>" role="search">
                    <span class="search-icon">⌕</span>
                    <input type="search" name="search" aria-label="Search sprints" placeholder="Search sprint or goal" />
                </form>

                <div class="topbar-actions">
                    <a class="topbar-button button button-primary button-small" href="<?php echo e(route('sprints.create')); ?>">＋ <span>Create</span></a>
                    <form action="<?php echo e(route('logout')); ?>" method="POST">
                        <?php echo csrf_field(); ?>
                        <button class="button button-quiet button-small" type="submit">Sign out</button>
                    </form>
                </div>
            </header>

            <main class="page-shell">
                <?php if(session('success')): ?>
                    <div class="flash-success" role="status"><?php echo e(session('success')); ?></div>
                <?php endif; ?>

                <?php if(session('error')): ?>
                    <div class="flash-error" role="alert"><?php echo e(session('error')); ?></div>
                <?php endif; ?>

                <?php echo $__env->yieldContent('content'); ?>
            </main>
        </div>
    </div>

    <script>
        const toggleButton = document.querySelector('[data-sidebar-toggle]');
        const sidebar = document.getElementById('sidebar');

        if (toggleButton && sidebar) {
            toggleButton.addEventListener('click', () => {
                const isOpen = sidebar.classList.toggle('sidebar-open');
                toggleButton.setAttribute('aria-expanded', String(isOpen));
            });

            document.addEventListener('keydown', (event) => {
                if (event.key === 'Escape' && sidebar.classList.contains('sidebar-open')) {
                    sidebar.classList.remove('sidebar-open');
                    toggleButton.setAttribute('aria-expanded', 'false');
                }
            });
        }
    </script>
</body>
</html>
<?php /**PATH C:\xampp\htdocs\laravel\project7352\resources\views/layouts/app.blade.php ENDPATH**/ ?>