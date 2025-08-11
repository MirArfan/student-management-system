<?php
require_once  __DIR__ . '/../classes/SessionManager.php';
require_once  __DIR__ . '/../classes/Student.php';

SessionManager::start();
if (!SessionManager::get('logged_in')) {
    header("Location: login.php");
    exit;
}

$students = Student::getAll();
?>

<h2>Student List</h2>
<a href="add_student.php">Add New Student</a> &nbsp; &nbsp;
<a href="dashboard.php">Dashboard</a>
<br><br>

<table border="1" cellpadding="5">
    <tr>
        <th>Name</th>
        <th>Age</th>
        <th>Email</th>
        <th>Course</th>
        <th>Actions</th>
    </tr>
    <?php foreach ($students as $s): ?>
    <tr>
        <td><?= htmlspecialchars($s['name']) ?></td>
        <td><?= htmlspecialchars($s['age']) ?></td>
        <td><?= htmlspecialchars($s['email']) ?></td>
        <td><?= htmlspecialchars($s['course']) ?></td>
        <td>
            <a href="edit_student.php?id=<?= $s['id'] ?>">Edit</a> &nbsp; &nbsp;
            <a href="delete_student.php?id=<?= $s['id'] ?>" onclick="return confirm('Delete this student?')">Delete</a>
        </td>
    </tr>
    <?php endforeach; ?>
</table>