<?php
require_once __DIR__ . "/../core/HandleForms.php";

class Attendance extends HandleForms {
    public function markAttendance($studentId, $timeIn) {
        $status = (strtotime($timeIn) > strtotime("08:00:00")) ? "Late" : "Present";
        $this->insert("attendance", [
            "student_id" => $studentId,
            "date"       => date("Y-m-d"),
            "time_in"    => $timeIn,
            "status"     => $status
        ]);
    }
}
?>

