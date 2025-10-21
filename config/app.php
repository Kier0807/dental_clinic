<?php
/**
 * Application Configuration
 * Dental Clinic Management System
 */

return [
    'name' => $_ENV['APP_NAME'] ?? 'Dental Clinic Management System',
    'url' => $_ENV['APP_URL'] ?? 'http://localhost',
    'timezone' => $_ENV['APP_TIMEZONE'] ?? 'UTC',
    'debug' => $_ENV['APP_DEBUG'] ?? false,
    'key' => $_ENV['APP_KEY'] ?? 'base64:' . base64_encode(random_bytes(32)),
    
    'session' => [
        'lifetime' => 120, // minutes
        'expire_on_close' => false,
        'encrypt' => false,
        'files' => __DIR__ . '/../storage/sessions',
        'connection' => null,
        'table' => 'sessions',
        'store' => null,
        'lottery' => [2, 100],
        'cookie' => 'dental_clinic_session',
        'path' => '/',
        'domain' => null,
        'secure' => false,
        'http_only' => true,
        'same_site' => 'lax',
    ],
    
    'roles' => [
        'admin' => 1,
        'doctor' => 2,
        'patient' => 3,
    ],
    
    'permissions' => [
        'admin' => ['*'], // All permissions
        'doctor' => [
            'patients.read', 'patients.create', 'patients.update',
            'clinical.*', 'appointments.crud_own', 'inventory.read',
            'billing.create', 'billing.read', 'reports.clinical',
            'messages.*'
        ],
        'patient' => [
            'patients.read_own', 'patients.update_own',
            'clinical.read_own', 'appointments.crud_own',
            'billing.read_own', 'messages.*'
        ]
    ]
];