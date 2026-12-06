
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bootstrap Sidebar</title>

</head>
<body class="bg-body-tertiary">

    <div class="d-flex flex-column flex-shrink-0 bg-white border-end shadow-sm min-vh-100 p-3"
         style="width: 280px;">

        <!-- Logo -->
        <a href="/"
           class="d-flex align-items-center gap-3 mb-4 p-2 text-decoration-none text-dark">

            <div class="bg-primary text-white rounded-3 p-2">
                <i class="bi bi-grid-1x2-fill fs-4"></i>
            </div>

            <div>
                <h5 class="fw-bold mb-0">AdminPanel</h5>
                <small class="text-body-secondary">Management System</small>
            </div>
        </a>

        <!-- Main Menu -->
        <div class="mb-2 px-3">
            <small class="text-uppercase text-body-secondary fw-semibold">
                Main Menu
            </small>
        </div>

        <ul class="nav nav-pills flex-column gap-2 mb-auto">

            <li class="nav-item">
                <a href="#"
                   class="nav-link active d-flex align-items-center gap-3 py-3 rounded-3"
                   aria-current="page">
                    <i class="bi bi-speedometer2 fs-5"></i>
                    <span class="fw-medium">Dashboard</span>
                </a>
            </li>

            <li class="nav-item">
                <a href="#"
                   class="nav-link link-body-emphasis d-flex align-items-center gap-3 py-3 rounded-3">
                    <i class="bi bi-house-door fs-5"></i>
                    <span>Home</span>
                </a>
            </li>

            <li class="nav-item">
                <a href="#"
                   class="nav-link link-body-emphasis d-flex align-items-center gap-3 py-3 rounded-3">
                    <i class="bi bi-bag-check fs-5"></i>
                    <span>Orders</span>
                    <span class="badge text-bg-primary rounded-pill ms-auto">
                        12
                    </span>
                </a>
            </li>

            <li class="nav-item">
                <a href="#"
                   class="nav-link link-body-emphasis d-flex align-items-center gap-3 py-3 rounded-3">
                    <i class="bi bi-box-seam fs-5"></i>
                    <span>Products</span>
                </a>
            </li>

            <li class="nav-item">
                <a href="#"
                   class="nav-link link-body-emphasis d-flex align-items-center gap-3 py-3 rounded-3">
                    <i class="bi bi-people fs-5"></i>
                    <span>Customers</span>
                </a>
            </li>

        </ul>

        <!-- Account Menu -->
        <div class="mt-4">
            <div class="px-3 mb-2">
                <small class="text-uppercase text-body-secondary fw-semibold">
                    Account
                </small>
            </div>

            <ul class="nav nav-pills flex-column gap-2">

                <li class="nav-item">
                    <a href="#"
                       class="nav-link link-body-emphasis d-flex align-items-center gap-3 py-3 rounded-3">
                        <i class="bi bi-gear fs-5"></i>
                        <span>Settings</span>
                    </a>
                </li>

                <li class="nav-item">
                    <a href="#"
                       class="nav-link link-body-emphasis d-flex align-items-center gap-3 py-3 rounded-3">
                        <i class="bi bi-question-circle fs-5"></i>
                        <span>Help & Support</span>
                    </a>
                </li>

            </ul>
        </div>

        <hr class="my-3">

        <!-- User Profile -->
        <div class="dropdown">
            <a href="#"
               class="d-flex align-items-center gap-3 p-2 rounded-3 text-decoration-none link-body-emphasis dropdown-toggle"
               data-bs-toggle="dropdown"
               aria-expanded="false">

                <img src="https://github.com/mdo.png"
                     alt="Profile"
                     width="40"
                     height="40"
                     class="rounded-circle border">

                <div class="flex-grow-1">
                    <div class="fw-semibold small">Admin User</div>
                    <small class="text-body-secondary">Administrator</small>
                </div>
            </a>

            <ul class="dropdown-menu shadow border-0">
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
                    <a class="dropdown-item text-danger py-2" href="#">
                        <i class="bi bi-box-arrow-right me-2"></i>
                        Sign Out
                    </a>
                </li>
            </ul>
        </div>

    </div>

</body>
</html>
