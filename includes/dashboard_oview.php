
<?php
$pageTitle = "Dashboard Overview";
?>

<div class="d-flex min-vh-100">
    <!-- Main Content -->
    <div class="flex-grow-1 overflow-hidden">
        <main class="bg-body-tertiary p-3 p-md-4 min-vh-100">

            <div class="container-fluid">

                <!-- PAGE HEADER -->
                <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-4">
                    <div>
                        <h3 class="fw-bold mb-1">
                            Dashboard Overview
                        </h3>
                        <p class="text-body-secondary mb-0">
                            Here's what's happening with your inventory.
                        </p>
                    </div>

                    <span class="badge bg-success-subtle text-success rounded-pill px-3 py-2">
                        <i class="bi bi-circle-fill me-1"></i>
                        Overview
                    </span>
                </div>

                <!-- STATISTICS CARDS -->
                <div class="row g-4 mb-4">

                    <!-- Total Products -->
                    <div class="col-sm-6 col-xl-3">
                        <div class="card border-0 shadow-sm rounded-4 h-100">
                            <div class="card-body p-4">

                                <div class="d-flex justify-content-between align-items-start mb-3">
                                    <span class="text-body-secondary fw-medium small">
                                        Total Products
                                    </span>

                                    <span class="bg-primary-subtle text-primary rounded-3 p-3">
                                        <i class="bi bi-box-seam fs-4"></i>
                                    </span>
                                </div>

                                <h2 class="fw-bold mb-2">1,248</h2>

                                <small class="text-success">
                                    <i class="bi bi-arrow-up-right"></i>
                                    12.5%
                                </small>
                                <small class="text-body-secondary">
                                    vs. last month
                                </small>

                            </div>
                        </div>
                    </div>

                    <!-- Categories -->
                    <div class="col-sm-6 col-xl-3">
                        <div class="card border-0 shadow-sm rounded-4 h-100">
                            <div class="card-body p-4">

                                <div class="d-flex justify-content-between align-items-start mb-3">
                                    <span class="text-body-secondary fw-medium small">
                                        Categories
                                    </span>

                                    <span class="bg-success-subtle text-success rounded-3 p-3">
                                        <i class="bi bi-tags fs-4"></i>
                                    </span>
                                </div>

                                <h2 class="fw-bold mb-2">24</h2>

                                <small class="text-success">
                                    <i class="bi bi-plus-circle"></i>
                                    2 New
                                </small>
                                <small class="text-body-secondary">
                                    categories added
                                </small>

                            </div>
                        </div>
                    </div>

                    <!-- Stock Quantity -->
                    <div class="col-sm-6 col-xl-3">
                        <div class="card border-0 shadow-sm rounded-4 h-100">
                            <div class="card-body p-4">

                                <div class="d-flex justify-content-between align-items-start mb-3">
                                    <span class="text-body-secondary fw-medium small">
                                        Stock Quantity
                                    </span>

                                    <span class="bg-info-subtle text-info rounded-3 p-3">
                                        <i class="bi bi-boxes fs-4"></i>
                                    </span>
                                </div>

                                <h2 class="fw-bold mb-2">8,462</h2>

                                <small class="text-info-emphasis">
                                    <i class="bi bi-check-circle"></i>
                                    Available
                                </small>
                                <small class="text-body-secondary">
                                    inventory units
                                </small>

                            </div>
                        </div>
                    </div>

                    <!-- Low Stock -->
                    <div class="col-sm-6 col-xl-3">
                        <div class="card border-0 shadow-sm rounded-4 h-100">
                            <div class="card-body p-4">

                                <div class="d-flex justify-content-between align-items-start mb-3">
                                    <span class="text-body-secondary fw-medium small">
                                        Low Stock Items
                                    </span>

                                    <span class="bg-danger-subtle text-danger rounded-3 p-3">
                                        <i class="bi bi-exclamation-triangle fs-4"></i>
                                    </span>
                                </div>

                                <h2 class="fw-bold mb-2">18</h2>

                                <small class="text-danger">
                                    <i class="bi bi-exclamation-circle"></i>
                                    Attention
                                </small>
                                <small class="text-body-secondary">
                                    restocking required
                                </small>

                            </div>
                        </div>
                    </div>

                </div>

                <!-- CHART AND STOCK SUMMARY -->
                <div class="row g-4 mb-4">

                    <!-- Inventory Activity -->
                    <div class="col-xl-8">
                        <div class="card border-0 shadow-sm rounded-4 h-100">

                            <div class="card-header bg-white border-0 px-4 pt-4 pb-2">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div>
                                        <h5 class="fw-bold mb-1">
                                            Inventory Activity
                                        </h5>
                                        <small class="text-body-secondary">
                                            Example monthly stock activity
                                        </small>
                                    </div>

                                    <span class="badge text-bg-light border">
                                        Last 6 Months
                                    </span>
                                </div>
                            </div>

                            <div class="card-body p-4">

                                <!-- UI-only activity bars -->
                                <div class="d-flex justify-content-between align-items-center mb-4">
                                    <small class="fw-semibold">
                                        Stock Movement
                                    </small>

                                    <div class="d-flex gap-3">
                                        <small>
                                            <i class="bi bi-circle-fill text-primary me-1"></i>
                                            Added
                                        </small>
                                        <small>
                                            <i class="bi bi-circle-fill text-info me-1"></i>
                                            Removed
                                        </small>
                                    </div>
                                </div>

                                <!-- January -->
                                <div class="mb-3">
                                    <div class="d-flex justify-content-between mb-2">
                                        <small>January</small>
                                        <small class="text-body-secondary">65 / 32</small>
                                    </div>
                                    <div class="progress mb-1" role="progressbar"
                                         aria-label="January added stock"
                                         aria-valuenow="65" aria-valuemin="0"
                                         aria-valuemax="120">
                                        <div class="progress-bar bg-primary"
                                             style="width:54%"></div>
                                    </div>
                                    <div class="progress" role="progressbar"
                                         aria-label="January removed stock"
                                         aria-valuenow="32" aria-valuemin="0"
                                         aria-valuemax="120">
                                        <div class="progress-bar bg-info"
                                             style="width:27%"></div>
                                    </div>
                                </div>

                                <!-- February -->
                                <div class="mb-3">
                                    <div class="d-flex justify-content-between mb-2">
                                        <small>February</small>
                                        <small class="text-body-secondary">82 / 41</small>
                                    </div>
                                    <div class="progress mb-1" role="progressbar"
                                         aria-label="February added stock"
                                         aria-valuenow="82" aria-valuemin="0"
                                         aria-valuemax="120">
                                        <div class="progress-bar bg-primary"
                                             style="width:68%"></div>
                                    </div>
                                    <div class="progress" role="progressbar"
                                         aria-label="February removed stock"
                                         aria-valuenow="41" aria-valuemin="0"
                                         aria-valuemax="120">
                                        <div class="progress-bar bg-info"
                                             style="width:34%"></div>
                                    </div>
                                </div>

                                <!-- March -->
                                <div class="mb-3">
                                    <div class="d-flex justify-content-between mb-2">
                                        <small>March</small>
                                        <small class="text-body-secondary">71 / 48</small>
                                    </div>
                                    <div class="progress mb-1" role="progressbar"
                                         aria-label="March added stock"
                                         aria-valuenow="71" aria-valuemin="0"
                                         aria-valuemax="120">
                                        <div class="progress-bar bg-primary"
                                             style="width:59%"></div>
                                    </div>
                                    <div class="progress" role="progressbar"
                                         aria-label="March removed stock"
                                         aria-valuenow="48" aria-valuemin="0"
                                         aria-valuemax="120">
                                        <div class="progress-bar bg-info"
                                             style="width:40%"></div>
                                    </div>
                                </div>

                                <!-- April -->
                                <div class="mb-3">
                                    <div class="d-flex justify-content-between mb-2">
                                        <small>April</small>
                                        <small class="text-body-secondary">95 / 53</small>
                                    </div>
                                    <div class="progress mb-1" role="progressbar"
                                         aria-label="April added stock"
                                         aria-valuenow="95" aria-valuemin="0"
                                         aria-valuemax="120">
                                        <div class="progress-bar bg-primary"
                                             style="width:79%"></div>
                                    </div>
                                    <div class="progress" role="progressbar"
                                         aria-label="April removed stock"
                                         aria-valuenow="53" aria-valuemin="0"
                                         aria-valuemax="120">
                                        <div class="progress-bar bg-info"
                                             style="width:44%"></div>
                                    </div>
                                </div>

                                <!-- May -->
                                <div class="mb-3">
                                    <div class="d-flex justify-content-between mb-2">
                                        <small>May</small>
                                        <small class="text-body-secondary">88 / 44</small>
                                    </div>
                                    <div class="progress mb-1" role="progressbar"
                                         aria-label="May added stock"
                                         aria-valuenow="88" aria-valuemin="0"
                                         aria-valuemax="120">
                                        <div class="progress-bar bg-primary"
                                             style="width:73%"></div>
                                    </div>
                                    <div class="progress" role="progressbar"
                                         aria-label="May removed stock"
                                         aria-valuenow="44" aria-valuemin="0"
                                         aria-valuemax="120">
                                        <div class="progress-bar bg-info"
                                             style="width:37%"></div>
                                    </div>
                                </div>

                                <!-- June -->
                                <div>
                                    <div class="d-flex justify-content-between mb-2">
                                        <small>June</small>
                                        <small class="text-body-secondary">112 / 65</small>
                                    </div>
                                    <div class="progress mb-1" role="progressbar"
                                         aria-label="June added stock"
                                         aria-valuenow="112" aria-valuemin="0"
                                         aria-valuemax="120">
                                        <div class="progress-bar bg-primary"
                                             style="width:93%"></div>
                                    </div>
                                    <div class="progress" role="progressbar"
                                         aria-label="June removed stock"
                                         aria-valuenow="65" aria-valuemin="0"
                                         aria-valuemax="120">
                                        <div class="progress-bar bg-info"
                                             style="width:54%"></div>
                                    </div>
                                </div>

                            </div>
                        </div>
                    </div>

                    <!-- Stock Status -->
                    <div class="col-xl-4">
                        <div class="card border-0 shadow-sm rounded-4 h-100">

                            <div class="card-body p-4">
                                <h5 class="fw-bold mb-1">
                                    Stock Status
                                </h5>

                                <p class="text-body-secondary small mb-4">
                                    Example inventory availability
                                </p>

                                <div class="text-center py-4">
                                    <div class="bg-success-subtle text-success rounded-circle d-inline-flex p-4">
                                        <i class="bi bi-box-seam display-5"></i>
                                    </div>

                                    <h2 class="fw-bold mt-3 mb-1">
                                        8,462
                                    </h2>

                                    <small class="text-body-secondary">
                                        Total Units
                                    </small>
                                </div>

                                <hr>

                                <div class="d-flex justify-content-between align-items-center py-3">
                                    <div>
                                        <i class="bi bi-circle-fill text-success me-2"></i>
                                        In Stock
                                    </div>
                                    <span class="fw-bold">1,180</span>
                                </div>

                                <div class="d-flex justify-content-between align-items-center py-3 border-top">
                                    <div>
                                        <i class="bi bi-circle-fill text-warning me-2"></i>
                                        Low Stock
                                    </div>
                                    <span class="fw-bold">18</span>
                                </div>

                                <div class="d-flex justify-content-between align-items-center py-3 border-top">
                                    <div>
                                        <i class="bi bi-circle-fill text-danger me-2"></i>
                                        Out of Stock
                                    </div>
                                    <span class="fw-bold">50</span>
                                </div>

                                <div class="alert alert-primary border-0 rounded-3 mt-4 mb-0">
                                    <i class="bi bi-info-circle me-2"></i>
                                    Keep track of products that need restocking.
                                </div>

                            </div>
                        </div>
                    </div>

                </div>

                <!-- RECENT PRODUCTS -->
                <div class="card border-0 shadow-sm rounded-4 mb-4">

                    <div class="card-header bg-white border-0 p-4">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h5 class="fw-bold mb-1">
                                    Recent Products
                                </h5>
                                <p class="text-body-secondary small mb-0">
                                    Sample recently added products
                                </p>
                            </div>

                            <a href="products/"
                               class="btn btn-outline-primary btn-sm rounded-3">
                                View All
                                <i class="bi bi-arrow-right ms-1"></i>
                            </a>
                        </div>
                    </div>

                    <div class="card-body p-0">

                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0">

                                <thead class="table-light">
                                    <tr>
                                        <th class="ps-4 py-3">Product</th>
                                        <th>Category</th>
                                        <th>Quantity</th>
                                        <th>Status</th>
                                        <th class="text-end pe-4">Action</th>
                                    </tr>
                                </thead>

                                <tbody>
                                    <tr>
                                        <td class="ps-4 py-3">
                                            <i class="bi bi-laptop text-primary me-2"></i>
                                            Laptop Pro
                                        </td>
                                        <td>Electronics</td>
                                        <td>45</td>
                                        <td>
                                            <span class="badge bg-success-subtle text-success">
                                                In Stock
                                            </span>
                                        </td>
                                        <td class="text-end pe-4">
                                            <a href="products/"
                                               class="btn btn-light btn-sm">
                                                <i class="bi bi-eye"></i>
                                            </a>
                                        </td>
                                    </tr>

                                    <tr>
                                        <td class="ps-4 py-3">
                                            <i class="bi bi-headphones text-primary me-2"></i>
                                            Wireless Headphones
                                        </td>
                                        <td>Accessories</td>
                                        <td>8</td>
                                        <td>
                                            <span class="badge bg-warning-subtle text-warning-emphasis">
                                                Low Stock
                                            </span>
                                        </td>
                                        <td class="text-end pe-4">
                                            <a href="products/"
                                               class="btn btn-light btn-sm">
                                                <i class="bi bi-eye"></i>
                                            </a>
                                        </td>
                                    </tr>

                                    <tr>
                                        <td class="ps-4 py-3">
                                            <i class="bi bi-keyboard text-primary me-2"></i>
                                            Mechanical Keyboard
                                        </td>
                                        <td>Accessories</td>
                                        <td>0</td>
                                        <td>
                                            <span class="badge bg-danger-subtle text-danger">
                                                Out of Stock
                                            </span>
                                        </td>
                                        <td class="text-end pe-4">
                                            <a href="products/"
                                               class="btn btn-light btn-sm">
                                                <i class="bi bi-eye"></i>
                                            </a>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>

                    </div>
                </div>

            </div>
        </main>

    </div>
</div>


