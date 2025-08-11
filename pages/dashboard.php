


<?php
require_once  __DIR__ . '/../classes/SessionManager.php';
require_once  __DIR__ . '/../classes/Student.php';
SessionManager::start();

// echo SessionManager::get("logged_in");

if (!SessionManager::get('logged_in')) {
    header("Location: login.php");
    exit;
}

?>

<h1>Welcome, <?php echo SessionManager::get('username'); ?>!</h1>
<a href="add_student.php">Add Student</a>       &nbsp; &nbsp;  <!-- for space -->
<a href="view_students.php">View Students</a>    &nbsp;&nbsp;
<a href="logout.php">Logout</a>

