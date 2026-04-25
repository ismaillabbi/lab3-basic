<?php require 'views/layout/header.php'; ?>

<h2>Semesters</h2>

<form method="POST" class="card p-3 mb-3 shadow">
    <input name="label" class="form-control mb-2" placeholder="S1" required>
    <input name="year" class="form-control mb-2" placeholder="2025" required>
    <button class="btn btn-primary">Add Semester</button>
</form>

<ul class="list-group">
<?php foreach ($semesters as $s): ?>
    <li class="list-group-item">
        <?= $s['label'] ?> - <?= $s['academic_year'] ?>
    </li>
<?php endforeach; ?>
</ul>

<?php require 'views/layout/footer.php'; ?>