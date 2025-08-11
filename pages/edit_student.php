<?php

require_once  __DIR__ . '/../classes/SessionManager.php';
require_once  __DIR__ . '/../classes/Student.php';


SessionManager::start();
if (!SessionManager::get('logged_in')) {
    header("Location: login.php");
    exit;
}

$id = $_GET['id'] ?? null;
$student = Student::getById($id);

if (!$student) {
    echo "Student not found!";
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    Student::update($id, $_POST['name'], $_POST['age'], $_POST['email'], $_POST['course']);
    header("Location: view_students.php");
    exit;
}
?>

<h2>Edit Student</h2>
<form method="POST">
    <input type="text" name="name" value="<?= htmlspecialchars($student['name']) ?>" required><br><br>
    <input type="number" name="age" value="<?= htmlspecialchars($student['age']) ?>" required><br><br>
    <input type="email" name="email" value="<?= htmlspecialchars($student['email']) ?>" required><br><br>
    <input type="text" name="course" value="<?= htmlspecialchars($student['course']) ?>" required><br><br>
    <button type="submit">Update</button>
</form>
<a href="view_students.php">Back</a>
