<?php
session_start();
require '../config.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'student') {
    http_response_code(403);
    exit;
}

$studentId = $_SESSION['user_id'];

/* ===== جلب الفصول ===== */
$stmt = $pdo->prepare("
    SELECT DISTINCT s.id, s.label
    FROM semesters s
    JOIN enrollments e ON e.semester_id = s.id
    WHERE e.student_id = ?
");
$stmt->execute([$studentId]);

$semesters = $stmt->fetchAll(PDO::FETCH_ASSOC);

$result = [];

foreach ($semesters as $sem) {

    $stmt2 = $pdo->prepare("
        SELECT c.name, c.credits, g.grade
        FROM courses c
        LEFT JOIN grades g 
            ON g.course_id = c.id 
            AND g.student_id = ?
        WHERE c.semester_id = ?
    ");
    $stmt2->execute([$studentId, $sem['id']]);

    $courses = $stmt2->fetchAll(PDO::FETCH_ASSOC);

    $total = 0;
    $credits = 0;

    foreach ($courses as $c) {
        if ($c['grade'] !== null) {
            $total += $c['grade'] * $c['credits'];
            $credits += $c['credits'];
        }
    }

    $gpa = $credits ? round($total / $credits, 2) : 0;

    $result[] = [
        'semester' => $sem['label'],
        'gpa' => $gpa
    ];
}

/* ✅ هذا هو الصحيح */
echo json_encode($result);