
<?php
// require_once __DIR__ . '/includes/auth_check.php';
require_once __DIR__ . '/includes/header.php';
?>

<div class="d-flex vh-100 overflow-hidden">

    <!-- Sidebar: 100vh -->
    <?php include __DIR__ . '/includes/sidebar.php'; ?>

    <!-- Right Side -->
    <div class="d-flex flex-column flex-grow-1 overflow-hidden">

        <!-- Sticky Navbar -->
        <div class="flex-shrink-0">
            <?php include __DIR__ . '/includes/navbar.php'; ?>
        </div>

        <!-- Scrollable Dashboard Content -->
        <main class="flex-grow-1 overflow-auto bg-body-tertiary p-4">

            <?php include __DIR__ . '/includes/dashboard_oview.php'; ?>

        </main>

    </div>

</div>
