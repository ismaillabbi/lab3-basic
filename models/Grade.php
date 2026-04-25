<?php
class Grade {

    public static function get($studentId, $courseId, $semId) {
        global $pdo;
        $stmt = $pdo->prepare("
            SELECT grade FROM grades 
            WHERE student_id=? AND course_id=? AND semester_id=?
        ");
        $stmt->execute([$studentId, $courseId, $semId]);
        return $stmt->fetchColumn();
    }

    public static function upsert($studentId, $courseId, $semId, $profId, $grade) {
        global $pdo;
        $stmt = $pdo->prepare("
            INSERT INTO grades (student_id, course_id, semester_id, professor_id, grade)
            VALUES (?, ?, ?, ?, ?)
            ON DUPLICATE KEY UPDATE grade=VALUES(grade)
        ");
        $stmt->execute([$studentId, $courseId, $semId, $profId, $grade]);
    }
}