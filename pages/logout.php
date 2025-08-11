<?php
require_once  __DIR__ . '/../classes/SessionManager.php';

SessionManager::start();
SessionManager::destroy();
header("Location: login.php");
exit;