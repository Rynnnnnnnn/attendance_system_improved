<?php
session_start();
if ($_SESSION['role'] !== 'student') {
    header("Location: /attendance_system_OOP/index.php");
    exit;
}
require_once "../classes/Attendance.php";
require_once "../classes/ExcuseLetter.php";

$attendance = new Attendance();
$excuseLetter = new ExcuseLetter();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST['time_in'])) {
        $attendance->markAttendance($_SESSION['user_id'], $_POST['time_in']);
    }

    if (isset($_POST['letter_content'])) {
        $excuseLetter->submitExcuseLetter($_SESSION['user_id'], $_POST['letter_content']);
    }
}

$myLetters = $excuseLetter->getExcuseLettersByStudent($_SESSION['user_id']);

?>
<!DOCTYPE html>
<html>
<head>
    <title>Student Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-5">
    <h2>Welcome Student, <?php echo $_SESSION['username']; ?></h2>
    <a href="logout.php" class="btn btn-danger mb-3">Logout</a>

    <div class="row">
        <div class="col-md-6">
            <h4>Mark Attendance</h4>
            <form method="POST">
                <input type="time" name="time_in" class="form-control mb-2" required>
                <button class="btn btn-success">Submit</button>
            </form>
            <a href="/attendance_system_OOP/public/attendance_history.php" class="btn btn-info mt-3">View Attendance History</a>
        </div>
        <div class="col-md-6">
            <h4>Submit Excuse Letter</h4>
            <form method="POST">
                <textarea name="letter_content" class="form-control mb-2" rows="5" placeholder="Write your excuse letter here..." required></textarea>
                <button class="btn btn-primary">Submit Letter</button>
            </form>
        </div>
    </div>

    <hr class="my-5">

    <h4>My Excuse Letters</h4>
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Date Submitted</th>
                <th>Letter</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($myLetters as $letter): ?>
                <tr>
                    <td><?php echo $letter['submission_date']; ?></td>
                    <td><?php echo $letter['letter_content']; ?></td>
                    <td><?php echo $letter['status']; ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

</body>
</html>