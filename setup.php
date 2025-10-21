<?php
/**
 * Dental Clinic Management System - Setup Script
 * This script helps with initial system setup and configuration
 */

// Check if running from command line or web
$isCLI = php_sapi_name() === 'cli';

if (!$isCLI) {
    echo "<!DOCTYPE html><html><head><title>Dental Clinic Setup</title>";
    echo "<style>body{font-family:Arial,sans-serif;max-width:800px;margin:50px auto;padding:20px;}";
    echo ".success{color:green;}.error{color:red;}.info{color:blue;}</style></head><body>";
    echo "<h1>Dental Clinic Management System - Setup</h1>";
}

function output($message, $type = 'info') {
    global $isCLI;
    
    if ($isCLI) {
        echo "[$type] $message\n";
    } else {
        echo "<p class='$type'>$message</p>";
    }
}

function checkRequirements() {
    output("Checking system requirements...", 'info');
    
    $requirements = [
        'PHP Version >= 8.0' => version_compare(PHP_VERSION, '8.0.0', '>='),
        'PDO Extension' => extension_loaded('pdo'),
        'PDO MySQL Extension' => extension_loaded('pdo_mysql'),
        'JSON Extension' => extension_loaded('json'),
        'Session Support' => function_exists('session_start'),
        'Password Hashing' => function_exists('password_hash'),
    ];
    
    $allMet = true;
    foreach ($requirements as $requirement => $met) {
        if ($met) {
            output("✓ $requirement", 'success');
        } else {
            output("✗ $requirement", 'error');
            $allMet = false;
        }
    }
    
    return $allMet;
}

function checkDirectories() {
    output("Checking directory structure...", 'info');
    
    $directories = [
        'config',
        'database',
        'public',
        'public/assets',
        'public/assets/css',
        'public/assets/js',
        'src',
        'src/Controllers',
        'src/Core',
        'src/Models',
        'views',
        'views/admin',
        'views/doctor',
        'views/patient',
        'views/auth',
        'views/layouts',
        'views/errors',
        'storage',
        'storage/sessions'
    ];
    
    $allExist = true;
    foreach ($directories as $dir) {
        if (is_dir($dir)) {
            output("✓ Directory: $dir", 'success');
        } else {
            output("✗ Directory missing: $dir", 'error');
            $allExist = false;
        }
    }
    
    return $allExist;
}

function checkFiles() {
    output("Checking core files...", 'info');
    
    $files = [
        'public/index.php',
        'config/app.php',
        'config/database.php',
        'database/schema.sql',
        'src/Core/Database.php',
        'src/Core/Auth.php',
        'src/Core/Router.php',
        'views/layouts/app.php',
        '.htaccess'
    ];
    
    $allExist = true;
    foreach ($files as $file) {
        if (file_exists($file)) {
            output("✓ File: $file", 'success');
        } else {
            output("✗ File missing: $file", 'error');
            $allExist = false;
        }
    }
    
    return $allExist;
}

function checkPermissions() {
    output("Checking file permissions...", 'info');
    
    $directories = [
        'storage' => 0755,
        'storage/sessions' => 0755,
        'public/assets' => 0755
    ];
    
    $allCorrect = true;
    foreach ($directories as $dir => $requiredPerm) {
        if (is_dir($dir)) {
            $currentPerm = fileperms($dir) & 0777;
            if ($currentPerm >= $requiredPerm) {
                output("✓ Permissions: $dir (" . decoct($currentPerm) . ")", 'success');
            } else {
                output("✗ Permissions: $dir (current: " . decoct($currentPerm) . ", required: " . decoct($requiredPerm) . ")", 'error');
                $allCorrect = false;
            }
        }
    }
    
    return $allCorrect;
}

