<?php
session_start();
require '../config.php';
require '../models/Grade.php';


$data = json_decode(file_get_contents("php://input"), true);
if ($data) {
    $_POST = $data;
}

if ($_SESSION['role'] !== 'professor') {
    http_response_code(403);
    exit;
}

$action = $_GET['action'] ?? '';

/* ===== GET STUDENTS ===== */
if ($action === 'students') {

    $semId = $_GET['semester_id'];
    $courseId = $_GET['course_id'];

    $stmt = $pdo->prepare("
        SELECT u.id, u.name
        FROM users u
        JOIN enrollments e ON u.id = e.student_id
        WHERE e.semester_id = ?
    ");
    $stmt->execute([$semId]);

    $students = $stmt->fetchAll(PDO::FETCH_ASSOC);

    foreach ($students as &$s) {
        $s['grade'] = Grade::get($s['id'], $courseId, $semId);
    }

    echo json_encode($students);
}

/* ===== SAVE GRADES ===== */
if ($action === 'save') {

    $semId = $_POST['semester_id'];
    $courseId = $_POST['course_id'];
    $grades = $_POST['grades'];

    foreach ($grades as $g) {
        Grade::upsert(
            $g['student_id'],
            $courseId,
            $semId,
            $_SESSION['user_id'],
            $g['grade']
        );
    }

    echo json_encode(['success' => true]);
}