<?php
session_start();
if ($_SESSION['role'] !== 'admin') {
    header("Location: index.php");
    exit;
}
require_once "../classes/Admin.php";
require_once "../classes/ExcuseLetter.php";

$admin = new Admin();
$excuseLetter = new ExcuseLetter();

// Add course
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['add'])) {
    $admin->addCourse($_POST['course_name']);
}

// Edit course
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['edit'])) {
    $admin->editCourse($_POST['course_id'], $_POST['course_name']);
}

// Delete course
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['delete'])) {
    $admin->deleteCourse($_POST['course_id']);
}

// Attendance check
$attendanceRecords = [];
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['check_attendance'])) {
    $attendanceRecords = $admin->viewAttendanceByProgramAndYear($_POST['program_name'], $_POST['year_level']);
}

// Handle Excuse Letter Actions
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['update_letter_status'])) {
    $excuseLetter->updateExcuseLetterStatus($_POST['letter_id'], $_POST['status']);
}

$courses = $admin->fetchAll("courses");

// Fetch excuse letters
$selectedCourse = $_GET['course_id'] ?? 'all';
if ($selectedCourse === 'all') {
    $letters = $excuseLetter->getAllExcuseLetters();
} else {
    $letters = $excuseLetter->getExcuseLettersByCourse($selectedCourse);
}

?>
<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-5">
    <h2>Welcome Admin</h2>
    <a href="logout.php" class="btn btn-danger mb-3">Logout</a>

    <div class="row">
        <div class="col-md-6">
            <h4>Add Course</h4>
            <form method="POST" class="mb-4">
                <input type="text" name="course_name" placeholder="Course Name" class="form-control mb-2" required>
                <button type="submit" name="add" class="btn btn-success">Add</button>
            </form>

            <h4>Courses</h4>
            <table class="table table-bordered">
                <tr>
                    <th>ID</th>
                    <th>Course Name</th>
                    <th>Actions</th>
                </tr>
                <?php foreach($courses as $c): ?>
                <tr>
                    <td><?= $c['id']; ?></td>
                    <td><?= htmlspecialchars($c['course_name']); ?></td>
                    <td>
                        <form method="POST" class="d-inline">
                            <input type="hidden" name="course_id" value="<?= $c['id']; ?>">
                            <input type="text" name="course_name" value="<?= htmlspecialchars($c['course_name']); ?>" class="form-control d-inline w-50" required>
                            <button type="submit" name="edit" class="btn btn-warning btn-sm">Edit</button>
                        </form>

                        <form method="POST" class="d-inline" onsubmit="return confirm('Delete this course?');">
                            <input type="hidden" name="course_id" value="<?= $c['id']; ?>">
                            <button type="submit" name="delete" class="btn btn-danger btn-sm">Delete</button>
                        </form>
                    </td>
                </tr>
                <?php endforeach; ?>
            </table>
        </div>
        <div class="col-md-6">
            <h4 class="mt-5">Check Attendance by Program & Year</h4>
            <form method="POST" class="mb-3">
                <select name="program_name" class="form-select d-inline w-25" required>
                    <option value="">Select Program</option>
                    <?php foreach($courses as $c): ?>
                        <option value="<?= htmlspecialchars($c['course_name']); ?>"><?= htmlspecialchars($c['course_name']); ?></option>
                    <?php endforeach; ?>
                </select>

                <select name="year_level" class="form-select d-inline w-25" required>
                    <option value="">Select Year</option>
                    <option value="1">1st Year</option>
                    <option value="2">2nd Year</option>
                    <option value="3">3rd Year</option>
                    <option value="4">4th Year</option>
                </select>

                <button type="submit" name="check_attendance" class="btn btn-primary">Check Attendance</button>
            </form>

            <?php if (!empty($attendanceRecords)): ?>
            <h5>Attendance Records</h5>
            <table class="table table-striped">
                <tr>
                    <th>Student</th>
                    <th>Program</th>
                    <th>Year</th>
                    <th>Date</th>
                    <th>Time In</th>
                    <th>Status</th>
                </tr>
                <?php foreach($attendanceRecords as $row): ?>
                <tr>
                    <td><?= htmlspecialchars($row['student_name']); ?></td>
                    <td><?= htmlspecialchars($row['course_name']); ?></td>
                    <td><?= $row['year_level']; ?></td>
                    <td><?= $row['date']; ?></td>
                    <td><?= $row['time_in']; ?></td>
                    <td><?= $row['status']; ?></td>
                </tr>
                <?php endforeach; ?>
            </table>
            <?php endif; ?>
        </div>
    </div>

    <hr class="my-5">

    <h4>Excuse Letters</h4>
    <form method="GET" class="mb-3">
        <select name="course_id" class="form-select d-inline w-25" onchange="this.form.submit()">
            <option value="all">All Courses</option>
            <?php foreach($courses as $c): ?>
                <option value="<?= $c['id']; ?>" <?= ($selectedCourse == $c['id']) ? 'selected' : ''; ?>><?= htmlspecialchars($c['course_name']); ?></option>
            <?php endforeach; ?>
        </select>
    </form>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Student</th>
                <th>Course</th>
                <th>Date Submitted</th>
                <th>Letter</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($letters as $letter): ?>
                <tr>
                    <td><?= htmlspecialchars($letter['student_name']); ?></td>
                    <td><?= htmlspecialchars($letter['course_name']); ?></td>
                    <td><?= $letter['submission_date']; ?></td>
                    <td><?= htmlspecialchars($letter['letter_content']); ?></td>
                    <td><?= $letter['status']; ?></td>
                    <td>
                        <?php if ($letter['status'] === 'pending'): ?>
                            <form method="POST" class="d-inline">
                                <input type="hidden" name="letter_id" value="<?= $letter['id']; ?>">
                                <input type="hidden" name="status" value="approved">
                                <button type="submit" name="update_letter_status" class="btn btn-success btn-sm">Approve</button>
                            </form>
                            <form method="POST" class="d-inline">
                                <input type="hidden" name="letter_id" value="<?= $letter['id']; ?>">
                                <input type="hidden" name="status" value="rejected">
                                <button type="submit" name="update_letter_status" class="btn btn-danger btn-sm">Reject</button>
                            </form>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

</body>
</html>