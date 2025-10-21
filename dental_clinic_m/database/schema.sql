-- ========================================
-- DENTAL CLINIC MANAGEMENT SYSTEM
-- Database Schema with Role-Based Access Control
-- MySQL 8+ Compatible
-- ========================================

-- Drop existing tables (for clean installation)
DROP TABLE IF EXISTS audit_logs;
DROP TABLE IF EXISTS prescriptions;
DROP TABLE IF EXISTS treatment_history;
DROP TABLE IF EXISTS treatment_plans;
DROP TABLE IF EXISTS clinical_notes;
DROP TABLE IF EXISTS bills;
DROP TABLE IF EXISTS appointments;
DROP TABLE IF EXISTS inventory_transactions;
DROP TABLE IF EXISTS inventory;
DROP TABLE IF EXISTS messages;
DROP TABLE IF EXISTS user_permissions;
DROP TABLE IF EXISTS permissions;
DROP TABLE IF EXISTS doctors;
DROP TABLE IF EXISTS patients;
DROP TABLE IF EXISTS users;
DROP TABLE IF EXISTS roles;

-- ========================================
-- 1. ROLES TABLE
-- ========================================
CREATE TABLE roles (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(50) NOT NULL UNIQUE,
    description TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_role_name (name)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Insert default roles
INSERT INTO roles (id, name, description) VALUES
(1, 'admin', 'Full system access, user management, reports, inventory, settings'),
(2, 'doctor', 'Patient records, clinical notes, treatment plans, prescriptions, own schedule'),
(3, 'patient', 'Personal info, appointments, treatment plans, bills, messaging');

-- ========================================
-- 2. USERS TABLE (Central Authentication)
-- ========================================
CREATE TABLE users (
    id INT PRIMARY KEY AUTO_INCREMENT,
    email VARCHAR(255) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role_id INT NOT NULL,
    status ENUM('active', 'inactive', 'suspended') DEFAULT 'active',
    last_login TIMESTAMP NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (role_id) REFERENCES roles(id) ON DELETE RESTRICT,
    INDEX idx_email (email),
    INDEX idx_role (role_id),
    INDEX idx_status (status)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ========================================
-- 3. PERMISSIONS TABLE
-- ========================================
CREATE TABLE permissions (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(100) NOT NULL UNIQUE,
    description TEXT,
    module VARCHAR(50) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_module (module),
    INDEX idx_name (name)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Insert permissions
INSERT INTO permissions (name, description, module) VALUES
-- User Management
('users.create', 'Create new users', 'user_management'),
('users.read', 'View users', 'user_management'),
('users.update', 'Update user information', 'user_management'),
('users.delete', 'Delete users', 'user_management'),

-- Patient Management
('patients.create', 'Create patient records', 'patient_management'),
('patients.read', 'View patient records', 'patient_management'),
('patients.update', 'Update patient records', 'patient_management'),
('patients.delete', 'Delete patient records', 'patient_management'),

-- Clinical Module
('clinical.create', 'Create clinical notes', 'clinical'),
('clinical.read', 'View clinical notes', 'clinical'),
('clinical.update', 'Update clinical notes', 'clinical'),
('clinical.delete', 'Delete clinical notes', 'clinical'),

-- Treatment Plans
('treatments.create', 'Create treatment plans', 'clinical'),
('treatments.read', 'View treatment plans', 'clinical'),
('treatments.update', 'Update treatment plans', 'clinical'),
('treatments.delete', 'Delete treatment plans', 'clinical'),

-- Prescriptions
('prescriptions.create', 'Create prescriptions', 'clinical'),
('prescriptions.read', 'View prescriptions', 'clinical'),
('prescriptions.update', 'Update prescriptions', 'clinical'),
('prescriptions.delete', 'Delete prescriptions', 'clinical'),

-- Appointments
('appointments.create', 'Create appointments', 'appointments'),
('appointments.read', 'View appointments', 'appointments'),
('appointments.update', 'Update appointments', 'appointments'),
('appointments.delete', 'Delete appointments', 'appointments'),

-- Inventory
('inventory.create', 'Create inventory items', 'inventory'),
('inventory.read', 'View inventory', 'inventory'),
('inventory.update', 'Update inventory', 'inventory'),
('inventory.delete', 'Delete inventory items', 'inventory'),

-- Billing
('bills.create', 'Create bills', 'billing'),
('bills.read', 'View bills', 'billing'),
('bills.update', 'Update bills', 'billing'),
('bills.delete', 'Delete bills', 'billing'),

-- Reports
('reports.admin', 'View admin reports', 'reporting'),
('reports.doctor', 'View doctor performance reports', 'reporting'),
('reports.financial', 'View financial reports', 'reporting'),

-- Settings
('settings.update', 'Update system settings', 'settings'),

-- Own Records (for patients)
('own.records.read', 'View own records', 'patient_portal'),
('own.appointments.create', 'Create own appointments', 'patient_portal'),
('own.bills.read', 'View own bills', 'patient_portal');

-- ========================================
-- 4. USER_PERMISSIONS TABLE (Role-Permission Mapping)
-- ========================================
CREATE TABLE user_permissions (
    id INT PRIMARY KEY AUTO_INCREMENT,
    role_id INT NOT NULL,
    permission_id INT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (role_id) REFERENCES roles(id) ON DELETE CASCADE,
    FOREIGN KEY (permission_id) REFERENCES permissions(id) ON DELETE CASCADE,
    UNIQUE KEY unique_role_permission (role_id, permission_id),
    INDEX idx_role (role_id),
    INDEX idx_permission (permission_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Admin permissions (ALL)
INSERT INTO user_permissions (role_id, permission_id)
SELECT 1, id FROM permissions;

-- Doctor permissions
INSERT INTO user_permissions (role_id, permission_id)
SELECT 2, id FROM permissions WHERE name IN (
    'patients.read', 'patients.update',
    'clinical.create', 'clinical.read', 'clinical.update',
    'treatments.create', 'treatments.read', 'treatments.update',
    'prescriptions.create', 'prescriptions.read', 'prescriptions.update',
    'appointments.create', 'appointments.read', 'appointments.update',
    'inventory.read',
    'bills.create', 'bills.read',
    'reports.doctor'
);

-- Patient permissions
INSERT INTO user_permissions (role_id, permission_id)
SELECT 3, id FROM permissions WHERE name IN (
    'own.records.read',
    'own.appointments.create',
    'appointments.read',
    'own.bills.read'
);

-- ========================================
-- 5. PATIENTS TABLE
-- ========================================
CREATE TABLE patients (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT NULL,  -- NULL for walk-in patients
    patient_number VARCHAR(50) UNIQUE NOT NULL,
    first_name VARCHAR(100) NOT NULL,
    last_name VARCHAR(100) NOT NULL,
    date_of_birth DATE NOT NULL,
    gender ENUM('male', 'female', 'other') NOT NULL,
    phone VARCHAR(20) NOT NULL,
    email VARCHAR(255),
    address TEXT,
    city VARCHAR(100),
    state VARCHAR(100),
    zip_code VARCHAR(20),
    emergency_contact_name VARCHAR(200),
    emergency_contact_phone VARCHAR(20),
    blood_type VARCHAR(10),
    allergies TEXT,
    medical_history TEXT,
    insurance_provider VARCHAR(200),
    insurance_number VARCHAR(100),
    status ENUM('active', 'inactive') DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL,
    INDEX idx_patient_number (patient_number),
    INDEX idx_user_id (user_id),
    INDEX idx_name (first_name, last_name),
    INDEX idx_status (status)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ========================================
-- 6. DOCTORS TABLE
-- ========================================
CREATE TABLE doctors (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT NOT NULL,
    doctor_number VARCHAR(50) UNIQUE NOT NULL,
    first_name VARCHAR(100) NOT NULL,
    last_name VARCHAR(100) NOT NULL,
    specialization VARCHAR(200) NOT NULL,
    license_number VARCHAR(100) UNIQUE NOT NULL,
    phone VARCHAR(20) NOT NULL,
    email VARCHAR(255) NOT NULL,
    qualification TEXT,
    experience_years INT,
    consultation_fee DECIMAL(10, 2),
    status ENUM('active', 'inactive', 'on_leave') DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    INDEX idx_doctor_number (doctor_number),
    INDEX idx_user_id (user_id),
    INDEX idx_specialization (specialization),
    INDEX idx_status (status)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ========================================
-- 7. APPOINTMENTS TABLE
-- ========================================
CREATE TABLE appointments (
    id INT PRIMARY KEY AUTO_INCREMENT,
    appointment_number VARCHAR(50) UNIQUE NOT NULL,
    patient_id INT NOT NULL,
    doctor_id INT NOT NULL,
    appointment_date DATE NOT NULL,
    appointment_time TIME NOT NULL,
    duration_minutes INT DEFAULT 30,
    reason TEXT,
    status ENUM('scheduled', 'confirmed', 'completed', 'cancelled', 'no_show') DEFAULT 'scheduled',
    notes TEXT,
    created_by INT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (patient_id) REFERENCES patients(id) ON DELETE CASCADE,
    FOREIGN KEY (doctor_id) REFERENCES doctors(id) ON DELETE CASCADE,
    FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE CASCADE,
    INDEX idx_appointment_number (appointment_number),
    INDEX idx_patient (patient_id),
    INDEX idx_doctor (doctor_id),
    INDEX idx_date (appointment_date),
    INDEX idx_status (status),
    INDEX idx_doctor_date (doctor_id, appointment_date)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ========================================
-- 8. CLINICAL_NOTES TABLE
-- ========================================
CREATE TABLE clinical_notes (
    id INT PRIMARY KEY AUTO_INCREMENT,
    patient_id INT NOT NULL,
    doctor_id INT NOT NULL,
    appointment_id INT NULL,
    visit_date DATE NOT NULL,
    chief_complaint TEXT,
    examination_findings TEXT,
    diagnosis TEXT,
    notes TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (patient_id) REFERENCES patients(id) ON DELETE CASCADE,
    FOREIGN KEY (doctor_id) REFERENCES doctors(id) ON DELETE CASCADE,
    FOREIGN KEY (appointment_id) REFERENCES appointments(id) ON DELETE SET NULL,
    INDEX idx_patient (patient_id),
    INDEX idx_doctor (doctor_id),
    INDEX idx_visit_date (visit_date)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ========================================
-- 9. TREATMENT_PLANS TABLE
-- ========================================
CREATE TABLE treatment_plans (
    id INT PRIMARY KEY AUTO_INCREMENT,
    patient_id INT NOT NULL,
    doctor_id INT NOT NULL,
    treatment_name VARCHAR(255) NOT NULL,
    description TEXT,
    start_date DATE,
    end_date DATE,
    estimated_cost DECIMAL(10, 2),
    status ENUM('planned', 'in_progress', 'completed', 'cancelled') DEFAULT 'planned',
    notes TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (patient_id) REFERENCES patients(id) ON DELETE CASCADE,
    FOREIGN KEY (doctor_id) REFERENCES doctors(id) ON DELETE CASCADE,
    INDEX idx_patient (patient_id),
    INDEX idx_doctor (doctor_id),
    INDEX idx_status (status)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ========================================
-- 10. TREATMENT_HISTORY TABLE
-- ========================================
CREATE TABLE treatment_history (
    id INT PRIMARY KEY AUTO_INCREMENT,
    treatment_plan_id INT NOT NULL,
    visit_date DATE NOT NULL,
    procedure_performed TEXT,
    tooth_number VARCHAR(10),
    notes TEXT,
    cost DECIMAL(10, 2),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (treatment_plan_id) REFERENCES treatment_plans(id) ON DELETE CASCADE,
    INDEX idx_treatment_plan (treatment_plan_id),
    INDEX idx_visit_date (visit_date)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ========================================
-- 11. PRESCRIPTIONS TABLE
-- ========================================
CREATE TABLE prescriptions (
    id INT PRIMARY KEY AUTO_INCREMENT,
    prescription_number VARCHAR(50) UNIQUE NOT NULL,
    patient_id INT NOT NULL,
    doctor_id INT NOT NULL,
    appointment_id INT NULL,
    medication_name VARCHAR(255) NOT NULL,
    dosage VARCHAR(100),
    frequency VARCHAR(100),
    duration VARCHAR(100),
    instructions TEXT,
    prescribed_date DATE NOT NULL,
    status ENUM('active', 'completed', 'cancelled') DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (patient_id) REFERENCES patients(id) ON DELETE CASCADE,
    FOREIGN KEY (doctor_id) REFERENCES doctors(id) ON DELETE CASCADE,
    FOREIGN KEY (appointment_id) REFERENCES appointments(id) ON DELETE SET NULL,
    INDEX idx_prescription_number (prescription_number),
    INDEX idx_patient (patient_id),
    INDEX idx_doctor (doctor_id),
    INDEX idx_prescribed_date (prescribed_date)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ========================================
-- 12. INVENTORY TABLE
-- ========================================
CREATE TABLE inventory (
    id INT PRIMARY KEY AUTO_INCREMENT,
    item_code VARCHAR(50) UNIQUE NOT NULL,
    item_name VARCHAR(255) NOT NULL,
    category VARCHAR(100),
    description TEXT,
    unit VARCHAR(50),
    quantity_in_stock INT DEFAULT 0,
    reorder_level INT DEFAULT 10,
    unit_price DECIMAL(10, 2),
    supplier_name VARCHAR(200),
    supplier_contact VARCHAR(100),
    status ENUM('active', 'inactive') DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_item_code (item_code),
    INDEX idx_category (category),
    INDEX idx_status (status)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ========================================
-- 13. INVENTORY_TRANSACTIONS TABLE
-- ========================================
CREATE TABLE inventory_transactions (
    id INT PRIMARY KEY AUTO_INCREMENT,
    inventory_id INT NOT NULL,
    transaction_type ENUM('in', 'out', 'adjustment') NOT NULL,
    quantity INT NOT NULL,
    reason VARCHAR(255),
    performed_by INT NOT NULL,
    transaction_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (inventory_id) REFERENCES inventory(id) ON DELETE CASCADE,
    FOREIGN KEY (performed_by) REFERENCES users(id) ON DELETE CASCADE,
    INDEX idx_inventory (inventory_id),
    INDEX idx_transaction_type (transaction_type),
    INDEX idx_transaction_date (transaction_date)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ========================================
-- 14. BILLS TABLE
-- ========================================
CREATE TABLE bills (
    id INT PRIMARY KEY AUTO_INCREMENT,
    bill_number VARCHAR(50) UNIQUE NOT NULL,
    patient_id INT NOT NULL,
    appointment_id INT NULL,
    treatment_plan_id INT NULL,
    bill_date DATE NOT NULL,
    due_date DATE,
    subtotal DECIMAL(10, 2) NOT NULL,
    tax DECIMAL(10, 2) DEFAULT 0,
    discount DECIMAL(10, 2) DEFAULT 0,
    total_amount DECIMAL(10, 2) NOT NULL,
    amount_paid DECIMAL(10, 2) DEFAULT 0,
    balance DECIMAL(10, 2) NOT NULL,
    status ENUM('pending', 'partial', 'paid', 'cancelled') DEFAULT 'pending',
    payment_method VARCHAR(50),
    notes TEXT,
    created_by INT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (patient_id) REFERENCES patients(id) ON DELETE CASCADE,
    FOREIGN KEY (appointment_id) REFERENCES appointments(id) ON DELETE SET NULL,
    FOREIGN KEY (treatment_plan_id) REFERENCES treatment_plans(id) ON DELETE SET NULL,
    FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE CASCADE,
    INDEX idx_bill_number (bill_number),
    INDEX idx_patient (patient_id),
    INDEX idx_bill_date (bill_date),
    INDEX idx_status (status)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ========================================
-- 15. MESSAGES TABLE
-- ========================================
CREATE TABLE messages (
    id INT PRIMARY KEY AUTO_INCREMENT,
    sender_id INT NOT NULL,
    receiver_id INT NOT NULL,
    subject VARCHAR(255),
    message TEXT NOT NULL,
    is_read BOOLEAN DEFAULT FALSE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (sender_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (receiver_id) REFERENCES users(id) ON DELETE CASCADE,
    INDEX idx_sender (sender_id),
    INDEX idx_receiver (receiver_id),
    INDEX idx_read_status (is_read)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ========================================
-- 16. AUDIT_LOGS TABLE (Security & Tracking)
-- ========================================
CREATE TABLE audit_logs (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT,
    action VARCHAR(100) NOT NULL,
    table_name VARCHAR(100),
    record_id INT,
    old_values JSON,
    new_values JSON,
    ip_address VARCHAR(45),
    user_agent TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL,
    INDEX idx_user (user_id),
    INDEX idx_action (action),
    INDEX idx_table_name (table_name),
    INDEX idx_created_at (created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ========================================
-- SAMPLE DATA (For Testing)
-- ========================================

-- Create Admin User
INSERT INTO users (email, password, role_id, status) VALUES
('admin@dentalclinic.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 1, 'active'); -- password: password

-- Create Doctor User
INSERT INTO users (email, password, role_id, status) VALUES
('doctor@dentalclinic.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 2, 'active'); -- password: password

-- Create Patient User
INSERT INTO users (email, password, role_id, status) VALUES
('patient@dentalclinic.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 3, 'active'); -- password: password

-- Insert Doctor Record
INSERT INTO doctors (user_id, doctor_number, first_name, last_name, specialization, license_number, phone, email, qualification, experience_years, consultation_fee, status) VALUES
(2, 'DOC001', 'John', 'Smith', 'General Dentistry', 'LIC123456', '+1234567890', 'doctor@dentalclinic.com', 'DDS, Advanced Dental Surgery', 10, 100.00, 'active');

-- Insert Patient Record
INSERT INTO patients (user_id, patient_number, first_name, last_name, date_of_birth, gender, phone, email, address, city, state, zip_code, blood_type, status) VALUES
(3, 'PAT001', 'Jane', 'Doe', '1990-05-15', 'female', '+1987654321', 'patient@dentalclinic.com', '123 Main Street', 'New York', 'NY', '10001', 'A+', 'active');

-- ========================================
-- STORED PROCEDURES & VIEWS
-- ========================================

-- View: User with Role Information
CREATE OR REPLACE VIEW v_users_with_roles AS
SELECT 
    u.id,
    u.email,
    r.name as role_name,
    u.status,
    u.last_login,
    u.created_at
FROM users u
INNER JOIN roles r ON u.role_id = r.id;

-- View: Doctor Dashboard Statistics
CREATE OR REPLACE VIEW v_doctor_stats AS
SELECT 
    d.id as doctor_id,
    d.doctor_number,
    CONCAT(d.first_name, ' ', d.last_name) as doctor_name,
    COUNT(DISTINCT a.id) as total_appointments,
    COUNT(DISTINCT CASE WHEN a.status = 'completed' THEN a.id END) as completed_appointments,
    COUNT(DISTINCT CASE WHEN a.appointment_date = CURDATE() THEN a.id END) as today_appointments
FROM doctors d
LEFT JOIN appointments a ON d.id = a.doctor_id
GROUP BY d.id, d.doctor_number, d.first_name, d.last_name;

-- View: Patient Summary
CREATE OR REPLACE VIEW v_patient_summary AS
SELECT 
    p.id,
    p.patient_number,
    CONCAT(p.first_name, ' ', p.last_name) as patient_name,
    p.phone,
    p.email,
    COUNT(DISTINCT a.id) as total_appointments,
    COUNT(DISTINCT tp.id) as total_treatments,
    COALESCE(SUM(b.total_amount), 0) as total_billed,
    COALESCE(SUM(b.balance), 0) as outstanding_balance
FROM patients p
LEFT JOIN appointments a ON p.id = a.patient_id
LEFT JOIN treatment_plans tp ON p.id = tp.patient_id
LEFT JOIN bills b ON p.id = b.patient_id
GROUP BY p.id, p.patient_number, p.first_name, p.last_name, p.phone, p.email;

-- ========================================
-- TRIGGERS FOR AUDIT LOGGING
-- ========================================

DELIMITER //

-- Trigger for User Updates
CREATE TRIGGER tr_users_audit_update
AFTER UPDATE ON users
FOR EACH ROW
BEGIN
    INSERT INTO audit_logs (user_id, action, table_name, record_id, old_values, new_values, ip_address)
    VALUES (
        NEW.id,
        'UPDATE',
        'users',
        NEW.id,
        JSON_OBJECT('email', OLD.email, 'role_id', OLD.role_id, 'status', OLD.status),
        JSON_OBJECT('email', NEW.email, 'role_id', NEW.role_id, 'status', NEW.status),
        @user_ip
    );
END;//

-- Trigger for Patient Updates
CREATE TRIGGER tr_patients_audit_update
AFTER UPDATE ON patients
FOR EACH ROW
BEGIN
    INSERT INTO audit_logs (user_id, action, table_name, record_id, old_values, new_values, ip_address)
    VALUES (
        @current_user_id,
        'UPDATE',
        'patients',
        NEW.id,
        JSON_OBJECT('first_name', OLD.first_name, 'last_name', OLD.last_name, 'status', OLD.status),
        JSON_OBJECT('first_name', NEW.first_name, 'last_name', NEW.last_name, 'status', NEW.status),
        @user_ip
    );
END;//

DELIMITER ;

-- ========================================
-- END OF SCHEMA
-- ========================================
