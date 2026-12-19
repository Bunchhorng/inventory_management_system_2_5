<?php

require_once __DIR__ . '/../includes/auth_check.php';
require_once __DIR__ . '/../config/database.php';

$conn = getDB();

$sql = "SELECT * FROM categories ORDER BY id DESC";

$categories = mysqli_query($conn, $sql);

mysqli_close($conn);

$_SESSION['csrf_token'] ??= bin2hex(random_bytes(32));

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

        <!-- Main Content -->
        <main class="flex-grow-1 overflow-auto bg-body-tertiary p-4">

            <!-- Header -->
            <div class="d-flex justify-content-between align-items-center mb-4">

                <h1 class="fw-bold mb-0">Category List</h1>

                <a href="create.php" class="btn btn-primary">
                    <i class="bi bi-plus-circle me-1"></i>
                    Add Category
                </a>

            </div>

            <!-- Category Table -->
            <div class="card border-0 shadow-sm">

                <div class="card-body table-responsive">

                    <table class="table table-bordered table-hover text-center align-middle mb-0">

                        <thead class="table-light">

                            <tr>
                                <th>#</th>
                                <th>Category Name</th>
                                <th>Created At</th>
                                <th>Updated At</th>
                                <th>Action</th>
                            </tr>

                        </thead>

                        <tbody>

                            <?php if (mysqli_num_rows($categories) > 0): ?>

                                <?php while ($category = mysqli_fetch_assoc($categories)): ?>

                                    <tr>

                                        <td>
                                            <?= (int) $category['id']; ?>
                                        </td>

                                        <td>
                                            <?= htmlspecialchars($category['category_name']); ?>
                                        </td>

                                        <td>
                                            <?= htmlspecialchars($category['created_at'] ?? 'N/A'); ?>
                                        </td>

                                        <td>
                                            <?= htmlspecialchars($category['updated_at'] ?? 'N/A'); ?>
                                        </td>

                                        <td>

                                            <!-- Update Button -->
                                            <a href="update.php?id=<?= (int) $category['id']; ?>"
                                               class="btn btn-warning btn-sm">

                                                <i class="bi bi-pencil-square"></i>
                                                Update

                                            </a>

                                            <!-- Delete Button -->
                                            <form action="delete.php" method="POST" class="d-inline">

                                                <input type="hidden" name="id"
                                                       value="<?= (int) $category['id']; ?>">

                                                <input type="hidden" name="csrf_token"
                                                       value="<?= htmlspecialchars($_SESSION['csrf_token']); ?>">

                                                <button type="submit" class="btn btn-danger btn-sm">
                                                    <i class="bi bi-trash"></i>
                                                    Delete
                                                </button>

                                            </form>

                                        </td>

                                    </tr>

                                <?php endwhile; ?>

                            <?php else: ?>

                                <tr>
                                    <td colspan="5" class="text-secondary py-4">
                                        No categories found.
                                    </td>
                                </tr>

                            <?php endif; ?>

                        </tbody>

                    </table>

                </div>

            </div>

        </main>

    </div>

</div>