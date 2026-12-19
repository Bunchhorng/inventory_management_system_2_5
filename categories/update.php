
<?php

require_once __DIR__ . '/../includes/auth_check.php';
require_once __DIR__ . '/../config/database.php';

$conn = getDB();

$id = (int) ($_GET['id'] ?? 0);

$error = "";

// Get category by ID
$sql = "SELECT * FROM categories WHERE id = ?";

$stmt = mysqli_prepare($conn, $sql);

mysqli_stmt_bind_param($stmt, 'i', $id);

mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);

$category = mysqli_fetch_assoc($result);

mysqli_stmt_close($stmt);

// Check category
if (!$category) {
    http_response_code(404);
    exit("Category not found.");
}

// Update category
if ($_SERVER['REQUEST_METHOD'] === "POST") {
    $name = trim($_POST['name'] ?? "");

    if ($name === "") {
        $error = "Category name is required.";
    } else {
        $sql = "UPDATE categories
                SET category_name = ?, updated_at = NOW()
                WHERE id = ?";

        $stmt = mysqli_prepare($conn, $sql);

        mysqli_stmt_bind_param($stmt, 'si', $name, $id);

        if (mysqli_stmt_execute($stmt)) {

            mysqli_stmt_close($stmt);
            mysqli_close($conn);

            header("Location: index.php");
            exit();

        } else {
            $error = "Failed to update category.";
        }

        mysqli_stmt_close($stmt);
    }
}

mysqli_close($conn);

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
       
<!-- Scrollable Dashboard Content -->
<main class="flex-grow-1 overflow-auto bg-body-tertiary p-4">

    <div class="container-fluid">

        <!-- Page Header -->
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">

            <div>
                <h3 class="fw-bold mb-1">Update Category</h3>
                <p class="text-body-secondary mb-0">
                    Update product category to your inventory.
                </p>
            </div>

            <a href="index.php"
               class="btn btn-outline-secondary rounded-3 px-4 py-2">
                <i class="bi bi-arrow-left me-2"></i>
                Back to Categories
            </a>

        </div>

        <!-- Create Category Card -->
        <div class="card border-0 shadow-sm rounded-4">

            <!-- Card Header -->
            <div class="card-header bg-white border-0 p-4 pb-0">

                <h5 class="fw-bold mb-1">
                    <i class="bi bi-tags text-primary me-2"></i>
                    Category Information
                </h5>

                <p class="text-body-secondary mb-0">
                    Enter the category details below.
                </p>

            </div>

            <!-- Card Body -->
            <div class="card-body p-4">

                <form action="" method="POST">

                    <div class="row g-3">

                        <!-- Category Name -->
                        <div class="col-12">
                            <label for="categoryName"
                                   class="form-label fw-semibold">
                                Category Name
                                <span class="text-danger">*</span>
                            </label>

                            <input type="text"
                                   class="form-control py-2"
                                   id="categoryName"
                                   name="name"
                                   placeholder="Enter category name (e.g. Electronics)"
                                   maxlength="100"
                                   required
                                   value="<?= $category['category_name'] ?>">
                        </div>

                    </div>

                    <!-- Form Actions -->
                    <div class="d-flex flex-wrap justify-content-end gap-2 mt-4">

                        <a href="index.php"
                           class="btn btn-outline-secondary rounded-3 px-4 py-2">
                            Cancel
                        </a>

                        <button type="reset"
                                class="btn btn-light border rounded-3 px-4 py-2">
                            <i class="bi bi-arrow-counterclockwise me-2"></i>
                            Reset
                        </button>

                        <button type="submit"
                                class="btn btn-primary rounded-3 px-4 py-2">
                            <i class="bi bi-check-circle me-2"></i>
                            Save Category
                        </button>

                    </div>

                </form>

            </div>
        </div>

    </div>

</main>

    </div>

</div>
