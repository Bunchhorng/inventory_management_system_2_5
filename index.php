
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>InventoryPro | Inventory Management</title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css" rel="stylesheet">
</head>

<body class="bg-white">

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg bg-white border-bottom sticky-top py-3">
    <div class="container">

        <a class="navbar-brand d-flex align-items-center gap-2 fw-bold fs-4"
           href="index.php">
            <span class="bg-primary text-white rounded-3 px-3 py-2">
                <i class="bi bi-boxes"></i>
            </span>
            Inventory<span class="text-primary">Pro</span>
        </a>

        <button class="navbar-toggler border-0"
                type="button"
                data-bs-toggle="collapse"
                data-bs-target="#homeNavbar"
                aria-controls="homeNavbar"
                aria-expanded="false"
                aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="homeNavbar">
            <ul class="navbar-nav mx-auto gap-lg-4 mt-3 mt-lg-0">

                <li class="nav-item">
                    <a class="nav-link active fw-semibold"
                       href="#home">Home</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link"
                       href="#features">Features</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link"
                       href="#about">About</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link"
                       href="#contact">Contact</a>
                </li>
            </ul>

            <div class="d-flex gap-2 mt-3 mt-lg-0">
                <a href="auth/login.php"
                   class="btn btn-outline-primary rounded-3 px-4">
                    Log In
                </a>

                <a href="auth/register.php"
                   class="btn btn-primary rounded-3 px-4">
                    Get Started
                    <i class="bi bi-arrow-right ms-1"></i>
                </a>
            </div>
        </div>
    </div>
</nav>


<!-- HERO SECTION -->
<section id="home" class="bg-body-tertiary py-5">
    <div class="container py-lg-5">

        <div class="row align-items-center g-5">

            <!-- HERO TEXT -->
            <div class="col-lg-6 text-center text-lg-start">

                <span class="badge bg-primary-subtle text-primary rounded-pill px-3 py-2 mb-4">
                    <i class="bi bi-stars me-1"></i>
                    Smart Inventory Management
                </span>

                <h1 class="display-4 fw-bold lh-sm mb-4">
                    Manage Your Inventory
                    <span class="text-primary">
                        Smarter & Faster.
                    </span>
                </h1>

                <p class="lead text-body-secondary mb-4">
                    Simplify your inventory workflow with a modern
                    management system. Organize products, manage
                    categories, and keep your business running smoothly.
                </p>

                <div class="d-flex flex-wrap justify-content-center justify-content-lg-start gap-3 mb-4">
                    <a href="auth/login.php"
                       class="btn btn-primary btn-lg rounded-3 px-4">
                        Get Started
                        <i class="bi bi-arrow-right ms-2"></i>
                    </a>

                    <a href="#features"
                       class="btn btn-outline-secondary btn-lg rounded-3 px-4">
                        <i class="bi bi-play-circle me-2"></i>
                        Explore Features
                    </a>
                </div>

                <div class="d-flex flex-wrap justify-content-center justify-content-lg-start gap-4 text-body-secondary small">
                    <span>
                        <i class="bi bi-check-circle-fill text-success me-1"></i>
                        Easy to Use
                    </span>
                    <span>
                        <i class="bi bi-check-circle-fill text-success me-1"></i>
                        Organized Workflow
                    </span>
                    <span>
                        <i class="bi bi-check-circle-fill text-success me-1"></i>
                        Modern Interface
                    </span>
                </div>
            </div>

            <!-- HERO VISUAL -->
            <div class="col-lg-6">

                <div class="card border-0 shadow-lg rounded-4 overflow-hidden">

                    <div class="card-header bg-white border-bottom p-3">
                        <div class="d-flex align-items-center justify-content-between">
                            <div class="d-flex align-items-center gap-2">
                                <i class="bi bi-grid-1x2-fill text-primary"></i>
                                <span class="fw-bold">Inventory Overview</span>
                            </div>

                            <span class="badge bg-success-subtle text-success rounded-pill">
                                <i class="bi bi-circle-fill me-1"></i>
                                Demo
                            </span>
                        </div>
                    </div>

                    <div class="card-body p-4">

                        <div class="row g-3 mb-4">

                            <div class="col-6">
                                <div class="bg-primary-subtle rounded-3 p-3">
                                    <i class="bi bi-box-seam text-primary fs-3"></i>
                                    <p class="small text-body-secondary mt-2 mb-1">
                                        Total Products
                                    </p>
                                    <h3 class="fw-bold mb-0">1,248</h3>
                                </div>
                            </div>

                            <div class="col-6">
                                <div class="bg-success-subtle rounded-3 p-3">
                                    <i class="bi bi-tags text-success fs-3"></i>
                                    <p class="small text-body-secondary mt-2 mb-1">
                                        Categories
                                    </p>
                                    <h3 class="fw-bold mb-0">24</h3>
                                </div>
                            </div>

                        </div>

                        <h6 class="fw-bold mb-3">Sample Inventory</h6>

                        <div class="d-flex justify-content-between align-items-center border-bottom py-3">
                            <div class="d-flex align-items-center gap-3">
                                <span class="bg-body-tertiary rounded-3 p-2">
                                    <i class="bi bi-laptop text-primary fs-5"></i>
                                </span>
                                <div>
                                    <div class="fw-semibold small">Laptop</div>
                                    <small class="text-body-secondary">Electronics</small>
                                </div>
                            </div>
                            <span class="badge bg-success-subtle text-success">
                                In Stock
                            </span>
                        </div>

                        <div class="d-flex justify-content-between align-items-center border-bottom py-3">
                            <div class="d-flex align-items-center gap-3">
                                <span class="bg-body-tertiary rounded-3 p-2">
                                    <i class="bi bi-headphones text-primary fs-5"></i>
                                </span>
                                <div>
                                    <div class="fw-semibold small">Headphones</div>
                                    <small class="text-body-secondary">Accessories</small>
                                </div>
                            </div>
                            <span class="badge bg-success-subtle text-success">
                                In Stock
                            </span>
                        </div>

                        <div class="d-flex justify-content-between align-items-center py-3">
                            <div class="d-flex align-items-center gap-3">
                                <span class="bg-body-tertiary rounded-3 p-2">
                                    <i class="bi bi-keyboard text-primary fs-5"></i>
                                </span>
                                <div>
                                    <div class="fw-semibold small">Keyboard</div>
                                    <small class="text-body-secondary">Accessories</small>
                                </div>
                            </div>
                            <span class="badge bg-warning-subtle text-warning-emphasis">
                                Low Stock
                            </span>
                        </div>

                    </div>
                </div>

                <p class="text-center text-body-secondary small mt-3 mb-0">
                    Preview uses sample data for illustration.
                </p>
            </div>

        </div>
    </div>
