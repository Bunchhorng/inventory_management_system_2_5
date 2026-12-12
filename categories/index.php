
<?php
// require_once __DIR__ . '/includes/auth_check.php';
require_once __DIR__ . '/../includes/header.php';
?>

<div class="d-flex vh-100 overflow-hidden">

    <!-- Sidebar -->
    <?php include __DIR__ . '/../includes/sidebar.php'; ?>

    <!-- Right Side -->
    <div class="d-flex flex-column flex-grow-1 overflow-hidden">

        <!-- Sticky Navbar -->
        <div class="flex-shrink-0">
            <?php include __DIR__ . '/../includes/navbar.php'; ?>
        </div>

        <!-- Scrollable Dashboard Content -->
        <main class="flex-grow-1 overflow-auto bg-body-tertiary p-4">

          <div class="d-flex justify-content-between align-items-center">
            <h1 class="fw-bold">Create Category</h1>
            <a href="/inventory_management_system_v2/categories/create.php"
            class="btn btn-primary">Add Category</a>
          </div>

          <table class="table table-bordered text-center align-middle">
            <tr>
                <th>#</th>
                <th>name</th>
                <th>Created</th>
                <th>Action</th>
            </tr>
            <tr>
                <td>1</td>
                <td>Electronic</td>
                <td>11 Dec 2026</td>
                <td>
                    <a href="/inventory_management_system_v2/categories/update.php" class="btn btn-warning">Edit</a>
                    <a href="" class="btn btn-danger">Delete</a>
                </td>
            </tr>
          </table>

        </main>

    </div>

</div>
