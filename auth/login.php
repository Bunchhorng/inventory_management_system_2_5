<?php
    require_once __DIR__ . '/../config/database.php';

    $conn = getDB();

    $error = "";

    if ($_SERVER["REQUEST_METHOD"] === "POST") {

        $email = trim($_POST["email"] ?? "");
        $password = $_POST["password"] ?? "";

        if (empty($email) || $password === "") {
            $error = "Email and password are required.";
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $error = "Invalid email address.";
        } else {

            // Find user by email
            $stmt = $conn->prepare(
                "SELECT id, username, email, password, role, status
                FROM users
                WHERE email = ?
                LIMIT 1"
            );

            $stmt->bind_param("s", $email);
            $stmt->execute();

            $stmt->bind_result(
                $id,
                $username,
                $userEmail,
                $hashedPassword,
                $role,
                $status
            );

            if ($stmt->fetch()) {
                $user = [
                    "id" => $id,
                    "username" => $username,
                    "email" => $userEmail,
                    "password" => $hashedPassword,
                    "role" => $role,
                    "status" => $status
                ];
            } else {
                $user = null;
            }

            $stmt->close();

            if ($user && password_verify($password, $user["password"])) {

                if ($user["status"] !== "active") {
                    $error = "Your account is not active.";
                } else {

                    // Prevent session fixation
                    session_regenerate_id(true);

                    // Store user information
                    $_SESSION["user_id"] = $user["id"];
                    $_SESSION["username"] = $user["username"];
                    $_SESSION["email"] = $user["email"];
                    $_SESSION["role"] = $user["role"];

                    // Redirect after login
                    header("Location: ../dashboard.php");
                    exit;
                }

            } else {
                $error = "Invalid email or password.";
                 header("Location: ../login.php");
                exit;
            }
        }
    }

    $conn->close();


    require_once __DIR__ . '/../includes/header.php';
?>
<body class="bg-body-tertiary">

    <main class="container min-vh-100 d-flex align-items-center justify-content-center py-5">

        <div class="row g-0 bg-white rounded-4 shadow-lg overflow-hidden w-100">

            <!-- LEFT: BRANDING SECTION -->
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

                <!-- Welcome Information -->
                <div class="py-5">

                    <div class="bg-white bg-opacity-25 rounded-circle d-inline-flex p-4 mb-4">
                        <i class="bi bi-box-seam display-3"></i>
                    </div>

                    <h1 class="display-6 fw-bold mb-3">
                        Welcome Back to InventoryPro!
                    </h1>

                    <p class="fs-5 text-white-50 mb-4">
                        Your inventory management workspace is
                        ready. Sign in to organize products,
                        manage categories, and simplify
                        your daily operations.
                    </p>

                    <div class="d-flex align-items-center gap-3 mb-3">
                        <i class="bi bi-check-circle-fill fs-5"></i>
                        <span>Manage products efficiently</span>
                    </div>

                    <div class="d-flex align-items-center gap-3 mb-3">
                        <i class="bi bi-check-circle-fill fs-5"></i>
                        <span>Organize your categories</span>
                    </div>

                    <div class="d-flex align-items-center gap-3">
                        <i class="bi bi-check-circle-fill fs-5"></i>
                        <span>Access your inventory workspace</span>
                    </div>

                </div>

                <!-- Copyright -->
                <small class="text-white-50">
                    &copy; InventoryPro. All rights reserved.
                </small>

            </div>

            <!-- RIGHT: LOGIN FORM -->
            <div class="col-lg-7 p-4 p-md-5 d-flex flex-column justify-content-center">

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

                <!-- Login Header -->
                <div class="mb-4">

                    <span class="badge bg-primary-subtle text-primary rounded-pill px-3 py-2 mb-3">
                        <i class="bi bi-shield-lock me-1"></i>
                        Secure Sign In
                    </span>

                    <h2 class="fw-bold mb-2">
                        Welcome Back!
                    </h2>

                    <p class="text-body-secondary">
                        Enter your credentials to access your account.
                    </p>

                </div>

                <!-- LOGIN FORM: UI ONLY -->
                <form method="post">

                    <!-- Email -->
                    <div class="mb-4">

                        <label for="email" class="form-label fw-semibold">
                            Email Address
                        </label>

                        <div class="input-group">
                            <span class="input-group-text bg-body-tertiary">
                                <i class="bi bi-envelope"></i>
                            </span>

                            <input type="email"
                                   id="email"
                                   name="email"
                                   class="form-control py-3"
                                   placeholder="Enter your email">
                        </div>

                    </div>

                    <!-- Password -->
                    <div class="mb-3">

                        <label for="password" class="form-label fw-semibold">
                            Password
                        </label>

                        <div class="input-group">
                            <span class="input-group-text bg-body-tertiary">
                                <i class="bi bi-lock"></i>
                            </span>

                            <input type="password"
                                   id="password"
                                   name="password"
                                   class="form-control py-3"
                                   placeholder="Enter your password">
                        </div>

                    </div>

                    <!-- Remember Me / Forgot Password -->
                    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">

                        <div class="form-check">
                            <input class="form-check-input"
                                   type="checkbox"
                                   id="rememberMe">

                            <label class="form-check-label text-body-secondary small"
                                   for="rememberMe">
                                Remember me
                            </label>
                        </div>

                        <a href="#"
                           class="text-primary small fw-semibold text-decoration-none">
                            Forgot Password?
                        </a>

                    </div>

                    <!-- Login Button -->
                    <button type="submit"
                            class="btn btn-primary btn-lg w-100 rounded-3 fw-semibold py-3">
                        <i class="bi bi-box-arrow-in-right me-2"></i>
                        Sign In
                        <i class="bi bi-arrow-right ms-2"></i>
                    </button>

                </form>

                <!-- Register Link -->
                <div class="text-center mt-4">
                    <p class="text-body-secondary mb-0">
                        Don't have an account?
                        <a href="register.php"
                           class="text-primary fw-semibold text-decoration-none">
                            Create Account
                        </a>
                    </p>
                </div>

                <!-- Footer Divider -->
                <div class="d-flex align-items-center gap-3 my-4">
                    <hr class="flex-grow-1">
                    <small class="text-body-secondary">
                        InventoryPro
                    </small>
                    <hr class="flex-grow-1">
                </div>

                <!-- Footer Message -->
                <p class="text-center small text-body-secondary mb-0">
                    <i class="bi bi-shield-check text-success me-1"></i>
                    Your inventory workspace starts here.
                </p>

            </div>

        </div>

    </main>
</body>

