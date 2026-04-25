<?php
session_start();
require 'config.php';

$page = $_GET['page'] ?? 'login';

switch ($page) {
    case 'admin.dashboard':
    require 'controllers/AdminController.php';
    (new AdminController())->dashboard();
    break;

case 'admin.semesters':
    require 'controllers/AdminController.php';
    (new AdminController())->semesters();
    break;

case 'admin.courses':
    require 'controllers/AdminController.php';
    (new AdminController())->courses();
    break;

    case 'login':
        require 'controllers/AuthController.php';
        (new AuthController())->login();
        break;

    case 'admin.dashboard':
        echo "Admin Dashboard";
        break;

    case 'professor.grades':
        echo "Professor Page";
        break;

    case 'student.dashboard':
        require 'views/student/dashboard.php';
        break;

    default:
        echo "404";
}