<?php
require_once __DIR__ . "/../core/HandleForms.php";

class Student extends HandleForms {

    public function getAttendanceHistory($studentId) {
        return $this->query(
            "SELECT date, time_in, status 
             FROM attendance 
             WHERE student_id = ? 
             ORDER BY date DESC",
            [$studentId]
        )->fetchAll(PDO::FETCH_ASSOC);
    }

    public function register($username, $password, $role, $course_id = null, $year_level = null) {
        if ($role !== "student") {
            throw new Exception("This method is only for registering students.");
        }

        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

        $this->insert("students", [
            "name"       => $this->sanitize($username),
            "course_id"  => $course_id,
            "year_level" => $year_level,
            "password"   => $hashedPassword
        ]);
    }
}
?>
