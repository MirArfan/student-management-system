<?php
require_once __DIR__ . '/../classes/SessionManager.php';
require_once  __DIR__ . '/../classes/Student.php';



SessionManager::start();
if(!SessionManager::get('logged_in')){
    header("Location: login.php");
    exit;
}
// var_dump($_SESSION['logged_in'] ?? 'not logged_in ');

if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $student = new Student($_POST['name'], $_POST['age'], $_POST['email'], $_POST['course']);
    $student->save();
    header("Location: view_students.php");
    exit;
}
?>

<h2>Add Student</h2>
<form method="POST">
    <input type="text" name="name" placeholder="Name" required><br><br>
    <input type="number" name="age" placeholder="Age" required><br><br>
    <input type="email" name="email" placeholder="Email" required><br><br>
    <input type="text" name="course" placeholder="Course" required><br><br>
    <button type="submit">Save</button>
</form>
<a href="dashboard.php">Back</a>

