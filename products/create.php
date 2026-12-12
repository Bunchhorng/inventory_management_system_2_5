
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
      

<!-- Scrollable Dashboard Content -->
<main class="flex-grow-1 overflow-auto bg-body-tertiary p-4">

    <div class="container-fluid">

        <!-- Page Header -->
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">

            <div>
                <h3 class="fw-bold mb-1">Create Product</h3>
                <p class="text-body-secondary mb-0">
                    Add a new product to your inventory.
                </p>
            </div>

            <a href="index.php"
               class="btn btn-outline-secondary rounded-3 px-4 py-2">
                <i class="bi bi-arrow-left me-2"></i>
                Back to Products
            </a>

        </div>

        <!-- Product Form Card -->
        <div class="card border-0 shadow-sm rounded-4">

            <!-- Card Header -->
            <div class="card-header bg-white border-0 p-4 pb-0">

                <h5 class="fw-bold mb-1">
                    <i class="bi bi-box-seam text-primary me-2"></i>
                    Product Information
                </h5>

                <p class="text-body-secondary mb-0">
                    Enter the product details below.
                </p>

            </div>

            <!-- Card Body -->
            <div class="card-body p-4">

                <form action="" method="POST">

                    <div class="row g-3">

                        <!-- Product Name -->
                        <div class="col-md-6">
                            <label for="name" class="form-label fw-semibold">
                                Product Name <span class="text-danger">*</span>
                            </label>

                            <input type="text"
                                   class="form-control py-2"
                                   id="name"
                                   name="name"
                                   placeholder="Enter product name"
                                   required>
                        </div>

                        <!-- Price -->
                        <div class="col-md-6">
                            <label for="price" class="form-label fw-semibold">
                                Price <span class="text-danger">*</span>
                            </label>

                            <div class="input-group">
                                <span class="input-group-text bg-body-tertiary">
                                    $
                                </span>

                                <input type="number"
                                       class="form-control py-2"
                                       id="price"
                                       name="price"
                                       placeholder="0.00"
                                       min="0"
                                       step="0.01"
                                       required>
                            </div>
                        </div>

                        <!-- Quantity -->
                        <div class="col-md-6">
                            <label for="qty" class="form-label fw-semibold">
                                Quantity <span class="text-danger">*</span>
                            </label>

                            <input type="number"
                                   class="form-control py-2"
                                   id="qty"
                                   name="qty"
                                   placeholder="Enter quantity"
                                   min="0"
                                   step="1"
                                   required>
                        </div>

                        <!-- Category -->
                        <div class="col-md-6">
                            <label for="category" class="form-label fw-semibold">
                                Category <span class="text-danger">*</span>
                            </label>

                            <select class="form-select py-2"
                                    id="category"
                                    name="category_id"
                                    required>
                                <option value="" selected disabled>
                                    Select category
                                </option>
                                <option value="1">Electronic</option>
                                <option value="2">Clothing</option>
                                <option value="3">Furniture</option>
                                <option value="4">Accessories</option>
                            </select>
                        </div>

                        <!-- Description -->
                        <div class="col-12">
                            <label for="description" class="form-label fw-semibold">
                                Description
                            </label>

                            <textarea class="form-control"
                                      id="description"
                                      name="description"
                                      rows="4"
                                      placeholder="Enter product description"></textarea>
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
                            Save Product
                        </button>

                    </div>

                </form>

            </div>
        </div>

    </div>

</main>



    </div>

</div>
