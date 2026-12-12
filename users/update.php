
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

        <!-- Personal Information Card -->
        <div class="card border-0 shadow-sm rounded-4">

            <!-- Card Header -->
            <div class="card-header bg-white border-0 p-4 pb-0">

                <h5 class="fw-bold mb-1">
                    <i class="bi bi-person text-primary me-2"></i>
                    Personal Information
                </h5>

                <p class="text-body-secondary mb-0">
                    Enter the user's personal details.
                </p>

            </div>

            <!-- Card Body -->
            <div class="card-body p-4">

                <form action="" method="POST">

                    <div class="row g-4">

                        <!-- First Name -->
                        <div class="col-md-6">
                            <label for="firstName" class="form-label fw-semibold">
                                First Name <span class="text-danger">*</span>
                            </label>

                            <input type="text"
                                   class="form-control py-2"
                                   id="firstName"
                                   name="first_name"
                                   placeholder="Enter first name"
                                   required>
                        </div>

                        <!-- Last Name -->
                        <div class="col-md-6">
                            <label for="lastName" class="form-label fw-semibold">
                                Last Name <span class="text-danger">*</span>
                            </label>

                            <input type="text"
                                   class="form-control py-2"
                                   id="lastName"
                                   name="last_name"
                                   placeholder="Enter last name"
                                   required>
                        </div>

                        <!-- Email Address -->
                        <div class="col-md-6">
                            <label for="email" class="form-label fw-semibold">
                                Email Address <span class="text-danger">*</span>
                            </label>

                            <div class="input-group">
                                <span class="input-group-text bg-body-tertiary">
                                    <i class="bi bi-envelope"></i>
                                </span>

                                <input type="email"
                                       class="form-control py-2"
                                       id="email"
                                       name="email"
                                       placeholder="example@email.com"
                                       required>
                            </div>
                        </div>

                        <!-- Phone Number -->
                        <div class="col-md-6">
                            <label for="phone" class="form-label fw-semibold">
                                Phone Number
                            </label>

                            <div class="input-group">
                                <span class="input-group-text bg-body-tertiary">
                                    <i class="bi bi-telephone"></i>
                                </span>

                                <input type="tel"
                                       class="form-control py-2"
                                       id="phone"
                                       name="phone"
                                       placeholder="012 345 678">
                            </div>
                        </div>

                        <!-- Gender -->
                        <div class="col-md-6">
                            <label for="gender" class="form-label fw-semibold">
                                Gender
                            </label>

                            <select class="form-select py-2"
                                    id="gender"
                                    name="gender">
                                <option value="" selected disabled>
                                    Select gender
                                </option>
                                <option value="male">Male</option>
                                <option value="female">Female</option>
                                <option value="other">Other</option>
                            </select>
                        </div>

                        <!-- Address -->
                        <div class="col-12">
                            <label for="address" class="form-label fw-semibold">
                                Address
                            </label>

                            <textarea class="form-control"
                                      id="address"
                                      name="address"
                                      rows="3"
                                      placeholder="Enter user's address"></textarea>
                        </div>

                    </div>

                    <!-- Form Actions -->
                    <div class="d-flex justify-content-end gap-2 mt-4">

                        <a href="/inventory_management_system_v2/users/index.php"
                           class="btn btn-outline-secondary rounded-3 px-4 py-2">
                            Cancel
                        </a>

                        <button type="submit"
                                class="btn btn-primary rounded-3 px-4 py-2">
                            <i class="bi bi-check-circle me-2"></i>
                            Save User
                        </button>

                    </div>

                </form>

            </div>

        </div>

    </div>

</main>



    </div>

</div>
