<?php
    require_once __DIR__ . '/../includes/header.php';
?>

<body class="bg-body-tertiary">
    <main class="container min-vh-100 d-flex align-items-center justify-content-center py-5">

        <div class="row g-0 bg-white rounded-4 shadow-lg overflow-hidden w-100">

            <!-- LEFT: BRANDING -->
            <div class="col-lg-5 bg-primary text-white d-none d-lg-flex flex-column justify-content-between p-5">

                <!-- Logo -->
                <div class="d-flex align-items-center gap-3">
                    <div class="bg-white bg-opacity-25 rounded-3 p-3">
                        <i class="bi bi-boxes fs-3"></i>
                    </div>

                    <div>
                        <h4 class="fw-bold mb-0">InventoryPro</h4>
                        <small class="text-white-50">
                            Inventory Management System
                        </small>
                    </div>
                </div>

                <!-- Welcome -->
                <div class="py-5">
                    <div class="bg-white bg-opacity-25 rounded-circle d-inline-flex p-4 mb-4">
                        <i class="bi bi-box-seam display-3"></i>
                    </div>

                    <h1 class="display-6 fw-bold mb-3">
                        Start Managing Your Inventory Smarter.
                    </h1>

                    <p class="fs-5 text-white-50 mb-4">
                        Create your account and simplify the way
                        you organize products, manage categories,
                        and handle inventory operations.
                    </p>

                    <div class="d-flex align-items-center gap-3 mb-3">
                        <i class="bi bi-check-circle-fill fs-5"></i>
                        <span>Easy product management</span>
                    </div>

                    <div class="d-flex align-items-center gap-3 mb-3">
                        <i class="bi bi-check-circle-fill fs-5"></i>
                        <span>Organized inventory records</span>
                    </div>

                    <div class="d-flex align-items-center gap-3">
                        <i class="bi bi-check-circle-fill fs-5"></i>
                        <span>Simple and modern interface</span>
                    </div>
                </div>

                <small class="text-white-50">
                    &copy; InventoryPro. All rights reserved.
                </small>
            </div>

            <!-- RIGHT: REGISTER FORM -->
            <div class="col-lg-7 p-4 p-md-5">

                <!-- Mobile Logo -->
                <div class="d-flex d-lg-none align-items-center gap-2 mb-4">
                    <i class="bi bi-boxes text-primary fs-3"></i>
                    <span class="fw-bold fs-4">InventoryPro</span>
                </div>

                <!-- Back Home -->
                <div class="text-end mb-4">
                    <a href="../index.php"
                       class="text-decoration-none text-body-secondary small">
                        <i class="bi bi-arrow-left me-1"></i>
                        Back to Home
                    </a>
                </div>

                <!-- Title -->
                <div class="mb-4">
                    <span class="badge bg-primary-subtle text-primary rounded-pill px-3 py-2 mb-3">
                        <i class="bi bi-person-plus me-1"></i>
                        Create Account
                    </span>

                    <h2 class="fw-bold mb-2">Get Started Today</h2>

                    <p class="text-body-secondary">
                        Fill in your details to create a new account.
                    </p>
                </div>

                <!-- Register Form: UI Only -->
                <form>

                    <div class="row g-3">

                        <!-- Full Name -->
                        <div class="col-md-6">
                            <label for="fullName" class="form-label fw-medium">
                                Full Name
                            </label>

                            <div class="input-group">
                                <span class="input-group-text bg-body-tertiary">
                                    <i class="bi bi-person"></i>
                                </span>

                                <input type="text"
                                       class="form-control py-3"
                                       id="fullName"
                                       name="full_name"
                                       placeholder="John Doe">
                            </div>
                        </div>

                        <!-- Username -->
                        <div class="col-md-6">
                            <label for="username" class="form-label fw-medium">
                                Username
                            </label>

                            <div class="input-group">
                                <span class="input-group-text bg-body-tertiary">
                                    <i class="bi bi-at"></i>
                                </span>

                                <input type="text"
                                       class="form-control py-3"
                                       id="username"
                                       name="username"
                                       placeholder="johndoe">
                            </div>
                        </div>

                        <!-- Email -->
                        <div class="col-12">
                            <label for="email" class="form-label fw-medium">
                                Email Address
                            </label>

                            <div class="input-group">
                                <span class="input-group-text bg-body-tertiary">
                                    <i class="bi bi-envelope"></i>
                                </span>

                                <input type="email"
                                       class="form-control py-3"
                                       id="email"
                                       name="email"
                                       placeholder="example@email.com">
                            </div>
                        </div>

                        <!-- Password -->
                        <div class="col-md-6">
                            <label for="password" class="form-label fw-medium">
                                Password
                            </label>

                            <div class="input-group">
                                <span class="input-group-text bg-body-tertiary">
                                    <i class="bi bi-lock"></i>
                                </span>

                                <input type="password"
                                       class="form-control py-3"
                                       id="password"
                                       name="password"
                                       placeholder="Enter password">
                            </div>
                        </div>

                        <!-- Confirm Password -->
                        <div class="col-md-6">
                            <label for="confirmPassword" class="form-label fw-medium">
                                Confirm Password
                            </label>

                            <div class="input-group">
                                <span class="input-group-text bg-body-tertiary">
                                    <i class="bi bi-shield-lock"></i>
                                </span>

                                <input type="password"
                                       class="form-control py-3"
                                       id="confirmPassword"
                                       name="confirm_password"
                                       placeholder="Confirm password">
                            </div>
                        </div>

                        <!-- Terms -->
                        <div class="col-12 mt-4">
                            <div class="form-check">
                                <input class="form-check-input"
                                       type="checkbox"
                                       id="terms">

                                <label class="form-check-label small text-body-secondary"
                                       for="terms">
                                    I agree to the
                                    <a href="#" class="text-primary text-decoration-none">
                                        Terms & Conditions
                                    </a>
                                    and
                                    <a href="#" class="text-primary text-decoration-none">
                                        Privacy Policy
                                    </a>
                                </label>
                            </div>
                        </div>

                        <!-- Register Button -->
                        <div class="col-12 mt-4">
                            <button type="button"
                                    class="btn btn-primary btn-lg w-100 rounded-3 fw-semibold py-3">
                                <i class="bi bi-person-plus me-2"></i>
                                Create Account
                                <i class="bi bi-arrow-right ms-2"></i>
                            </button>
                        </div>

                    </div>
                </form>

                <!-- Login Link -->
                <div class="text-center mt-4">
                    <p class="text-body-secondary mb-0">
                        Already have an account?
                        <a href="login.php"
                           class="text-primary fw-semibold text-decoration-none">
                            Sign In
                        </a>
                    </p>
                </div>

                <!-- Divider -->
                <div class="d-flex align-items-center gap-3 my-4">
                    <hr class="flex-grow-1">
                    <small class="text-body-secondary">
                        InventoryPro
                    </small>
                    <hr class="flex-grow-1">
                </div>

                <!-- Footer -->
                <p class="text-center small text-body-secondary mb-0">
                    <i class="bi bi-shield-check text-success me-1"></i>
                    Your inventory workspace starts here.
                </p>

            </div>
        </div>
    </main>


</body>

