<?php
class Semester {
    public static function all() {
        global $pdo;
        return $pdo->query("SELECT * FROM semesters")->fetchAll();
    }

    public static function create($label, $year) {
        global $pdo;
        $stmt = $pdo->prepare("INSERT INTO semesters (label, academic_year) VALUES (?, ?)");
        $stmt->execute([$label, $year]);
    }
}