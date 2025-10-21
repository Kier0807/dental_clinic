<?php
/**
 * Application Configuration
 * Dental Clinic Management System
 */

// Error Reporting
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Timezone
date_default_timezone_set('America/New_York');

// Application Settings
define('APP_NAME', 'Dental Clinic Management System');
define('APP_VERSION', '1.0.0');
define('APP_URL', 'http://localhost/dental_clinic_m');

// Path Settings
define('BASE_PATH', dirname(__DIR__));
define('UPLOAD_PATH', BASE_PATH . '/uploads');
define('LOGS_PATH', BASE_PATH . '/logs');

// Session Settings
define('SESSION_LIFETIME', 3600); // 1 hour
define('SESSION_NAME', 'DENTAL_CLINIC_SESSION');

// Security Settings
define('PASSWORD_MIN_LENGTH', 8);
define('MAX_LOGIN_ATTEMPTS', 5);
define('LOCKOUT_TIME', 900); // 15 minutes

// Pagination
define('RECORDS_PER_PAGE', 10);

// File Upload Settings
define('MAX_FILE_SIZE', 5242880); // 5MB
define('ALLOWED_FILE_TYPES', ['jpg', 'jpeg', 'png', 'pdf', 'doc', 'docx']);

// Role IDs
define('ROLE_ADMIN', 1);
define('ROLE_DOCTOR', 2);
define('ROLE_PATIENT', 3);

// Create necessary directories
$directories = [UPLOAD_PATH, LOGS_PATH];
foreach ($directories as $dir) {
    if (!is_dir($dir)) {
        mkdir($dir, 0755, true);
    }
}

// Start session
if (session_status() === PHP_SESSION_NONE) {
    session_name(SESSION_NAME);
    session_start();
}

// Autoloader
spl_autoload_register(function ($class) {
    $paths = [
        BASE_PATH . '/classes/',
        BASE_PATH . '/middleware/',
        BASE_PATH . '/models/'
    ];
    
    foreach ($paths as $path) {
        $file = $path . $class . '.php';
        if (file_exists($file)) {
            require_once $file;
            return;
        }
    }
});

// Include database configuration
require_once __DIR__ . '/database.php';
