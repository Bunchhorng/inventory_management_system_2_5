<!-- Navbar -->
 <nav class="navbar navbar-expand-lg bg-white border-bottom shadow-sm px-3 py-3 ">

    <div class="container-fluid">

        <!-- Left Side -->
        <div class="d-flex align-items-center gap-3">

            <!-- Sidebar Toggle -->
            <button class="btn btn-light border-0 rounded-3"
                    type="button"
                    aria-label="Toggle sidebar">
                <i class="bi bi-list fs-4"></i>
            </button>

            <!-- Page Title -->
            <div>
                <h5 class="fw-bold mb-0">Dashboard</h5>
                <small class="text-body-secondary">
                    Welcome back, Admin!
                </small>
            </div>

        </div>

        <!-- Mobile Toggle -->
        <button class="navbar-toggler border-0"
                type="button"
                data-bs-toggle="collapse"
                data-bs-target="#navbarContent"
                aria-controls="navbarContent"
                aria-expanded="false"
                aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <!-- Right Side -->
        <div class="collapse navbar-collapse" id="navbarContent">

            <div class="d-flex flex-column flex-lg-row align-items-lg-center gap-3 ms-lg-auto mt-3 mt-lg-0">

                <!-- Search -->
                <form class="d-flex" role="search">
                    <div class="input-group">
                        <span class="input-group-text bg-body-tertiary border-end-0">
                            <i class="bi bi-search text-body-secondary"></i>
                        </span>
                        <input type="search"
                               class="form-control bg-body-tertiary border-start-0"
                               placeholder="Search anything..."
                               aria-label="Search">
                    </div>
                </form>

                <!-- Messages -->
                <button class="btn btn-light border-0 rounded-circle position-relative"
                        type="button"
                        aria-label="Messages">
                    <i class="bi bi-chat-dots fs-5"></i>
                    <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-primary">
                        3
                        <span class="visually-hidden">unread messages</span>
                    </span>
                </button>

                <!-- Notifications -->
                <div class="dropdown">
                    <button class="btn btn-light border-0 rounded-circle position-relative"
                            type="button"
                            data-bs-toggle="dropdown"
                            aria-expanded="false"
                            aria-label="Notifications">

                        <i class="bi bi-bell fs-5"></i>

                        <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
                            5
                            <span class="visually-hidden">unread notifications</span>
                        </span>
                    </button>

                    <ul class="dropdown-menu dropdown-menu-end shadow border-0 p-2">
                        <li>
                            <h6 class="dropdown-header fw-bold">
                                Notifications
                            </h6>
                        </li>

                        <li>
                            <a class="dropdown-item rounded-2 py-2" href="#">
                                <i class="bi bi-person-plus text-primary me-2"></i>
                                New customer registered
                            </a>
                        </li>

                        <li>
                            <a class="dropdown-item rounded-2 py-2" href="#">
                                <i class="bi bi-bag-check text-success me-2"></i>
                                New order received
                            </a>
                        </li>

                        <li><hr class="dropdown-divider"></li>

                        <li>
                            <a class="dropdown-item text-primary text-center small" href="#">
                                View all notifications
                            </a>
                        </li>
                    </ul>
                </div>

                <!-- Divider -->
                <div class="vr d-none d-lg-block mx-2"></div>

                <!-- Profile -->
                <div class="dropdown">

                    <a href="#"
                       class="d-flex align-items-center gap-2 text-decoration-none link-body-emphasis dropdown-toggle"
                       data-bs-toggle="dropdown"
                       aria-expanded="false">

                        <img src="https://github.com/mdo.png"
                             alt="Admin profile"
                             width="40"
                             height="40"
                             class="rounded-circle border">

                        <div class="d-none d-lg-block">
                            <div class="fw-semibold small">Admin User</div>
                            <small class="text-body-secondary">
                                Administrator
                            </small>
                        </div>
                    </a>

                    <ul class="dropdown-menu dropdown-menu-end shadow border-0 mt-2">

                        <li>
                            <a class="dropdown-item py-2" href="#">
                                <i class="bi bi-person me-2"></i>
                                My Profile
                            </a>
                        </li>

                        <li>
                            <a class="dropdown-item py-2" href="#">
                                <i class="bi bi-gear me-2"></i>
                                Settings
                            </a>
                        </li>

                        <li><hr class="dropdown-divider"></li>

                        <li>
                            <a class="dropdown-item text-danger py-2" href="/../inventory_management_system_v2/auth/logout.php">
                                <i class="bi bi-box-arrow-right me-2"></i>
                                Logout
                            </a>
                        </li>

                    </ul>

                </div>

            </div>
        </div>

    </div>
</nav>

