
<?php
// require_once __DIR__ . '/includes/auth_check.php';
require_once __DIR__ . '/includes/header.php';
?>

<div class="d-flex min-vh-100">

    <!-- Sidebar -->
    <?php include __DIR__ . '/includes/sidebar.php'; ?>

    <!-- Main Area -->
    <div class="flex-grow-1 overflow-hidden">

        <!-- Navbar -->
        <?php include __DIR__ . '/includes/navbar.php'; ?>

        <!-- Page Content -->
        <main class="container-fluid bg-body-tertiary p-4">
            <!-- Dashboard content here -->
            <?php include __DIR__ . '/includes/dashboard_oview.php'; ?>

        </main>

    </div>

</div>
