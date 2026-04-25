<!DOCTYPE html>
<html>
<head>
    <title>University System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>

<nav class="navbar navbar-dark bg-dark">
    <div class="container-fluid">
        <span class="navbar-brand">🎓 University System</span>

        <div>
            <?php if(isset($_SESSION['name'])): ?>
                <span class="text-white me-3"><?= $_SESSION['name'] ?></span>
                <a href="?page=logout" class="btn btn-danger btn-sm">Logout</a>
            <?php endif; ?>
        </div>
    </div>
</nav>

<div class="container mt-4">