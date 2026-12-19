<?php

require_once __DIR__ . '/../includes/auth_check.php';
require_once __DIR__ . '/../config/database.php';

$conn = getDB();

if ($_SERVER['REQUEST_METHOD'] === "POST") {

    $id = (int) ($_POST['id'] ?? 0);

    if ($id > 0) {

        $sql = "DELETE FROM categories WHERE id = ?";

        $stmt = mysqli_prepare($conn, $sql);

        mysqli_stmt_bind_param($stmt, 'i', $id);

        mysqli_stmt_execute($stmt);

        mysqli_stmt_close($stmt);
    }
}

mysqli_close($conn);

header("Location: index.php");
exit();