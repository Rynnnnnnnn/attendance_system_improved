<?php
require_once __DIR__ . "/core/HandleForms.php";

$formHandler = new HandleForms();

$courses = $formHandler->fetchAll("courses");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $formHandler->sanitize($_POST["username"]);
    $password = $formHandler->sanitize($_POST["password"]);
    $role     = $formHandler->sanitize($_POST["role"]);

    $course_id = ($role === "student" && !empty($_POST["course_id"])) ? intval($_POST["course_id"]) : null;
    $year_level = ($role === "student" && !empty($_POST["year_level"])) ? intval($_POST["year_level"]) : null;

    if ($formHandler->register($username, $password, $role, $course_id, $year_level)) {
        header("Location: index.php?registered=1");
        exit;
    } else {
        $error = "Registration failed. Username may already exist.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - Attendance System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light d-flex justify-content-center align-items-center vh-100">

<div class="card shadow-lg p-4 rounded-3" style="width: 420px;">
    <h3 class="text-center mb-3">Create an Account</h3>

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
            <label for="role" class="form-label">Register as</label>
            <select name="role" id="role" class="form-select" required onchange="toggleStudentFields()">
                <option value="student">Student</option>
                <option value="admin">Admin</option>
            </select>
        </div>

        <div id="studentFields">
            <div class="mb-3">
                <label for="course_id" class="form-label">Course</label>
                <select name="course_id" id="course_id" class="form-select">
                    <?php foreach ($courses as $course): ?>
                        <option value="<?= $course['id'] ?>"><?= htmlspecialchars($course['course_name']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="mb-3">
                <label for="year_level" class="form-label">Year Level</label>
                <select name="year_level" id="year_level" class="form-select">
                    <option value="1">1st Year</option>
                    <option value="2">2nd Year</option>
                    <option value="3">3rd Year</option>
                    <option value="4">4th Year</option>
                </select>
            </div>
        </div>

        <button type="submit" class="btn btn-success w-100">Register</button>
    </form>

    <div class="text-center mt-3">
        <p>Already have an account? <a href="index.php">Login here</a></p>
    </div>
</div>

<script>
function toggleStudentFields() {
    const role = document.getElementById("role").value;
    const studentFields = document.getElementById("studentFields");
    studentFields.style.display = role === "student" ? "block" : "none";
}
toggleStudentFields();
</script>

</body>
</html>
