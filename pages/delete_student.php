<?php

require_once  __DIR__ . '/../classes/SessionManager.php';
require_once  __DIR__ . '/../classes/Student.php';

SessionManager::start();
if (!SessionManager::get('logged_in')) {
    header("Location: login.php");
    exit;
}

$id = $_GET['id'] ?? null;
if ($id) {
    Student::delete($id);
}
header("Location: view_students.php");
exit;