function checkEnvironment() {
    output("Checking environment configuration...", 'info');
    
    if (file_exists('.env')) {
        output("✓ Environment file exists", 'success');
        
        // Parse .env file
        $envVars = [];
        $lines = file('.env', FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
        foreach ($lines as $line) {
            if (strpos($line, '=') !== false && strpos($line, '#') !== 0) {
                list($key, $value) = explode('=', $line, 2);
                $envVars[trim($key)] = trim($value);
            }
        }
        
        $requiredVars = ['DB_HOST', 'DB_DATABASE', 'DB_USERNAME'];
        foreach ($requiredVars as $var) {
            if (isset($envVars[$var]) && !empty($envVars[$var])) {
                output("✓ Environment variable: $var", 'success');
            } else {
                output("✗ Environment variable missing or empty: $var", 'error');
                return false;
            }
        }
        
        return true;
    } else {
        output("✗ Environment file (.env) not found", 'error');
        output("Please copy .env.example to .env and configure your settings", 'info');
        return false;
    }
}

function testDatabaseConnection() {
    output("Testing database connection...", 'info');
    
    if (!file_exists('.env')) {
        output("✗ Cannot test database: .env file missing", 'error');
        return false;
    }
    
    // Load environment variables
    $lines = file('.env', FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    foreach ($lines as $line) {
        if (strpos($line, '=') !== false && strpos($line, '#') !== 0) {
            list($key, $value) = explode('=', $line, 2);
            $_ENV[trim($key)] = trim($value);
        }
    }
    
    try {
        $dsn = "mysql:host={$_ENV['DB_HOST']};port=" . ($_ENV['DB_PORT'] ?? '3306') . ";charset=utf8mb4";
        $pdo = new PDO($dsn, $_ENV['DB_USERNAME'], $_ENV['DB_PASSWORD'] ?? '');
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        
        output("✓ Database server connection successful", 'success');
        
        // Check if database exists
        $stmt = $pdo->prepare("SELECT SCHEMA_NAME FROM INFORMATION_SCHEMA.SCHEMATA WHERE SCHEMA_NAME = ?");
        $stmt->execute([$_ENV['DB_DATABASE']]);
        
        if ($stmt->fetch()) {
            output("✓ Database '{$_ENV['DB_DATABASE']}' exists", 'success');
            
            // Check if tables exist
            $pdo->exec("USE {$_ENV['DB_DATABASE']}");
            $stmt = $pdo->query("SHOW TABLES LIKE 'users'");
            if ($stmt->fetch()) {
                output("✓ Database tables appear to be installed", 'success');
                return true;
            } else {
                output("! Database exists but tables not found. Run database setup.", 'info');
                return false;
            }
        } else {
            output("! Database '{$_ENV['DB_DATABASE']}' does not exist. Please create it first.", 'info');
            return false;
        }
        
    } catch (PDOException $e) {
        output("✗ Database connection failed: " . $e->getMessage(), 'error');
        return false;
    }
}

function generateAppKey() {
    output("Generating application key...", 'info');
    
    if (!file_exists('.env')) {
        output("✗ Cannot generate key: .env file missing", 'error');
        return false;
    }
    
    $key = 'base64:' . base64_encode(random_bytes(32));
    
    $envContent = file_get_contents('.env');
    if (strpos($envContent, 'APP_KEY=') !== false) {
        $envContent = preg_replace('/APP_KEY=.*/', "APP_KEY=$key", $envContent);
    } else {
        $envContent .= "\nAPP_KEY=$key\n";
    }
    
    if (file_put_contents('.env', $envContent)) {
        output("✓ Application key generated successfully", 'success');
        return true;
    } else {
        output("✗ Failed to write application key to .env file", 'error');
        return false;
    }
}

function runSetup() {
    global $isCLI;
    
    output("Starting Dental Clinic Management System Setup", 'info');
    output("================================================", 'info');
    
    $checks = [
        'System Requirements' => checkRequirements(),
        'Directory Structure' => checkDirectories(),
        'Core Files' => checkFiles(),
        'File Permissions' => checkPermissions(),
        'Environment Configuration' => checkEnvironment(),
        'Database Connection' => testDatabaseConnection()
    ];
    
    $allPassed = true;
    foreach ($checks as $check => $passed) {
        if (!$passed) {
            $allPassed = false;
        }
    }
    
    output("", 'info');
    output("Setup Summary:", 'info');
    output("==============", 'info');
    
    if ($allPassed) {
        output("✓ All checks passed! Your system is ready.", 'success');
        output("", 'info');
        output("Next steps:", 'info');
        output("1. Access your application at: " . ($_ENV['APP_URL'] ?? 'http://localhost'), 'info');
        output("2. Login with admin credentials: admin@dentalclinic.com / admin123", 'info');
        output("3. Change default passwords and configure system settings", 'info');
        
        // Generate app key if not exists
        if (empty($_ENV['APP_KEY'] ?? '')) {
            generateAppKey();
        }
        
    } else {
        output("✗ Some checks failed. Please fix the issues above before proceeding.", 'error');
        output("", 'info');
        output("Common solutions:", 'info');
        output("- Copy .env.example to .env and configure database settings", 'info');
        output("- Create the database specified in your .env file", 'info');
        output("- Import database/schema.sql into your database", 'info');
        output("- Set proper file permissions: chmod -R 755 storage/ public/assets/", 'info');
    }
}

// Run the setup
runSetup();

if (!$isCLI) {
    echo "</body></html>";
}
?>