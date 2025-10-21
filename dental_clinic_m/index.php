<?php
require_once 'config/config.php';

$auth = new Auth();

// Redirect to login if not authenticated
if (!$auth->isLoggedIn()) {
    header('Location: login.php');
    exit;
}

// Redirect to appropriate dashboard based on role
$user = $auth->getCurrentUser();
switch ($user['role_id']) {
    case ROLE_ADMIN:
        header('Location: admin/dashboard.php');
        break;
    case ROLE_DOCTOR:
        header('Location: doctor/dashboard.php');
        break;
    case ROLE_PATIENT:
        header('Location: patient/dashboard.php');
        break;
    default:
        header('Location: login.php');
}
exit;
