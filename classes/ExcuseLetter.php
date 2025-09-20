<?php
require_once __DIR__ . "/../core/HandleForms.php";

class ExcuseLetter extends HandleForms {

    public function submitExcuseLetter($studentId, $letterContent) {
        return $this->insert("excuse_letters", [
            "student_id" => $studentId,
            "letter_content" => $this->sanitize($letterContent)
        ]);
    }

    public function getExcuseLettersByStudent($studentId) {
        return $this->query(
            "SELECT id, letter_content, submission_date, status 
             FROM excuse_letters 
             WHERE student_id = ? 
             ORDER BY submission_date DESC",
            [$studentId]
        )->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getAllExcuseLetters() {
        return $this->query(
            "SELECT el.id, s.name as student_name, c.course_name, el.letter_content, el.submission_date, el.status
             FROM excuse_letters el
             JOIN students s ON el.student_id = s.id
             JOIN courses c ON s.course_id = c.id
             ORDER BY el.submission_date DESC"
        )->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getExcuseLettersByCourse($courseId) {
        return $this->query(
            "SELECT el.id, s.name as student_name, c.course_name, el.letter_content, el.submission_date, el.status
             FROM excuse_letters el
             JOIN students s ON el.student_id = s.id
             JOIN courses c ON s.course_id = c.id
             WHERE c.id = ?
             ORDER BY el.submission_date DESC",
             [$courseId]
        )->fetchAll(PDO::FETCH_ASSOC);
    }

    public function updateExcuseLetterStatus($letterId, $status) {
        return $this->update(
            "excuse_letters",
            ["status" => $this->sanitize($status)],
            "id = ?",
            [$letterId]
        );
    }
}
?>