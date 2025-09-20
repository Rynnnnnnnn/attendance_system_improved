<?php
require_once __DIR__ . "/../core/HandleForms.php";

class Admin extends HandleForms {

    public function addCourse($courseName) {
        $this->insert("courses", [
            "course_name" => $this->sanitize($courseName)
        ]);
    }

    public function editCourse($courseId, $newName) {
        return $this->update(
            "courses",
            ["course_name" => $this->sanitize($newName)],
            "id = ?",
            [$courseId]
        );
    }

    public function deleteCourse($courseId) {
        return $this->delete(
            "courses",
            "id = ?",
            [$courseId]
        );
    }

    public function viewAttendanceByCourseAndYear($courseId, $year) {
        return $this->query(
            "SELECT s.name, a.date, a.time_in, a.status 
             FROM attendance a
             JOIN students s ON a.student_id = s.id
             WHERE s.course_id = ? AND s.year_level = ?
             ORDER BY a.date DESC",
            [$courseId, $year]
        )->fetchAll(PDO::FETCH_ASSOC);
    }

    public function viewAttendanceByProgramAndYear($programName, $year) {
        return $this->query(
            "SELECT s.name AS student_name, c.course_name, s.year_level, a.date, a.time_in, a.status
             FROM attendance a
             JOIN students s ON a.student_id = s.id
             JOIN courses c ON s.course_id = c.id
             WHERE c.course_name = ? AND s.year_level = ?
             ORDER BY a.date DESC",
            [$this->sanitize($programName), $year]
        )->fetchAll(PDO::FETCH_ASSOC);
    }
}
?>
