<?php
require_once __DIR__ . "/core/HandleForms.php";

$formHandler = new HandleForms();

session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $formHandler->sanitize($_POST["username"]);
    $password = $formHandler->sanitize($_POST["password"]);
    $role     = $formHandler->sanitize($_POST["role"]);

    if ($formHandler->login($username, $password, $role)) {
        $formHandler->redirectAfterLogin();
    } else {
        $error = "Invalid username or password!";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Attendance System - Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light d-flex justify-content-center align-items-center vh-100">

<div class="card shadow-lg p-4 rounded-3" style="width: 400px;">
    <h3 class="text-center mb-3">Attendance System</h3>

    <?php if (!empty($error)) : ?>
        <div class="alert alert-danger text-center"><?= $error ?></div>
    <?php endif; ?>

    <form method="POST">
        <div class="mb-3">
            <label for="username" class="form-label">Username / Name</label>
            <input type="text" name="username" id="username" class="form-control" required>
        </div>

        <div class="mb-3">
            <label for="password" class="form-label">Password</label>
            <input type="password" name="password" id="password" class="form-control" required>
        </div>

        <div class="mb-3">
            <label for="role" class="form-label">Login as</label>
            <select name="role" id="role" class="form-select" required>
                <option value="student">Student</option>
                <option value="admin">Admin</option>
            </select>
        </div>

        <button type="submit" class="btn btn-primary w-100">Login</button>
        <div class="text-center mt-3">
    <p>Don't have an account? <a href="register.php">Sign up here</a></p>
</div>

    </form>
</div>

</body>
</html>
