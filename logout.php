<?php
require_once __DIR__ . '/includes/config.php';

unset($_SESSION['user']);

$_SESSION['flash_message'] = 'You have been logged out successfully.';
$_SESSION['flash_type']    = 'success';

header('Location: login.php');
exit;
