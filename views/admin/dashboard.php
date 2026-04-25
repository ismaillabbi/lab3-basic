<?php require 'views/layout/header.php'; ?>

<h2>Admin Dashboard</h2>

<div class="row mt-3">

    <div class="col-md-3">
        <a href="?page=admin.semesters" class="btn btn-primary w-100">Semesters</a>
    </div>

    <div class="col-md-3">
        <a href="?page=admin.courses" class="btn btn-success w-100">Courses</a>
    </div>

    <div class="col-md-3">
        <a href="?page=admin.assignments" class="btn btn-warning w-100">Assignments</a>
    </div>

    <div class="col-md-3">
        <a href="?page=admin.enrollments" class="btn btn-info w-100">Enrollments</a>
    </div>

</div>

<?php require 'views/layout/footer.php'; ?>