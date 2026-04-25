<?php
class Course {
    public static function create($name, $credits, $semId) {
        global $pdo;
        $stmt = $pdo->prepare("INSERT INTO courses (name, credits, semester_id) VALUES (?, ?, ?)");
        $stmt->execute([$name, $credits, $semId]);
    }

    public static function all() {
        global $pdo;
        return $pdo->query("SELECT * FROM courses")->fetchAll();
    }
}