</section>


<!-- FEATURES SECTION -->
<section id="features" class="py-5">
    <div class="container py-5">

        <div class="text-center mb-5">
            <span class="badge bg-primary-subtle text-primary px-3 py-2 rounded-pill mb-3">
                OUR FEATURES
            </span>

            <h2 class="fw-bold mb-3">
                Everything You Need in One Place
            </h2>

            <p class="text-body-secondary mx-auto col-lg-7">
                InventoryPro provides a simple and organized
                workspace for managing daily inventory operations.
            </p>
        </div>

        <div class="row g-4">

            <!-- Feature 1 -->
            <div class="col-md-6 col-lg-4">
                <div class="card h-100 border shadow-sm rounded-4">
                    <div class="card-body p-4">

                        <div class="bg-primary-subtle text-primary rounded-3 d-inline-flex p-3 mb-4">
                            <i class="bi bi-box-seam fs-2"></i>
                        </div>

                        <h5 class="fw-bold">Product Management</h5>

                        <p class="text-body-secondary mb-0">
                            Easily organize and manage product records,
                            descriptions, and inventory information.
                        </p>
                    </div>
                </div>
            </div>

            <!-- Feature 2 -->
            <div class="col-md-6 col-lg-4">
                <div class="card h-100 border shadow-sm rounded-4">
                    <div class="card-body p-4">

                        <div class="bg-success-subtle text-success rounded-3 d-inline-flex p-3 mb-4">
                            <i class="bi bi-tags fs-2"></i>
                        </div>

                        <h5 class="fw-bold">Category Organization</h5>

                        <p class="text-body-secondary mb-0">
                            Group and classify products for
                            better accessibility and organization.
                        </p>
                    </div>
                </div>
            </div>

            <!-- Feature 3 -->
            <div class="col-md-6 col-lg-4">
                <div class="card h-100 border shadow-sm rounded-4">
                    <div class="card-body p-4">

                        <div class="bg-warning-subtle text-warning-emphasis rounded-3 d-inline-flex p-3 mb-4">
                            <i class="bi bi-clipboard-data fs-2"></i>
                        </div>

                        <h5 class="fw-bold">Inventory Overview</h5>

                        <p class="text-body-secondary mb-0">
                            Access a clear overview of your
                            inventory through a convenient interface.
                        </p>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>


