<?php
/**
 * Dental Clinic Management System
 * Main Application Entry Point
 */

// Start session
session_start();

// Set error reporting
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Load environment variables
if (file_exists(__DIR__ . '/../.env')) {
    $lines = file(__DIR__ . '/../.env', FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    foreach ($lines as $line) {
        if (strpos($line, '=') !== false && strpos($line, '#') !== 0) {
            list($key, $value) = explode('=', $line, 2);
            $_ENV[trim($key)] = trim($value);
        }
    }
}

// Autoloader
spl_autoload_register(function ($class) {
    $prefix = 'DentalClinic\\';
    $baseDir = __DIR__ . '/../src/';
    
    $len = strlen($prefix);
    if (strncmp($prefix, $class, $len) !== 0) {
        return;
    }
    
    $relativeClass = substr($class, $len);
    $file = $baseDir . str_replace('\\', '/', $relativeClass) . '.php';
    
    if (file_exists($file)) {
        require $file;
    }
});

use DentalClinic\Core\Router;
use DentalClinic\Core\Auth;
use DentalClinic\Controllers\AuthController;
use DentalClinic\Controllers\DashboardController;

// Initialize router
$router = new Router();

// Register middleware
$router->middleware('auth', Router::authMiddleware());
$router->middleware('admin', Router::roleMiddleware('admin'));
$router->middleware('doctor', Router::roleMiddleware('doctor'));
$router->middleware('patient', Router::roleMiddleware('patient'));

// Check for remember token
$authController = new AuthController();
if (!Auth::check()) {
    $authController->rememberLogin();
}

// Authentication routes
$router->get('/', function() {
    if (Auth::check()) {
        $role = Auth::role();
        switch ($role) {
            case 'admin':
                header('Location: /admin/dashboard');
                break;
            case 'doctor':
                header('Location: /doctor/dashboard');
                break;
            case 'patient':
                header('Location: /patient/dashboard');
                break;
            default:
                header('Location: /login');
        }
        exit;
    } else {
        header('Location: /login');
        exit;
    }
});

$router->get('/login', [$authController, 'showLogin']);
$router->post('/login', [$authController, 'login']);
$router->get('/logout', [$authController, 'logout']);

// Dashboard routes
$dashboardController = new DashboardController();

// Admin routes
$router->get('/admin/dashboard', [$dashboardController, 'admin'], ['auth', 'admin']);

// Doctor routes
$router->get('/doctor/dashboard', [$dashboardController, 'doctor'], ['auth', 'doctor']);

// Patient routes
$router->get('/patient/dashboard', [$dashboardController, 'patient'], ['auth', 'patient']);

// API routes
$router->get('/api/dashboard/data', [$dashboardController, 'getData'], ['auth']);

// Static file serving (for development)
$requestUri = $_SERVER['REQUEST_URI'];
$requestPath = parse_url($requestUri, PHP_URL_PATH);

// Serve static files
if (preg_match('/\.(css|js|png|jpg|jpeg|gif|ico|svg)$/', $requestPath)) {
    $filePath = __DIR__ . $requestPath;
    if (file_exists($filePath)) {
        $mimeTypes = [
            'css' => 'text/css',
            'js' => 'application/javascript',
            'png' => 'image/png',
            'jpg' => 'image/jpeg',
            'jpeg' => 'image/jpeg',
            'gif' => 'image/gif',
            'ico' => 'image/x-icon',
            'svg' => 'image/svg+xml'
        ];
        
        $extension = pathinfo($filePath, PATHINFO_EXTENSION);
        $mimeType = $mimeTypes[$extension] ?? 'application/octet-stream';
        
        header("Content-Type: {$mimeType}");
        readfile($filePath);
        exit;
    }
}

// Dispatch the request
$router->dispatch();