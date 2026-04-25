<?php
class GPA {
    public static function calculate($studentId) {
        global $pdo;

        $stmt = $pdo->prepare("
            SELECT g.grade, c.credits
            FROM grades g
            JOIN courses c ON g.course_id = c.id
            WHERE g.student_id = ?
        ");
        $stmt->execute([$studentId]);

        $total = 0;
        $credits = 0;

        foreach ($stmt as $row) {
            $total += $row['grade'] * $row['credits'];
            $credits += $row['credits'];
        }

        return $credits ? round($total / $credits, 2) : 0;
    }
}