
<?php
// require_once __DIR__ . '/includes/auth_check.php';
require_once __DIR__ . '/../includes/header.php';
?>

<div class="d-flex vh-100 overflow-hidden">

    <!-- Sidebar: 100vh -->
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
                        <h3 class="fw-bold mb-1">Student Management</h3>
                        <p class="text-body-secondary mb-0">
                            Manage and organize student records.
                        </p>
                    </div>

                    <button type="button"
                            class="btn btn-primary rounded-3 px-4 py-2">
                        <i class="bi bi-person-plus me-2"></i>
                        Add Student
                    </button>

                </div>

                <!-- Student Table Card -->
                <div class="card border-0 shadow-sm rounded-4">

                    <!-- Card Header -->
                    <div class="card-header bg-white border-0 p-4 pb-2">

                        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">

                            <div>
                                <h5 class="fw-bold mb-1">All Students</h5>
                                <small class="text-body-secondary">
                                    Student records and enrollment details
                                </small>
                            </div>

                            <span class="badge bg-primary-subtle text-primary rounded-pill px-3 py-2">
                                <i class="bi bi-mortarboard me-1"></i>
                                Academic Year 2026–2027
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
                                        placeholder="Search by name or student ID..."
                                        aria-label="Search students">
                                </div>
                            </div>

                            <!-- Class Filter -->
                            <div class="col-md-3 col-lg-3">
                                <select class="form-select py-2" aria-label="Filter by class">
                                    <option selected>All Classes</option>
                                    <option>Grade 10</option>
                                    <option>Grade 11</option>
                                    <option>Grade 12</option>
                                </select>
                            </div>

                            <!-- Status Filter -->
                            <div class="col-md-3 col-lg-2">
                                <select class="form-select py-2" aria-label="Filter by status">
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
                                        <th>Student</th>
                                        <th>Student ID</th>
                                        <th>Gender</th>
                                        <th>Class</th>
                                        <th>Phone</th>
                                        <th>Status</th>
                                        <th class="text-end pe-3">Actions</th>
                                    </tr>
                                </thead>

                                <tbody>

                                    <!-- Student 1 -->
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
                                        <td>STU001</td>
                                        <td>Male</td>
                                        <td>Grade 10A</td>
                                        <td>012 345 678</td>
                                        <td>
                                            <span class="badge bg-success-subtle text-success rounded-pill px-3 py-2">
                                                Active
                                            </span>
                                        </td>
                                        <td class="text-end pe-3">
                                            <div class="btn-group">
                                                <button type="button" class="btn btn-sm btn-light text-primary" aria-label="View student">
                                                    <i class="bi bi-eye"></i>
                                                </button>
                                                <button type="button" class="btn btn-sm btn-light text-warning" aria-label="Edit student">
                                                    <i class="bi bi-pencil-square"></i>
                                                </button>
                                                <button type="button" class="btn btn-sm btn-light text-danger" aria-label="Delete student">
                                                    <i class="bi bi-trash"></i>
                                                </button>
                                            </div>
                                        </td>
                                    </tr>

                                    <!-- Student 2 -->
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
                                        <td>STU002</td>
                                        <td>Female</td>
                                        <td>Grade 11B</td>
                                        <td>098 765 432</td>
                                        <td>
                                            <span class="badge bg-success-subtle text-success rounded-pill px-3 py-2">
                                                Active
                                            </span>
                                        </td>
                                        <td class="text-end pe-3">
                                            <div class="btn-group">
                                                <button type="button" class="btn btn-sm btn-light text-primary" aria-label="View student">
                                                    <i class="bi bi-eye"></i>
                                                </button>
                                                <button type="button" class="btn btn-sm btn-light text-warning" aria-label="Edit student">
                                                    <i class="bi bi-pencil-square"></i>
                                                </button>
                                                <button type="button" class="btn btn-sm btn-light text-danger" aria-label="Delete student">
                                                    <i class="bi bi-trash"></i>
                                                </button>
                                            </div>
                                        </td>
                                    </tr>

                                    <!-- Student 3 -->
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
                                        <td>STU003</td>
                                        <td>Male</td>
                                        <td>Grade 12A</td>
                                        <td>011 234 567</td>
                                        <td>
                                            <span class="badge bg-warning-subtle text-warning-emphasis rounded-pill px-3 py-2">
                                                Inactive
                                            </span>
                                        </td>
                                        <td class="text-end pe-3">
                                            <div class="btn-group">
                                                <button type="button" class="btn btn-sm btn-light text-primary" aria-label="View student">
                                                    <i class="bi bi-eye"></i>
                                                </button>
                                                <button type="button" class="btn btn-sm btn-light text-warning" aria-label="Edit student">
                                                    <i class="bi bi-pencil-square"></i>
                                                </button>
                                                <button type="button" class="btn btn-sm btn-light text-danger" aria-label="Delete student">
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
                                Showing 1 to 3 of 3 students
                            </small>

                            <nav aria-label="Student pagination">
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
