<?php
require_once __DIR__ . '/includes/db.php';

unset($_SESSION['kzm_user_id']);
header('Location: ' . url('index.php'));
exit;
