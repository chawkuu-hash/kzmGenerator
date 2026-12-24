<?php
require_once __DIR__ . '/../includes/db.php';
$_SESSION = [];
session_destroy();
header('Location: ' . url('admin/login.php'));
exit;
