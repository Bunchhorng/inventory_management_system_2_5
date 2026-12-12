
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

            <div class="container-fluid">

                <!-- Page Header -->
                <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">

                    <div>
                        <h3 class="fw-bold mb-1">User Management</h3>
                        <p class="text-body-secondary mb-0">
                            Manage system users, roles, and account access.
                        </p>
                    </div>

                    <a href="/inventory_management_system_v2/users/create.php"
                            class="btn btn-primary rounded-3 px-4 py-2">
                        <i class="bi bi-person-plus me-2"></i>
                        Add User
                    </a>

                </div>

                <!-- User Table Card -->
                <div class="card border-0 shadow-sm rounded-4">

                    <!-- Card Header -->
                    <div class="card-header bg-white border-0 p-4 pb-2">

                        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">

                            <div>
                                <h5 class="fw-bold mb-1">All Users</h5>
                                <small class="text-body-secondary">
                                    User accounts and access details
                                </small>
                            </div>

                            <span class="badge bg-primary-subtle text-primary rounded-pill px-3 py-2">
                                <i class="bi bi-people me-1"></i>
                                Total Users: 3
                            </span>

                        </div>

                    </div>

                    <!-- Search and Filter -->
                    <div class="card-body p-4">

                        <div class="row g-3 mb-4">

                            <!-- Search -->
                            <div class="col-md-6 col-lg-5">
                                <div class="input-group">
                                    <span class="input-group-text bg-body-tertiary border-end-0">
                                        <i class="bi bi-search text-body-secondary"></i>
                                    </span>

                                    <input type="search"
                                           class="form-control bg-body-tertiary border-start-0 py-2"
                                           placeholder="Search by name, email or user ID..."
                                           aria-label="Search users">
                                </div>
                            </div>

                            <!-- Role Filter -->
                            <div class="col-md-3 col-lg-3">
                                <select class="form-select py-2"
                                        aria-label="Filter by role">
                                    <option selected>All Roles</option>
                                    <option>Admin</option>
                                    <option>Staff</option>
                                    <option>Teacher</option>
                                </select>
                            </div>

                            <!-- Status Filter -->
                            <div class="col-md-3 col-lg-2">
                                <select class="form-select py-2"
                                        aria-label="Filter by status">
                                    <option selected>All Status</option>
                                    <option>Active</option>
                                    <option>Inactive</option>
                                </select>
                            </div>

                            <!-- Export -->
                            <div class="col-lg-2">
                                <button type="button"
                                        class="btn btn-outline-secondary w-100 py-2">
                                    <i class="bi bi-download me-2"></i>
                                    Export
                                </button>
                            </div>

                        </div>

                        <!-- Responsive Table -->
                        <div class="table-responsive">

                            <table class="table table-hover align-middle mb-0">

                                <thead class="table-light">
                                    <tr>
                                        <th class="py-3 ps-3">#</th>
                                        <th>User</th>
                                        <th>User ID</th>
                                        <th>Role</th>
                                        <th>Phone</th>
                                        <th>Status</th>
                                        <th>Last Login</th>
                                        <th class="text-end pe-3">Actions</th>
                                    </tr>
                                </thead>

                                <tbody>

                                    <!-- User 1 -->
                                    <tr>
                                        <td class="ps-3">01</td>
                                        <td>
                                            <div class="d-flex align-items-center gap-3">
                                                <div class="bg-primary-subtle text-primary rounded-circle p-2">
                                                    <i class="bi bi-person-circle fs-4"></i>
                                                </div>
                                                <div>
                                                    <div class="fw-semibold">Sok Dara</div>
                                                    <small class="text-body-secondary">
                                                        dara@example.com
                                                    </small>
                                                </div>
                                            </div>
                                        </td>
                                        <td>USR001</td>
                                        <td>
                                            <span class="badge bg-danger-subtle text-danger rounded-pill px-3 py-2">
                                                Admin
                                            </span>
                                        </td>
                                        <td>012 345 678</td>
                                        <td>
                                            <span class="badge bg-success-subtle text-success rounded-pill px-3 py-2">
                                                Active
                                            </span>
                                        </td>
                                        <td>12 Dec 2026</td>
                                        <td class="text-end pe-3">
                                            <div class="btn-group">
                                                <button type="button"
                                                        class="btn btn-sm btn-light text-primary"
                                                        aria-label="View user">
                                                    <i class="bi bi-eye"></i>
                                                </button>
                                                <button type="button"
                                                        class="btn btn-sm btn-light text-warning"
                                                        aria-label="Edit user">
                                                    <i class="bi bi-pencil-square"></i>
                                                </button>
                                                <button type="button"
                                                        class="btn btn-sm btn-light text-danger"
                                                        aria-label="Delete user">
                                                    <i class="bi bi-trash"></i>
                                                </button>
                                            </div>
                                        </td>
                                    </tr>

                                    <!-- User 2 -->
                                    <tr>
                                        <td class="ps-3">02</td>
                                        <td>
                                            <div class="d-flex align-items-center gap-3">
                                                <div class="bg-primary-subtle text-primary rounded-circle p-2">
                                                    <i class="bi bi-person-circle fs-4"></i>
                                                </div>
                                                <div>
                                                    <div class="fw-semibold">Chan Sopheak</div>
                                                    <small class="text-body-secondary">
                                                        sopheak@example.com
                                                    </small>
                                                </div>
                                            </div>
                                        </td>
                                        <td>USR002</td>
                                        <td>
                                            <span class="badge bg-primary-subtle text-primary rounded-pill px-3 py-2">
                                                Staff
                                            </span>
                                        </td>
                                        <td>098 765 432</td>
                                        <td>
                                            <span class="badge bg-success-subtle text-success rounded-pill px-3 py-2">
                                                Active
                                            </span>
                                        </td>
                                        <td>11 Dec 2026</td>
                                        <td class="text-end pe-3">
                                            <div class="btn-group">
                                                <button type="button"
                                                        class="btn btn-sm btn-light text-primary"
                                                        aria-label="View user">
                                                    <i class="bi bi-eye"></i>
                                                </button>
                                                <a href="/inventory_management_system_v2/users/update.php"
                                                        class="btn btn-sm btn-light text-warning"
                                                        aria-label="Edit user">
                                                    <i class="bi bi-pencil-square"></i>
                                                </a>
                                                <button type="button"
                                                        class="btn btn-sm btn-light text-danger"
                                                        aria-label="Delete user">
                                                    <i class="bi bi-trash"></i>
                                                </button>
                                            </div>
                                        </td>
                                    </tr>

                                    <!-- User 3 -->
                                    <tr>
                                        <td class="ps-3">03</td>
                                        <td>
                                            <div class="d-flex align-items-center gap-3">
                                                <div class="bg-primary-subtle text-primary rounded-circle p-2">
                                                    <i class="bi bi-person-circle fs-4"></i>
                                                </div>
                                                <div>
                                                    <div class="fw-semibold">Lim Vanna</div>
                                                    <small class="text-body-secondary">
                                                        vanna@example.com
                                                    </small>
                                                </div>
                                            </div>
                                        </td>
                                        <td>USR003</td>
                                        <td>
                                            <span class="badge bg-info-subtle text-info-emphasis rounded-pill px-3 py-2">
                                                Teacher
                                            </span>
                                        </td>
                                        <td>011 234 567</td>
                                        <td>
                                            <span class="badge bg-warning-subtle text-warning-emphasis rounded-pill px-3 py-2">
                                                Inactive
                                            </span>
                                        </td>
                                        <td>08 Dec 2026</td>
                                        <td class="text-end pe-3">
                                            <div class="btn-group">
                                                <button type="button"
                                                        class="btn btn-sm btn-light text-primary"
                                                        aria-label="View user">
                                                    <i class="bi bi-eye"></i>
                                                </button>
                                                <button type="button"
                                                        class="btn btn-sm btn-light text-warning"
                                                        aria-label="Edit user">
                                                    <i class="bi bi-pencil-square"></i>
                                                </button>
                                                <button type="button"
                                                        class="btn btn-sm btn-light text-danger"
                                                        aria-label="Delete user">
                                                    <i class="bi bi-trash"></i>
                                                </button>
                                            </div>
                                        </td>
                                    </tr>

                                </tbody>
                            </table>

                        </div>

                        <!-- Pagination -->
                        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mt-4">

                            <small class="text-body-secondary">
                                Showing 1 to 3 of 3 users
                            </small>

                            <nav aria-label="User pagination">
                                <ul class="pagination pagination-sm mb-0">
                                    <li class="page-item disabled">
                                        <span class="page-link">Previous</span>
                                    </li>
                                    <li class="page-item active">
                                        <span class="page-link">1</span>
                                    </li>
                                    <li class="page-item disabled">
                                        <span class="page-link">Next</span>
                                    </li>
                                </ul>
                            </nav>

                        </div>

                    </div>
                </div>

            </div>

        </main>

    </div>

</div>