<!-- ABOUT SECTION -->
<section id="about" class="bg-body-tertiary py-5">
    <div class="container py-5">

        <div class="row align-items-center g-5">

            <div class="col-lg-6">

                <div class="bg-primary-subtle rounded-4 p-5 text-center">
                    <i class="bi bi-boxes text-primary display-1"></i>

                    <h3 class="fw-bold mt-4">
                        Simple. Organized. Efficient.
                    </h3>

                    <p class="text-body-secondary mb-0">
                        One platform for your inventory needs.
                    </p>
                </div>

            </div>

            <div class="col-lg-6">

                <span class="text-primary fw-semibold">
                    ABOUT INVENTORYPRO
                </span>

                <h2 class="fw-bold mt-3 mb-4">
                    Make Inventory Management Easier
                </h2>

                <p class="text-body-secondary mb-4">
                    InventoryPro is designed to help users
                    manage their inventory in a simple and
                    efficient way, reducing complexity and
                    improving organization.
                </p>

                <div class="d-flex align-items-center gap-3 mb-3">
                    <i class="bi bi-check-circle-fill text-success fs-4"></i>
                    <span>Organized product information</span>
                </div>

                <div class="d-flex align-items-center gap-3 mb-3">
                    <i class="bi bi-check-circle-fill text-success fs-4"></i>
                    <span>Easy category management</span>
                </div>

                <div class="d-flex align-items-center gap-3">
                    <i class="bi bi-check-circle-fill text-success fs-4"></i>
                    <span>Clean and user-friendly interface</span>
                </div>

            </div>

        </div>
    </div>
</section>


<!-- CALL TO ACTION -->
<section class="py-5">
    <div class="container py-4">

        <div class="bg-primary text-white rounded-4 p-4 p-md-5 text-center">

            <i class="bi bi-rocket-takeoff display-4"></i>

            <h2 class="fw-bold mt-3 mb-3">
                Ready to Organize Your Inventory?
            </h2>

            <p class="mb-4 opacity-75">
                Start managing your products with InventoryPro today.
            </p>

            <a href="auth/login.php"
               class="btn btn-light btn-lg text-primary fw-semibold rounded-3 px-4">
                Get Started
                <i class="bi bi-arrow-right ms-2"></i>
            </a>

        </div>

    </div>
</section>


<!-- FOOTER -->
<footer id="contact" class="bg-dark text-white pt-5 pb-3">
    <div class="container">

        <div class="row g-4 mb-4">

            <div class="col-md-6">
                <h5 class="fw-bold">
                    <i class="bi bi-boxes me-2"></i>
                    InventoryPro
                </h5>

                <p class="text-white-50 mt-3">
                    A simple, modern inventory management
                    solution built to make everyday operations easier.
                </p>
            </div>

            <div class="col-md-3">
                <h6 class="fw-bold mb-3">Quick Links</h6>

                <ul class="list-unstyled">
                    <li class="mb-2">
                        <a href="#home" class="text-white-50 text-decoration-none">
                            Home
                        </a>
                    </li>
                    <li class="mb-2">
                        <a href="#features" class="text-white-50 text-decoration-none">
                            Features
                        </a>
                    </li>
                    <li class="mb-2">
                        <a href="#about" class="text-white-50 text-decoration-none">
                            About
                        </a>
                    </li>
                </ul>
            </div>

            <div class="col-md-3">
                <h6 class="fw-bold mb-3">Account</h6>

                <ul class="list-unstyled">
                    <li class="mb-2">
                        <a href="auth/login.php" class="text-white-50 text-decoration-none">
                            Log In
                        </a>
                    </li>
                    <li class="mb-2">
                        <a href="auth/register.php" class="text-white-50 text-decoration-none">
                            Register
                        </a>
                    </li>
                </ul>
            </div>

        </div>

        <hr class="border-secondary">

        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">
            <small class="text-white-50">
                &copy; <?php echo date('Y'); ?> InventoryPro. All rights reserved.
            </small>

            <small class="text-white-50">
                Built with Bootstrap 5
            </small>
        </div>

    </div>
</footer>


<!-- Bootstrap JavaScript -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
