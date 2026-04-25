
<h2>Courses</h2>

<form method="POST">
    <input name="name" placeholder="Course name" required>
    <input name="credits" placeholder="Credits" required>

    <select name="semester_id">
        <?php foreach ($semesters as $s): ?>
            <option value="<?= $s['id'] ?>">
                <?= $s['label'] ?>
            </option>
        <?php endforeach; ?>
    </select>

    <button>Add Course</button>
</form>

<hr>

<ul>
<?php foreach ($courses as $c): ?>
    <li><?= $c['name'] ?> (<?= $c['credits'] ?>)</li>
<?php endforeach; ?>
</ul>

<br>
<a href="?page=admin.dashboard">⬅ Back</a>