<?php
require_once 'models/Semester.php';
require_once 'models/Course.php';

class AdminController {

    public function dashboard() {
        requireRole('admin');
       require 'views/admin/dashboard.php';
    }

    public function semesters() {
        requireRole('admin');

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            Semester::create($_POST['label'], $_POST['year']);
        }

        $semesters = Semester::all();
        require 'views/admin/semesters.php';
    }

    public function courses() {
        requireRole('admin');

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            Course::create($_POST['name'], $_POST['credits'], $_POST['semester_id']);
        }

        $courses = Course::all();
        $semesters = Semester::all();
        require 'views/admin/courses.php';
    }
}