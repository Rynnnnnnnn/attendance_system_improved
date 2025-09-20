<?php
session_start();
if ($_SESSION['role'] !== 'student') {
    header("Location: index.php");
    exit;
}
require_once "../classes/Student.php";

$student = new Student();
$records = $student->getAttendanceHistory($_SESSION['user_id']);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Attendance History</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-5">
    <h2>Your Attendance History</h2>
    <a href="student_dashboard.php" class="btn btn-secondary mb-3">Back</a>
    <table class="table table-striped">
        <thead>
            <tr>
                <th>Date</th>
                <th>Time In</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($records as $row): ?>
                <tr>
                    <td><?= $row['date']; ?></td>
                    <td><?= $row['time_in']; ?></td>
                    <td><?= $row['status']; ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</body>
</html>
