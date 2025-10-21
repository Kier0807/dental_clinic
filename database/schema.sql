-- Dental Clinic Management System Database Schema
-- Created for comprehensive role-based access control

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET AUTOCOMMIT = 0;
START TRANSACTION;
SET time_zone = "+00:00";

-- Create database
CREATE DATABASE IF NOT EXISTS dental_clinic_db;
USE dental_clinic_db;

-- =============================================
-- ROLES AND PERMISSIONS TABLES
-- =============================================

-- Roles table
CREATE TABLE roles (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(50) NOT NULL UNIQUE,
    description TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Permissions table
CREATE TABLE permissions (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(100) NOT NULL UNIQUE,
    description TEXT,
    module VARCHAR(50) NOT NULL,
    action VARCHAR(50) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Role permissions mapping
CREATE TABLE role_permissions (
    id INT PRIMARY KEY AUTO_INCREMENT,
    role_id INT NOT NULL,
    permission_id INT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (role_id) REFERENCES roles(id) ON DELETE CASCADE,
    FOREIGN KEY (permission_id) REFERENCES permissions(id) ON DELETE CASCADE,
    UNIQUE KEY unique_role_permission (role_id, permission_id)
);

-- =============================================
-- USER MANAGEMENT TABLES
-- =============================================

-- Main users table
CREATE TABLE users (
    id INT PRIMARY KEY AUTO_INCREMENT,
    email VARCHAR(255) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role_id INT NOT NULL,
    status ENUM('active', 'inactive', 'suspended') DEFAULT 'active',
    first_name VARCHAR(100) NOT NULL,
    last_name VARCHAR(100) NOT NULL,
    phone VARCHAR(20),
    address TEXT,
    date_of_birth DATE,
    gender ENUM('male', 'female', 'other'),
    profile_image VARCHAR(255),
    last_login TIMESTAMP NULL,
    email_verified_at TIMESTAMP NULL,
    remember_token VARCHAR(100),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (role_id) REFERENCES roles(id),
    INDEX idx_email (email),
    INDEX idx_role (role_id),
    INDEX idx_status (status)
);

-- User permissions (for granular control beyond roles)
CREATE TABLE user_permissions (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT NOT NULL,
    permission_id INT NOT NULL,
    granted BOOLEAN DEFAULT TRUE,
    granted_by INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (permission_id) REFERENCES permissions(id) ON DELETE CASCADE,
    FOREIGN KEY (granted_by) REFERENCES users(id),
    UNIQUE KEY unique_user_permission (user_id, permission_id)
);

-- =============================================
-- DOCTOR SPECIFIC TABLES
-- =============================================

-- Doctors table (extends users)
CREATE TABLE doctors (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT NOT NULL UNIQUE,
    license_number VARCHAR(100) NOT NULL UNIQUE,
    specialization VARCHAR(100),
    qualification TEXT,
    experience_years INT DEFAULT 0,
    consultation_fee DECIMAL(10,2) DEFAULT 0.00,
    available_from TIME DEFAULT '09:00:00',
    available_to TIME DEFAULT '17:00:00',
    working_days SET('monday','tuesday','wednesday','thursday','friday','saturday','sunday') DEFAULT 'monday,tuesday,wednesday,thursday,friday',
    bio TEXT,
    is_available BOOLEAN DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    INDEX idx_license (license_number),
    INDEX idx_specialization (specialization),
    INDEX idx_availability (is_available)
);

-- =============================================
-- PATIENT SPECIFIC TABLES
-- =============================================

-- Patients table (extends users)
CREATE TABLE patients (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT NOT NULL UNIQUE,
    patient_id VARCHAR(20) NOT NULL UNIQUE,
    emergency_contact_name VARCHAR(100),
    emergency_contact_phone VARCHAR(20),
    blood_group VARCHAR(5),
    allergies TEXT,
    medical_history TEXT,
    insurance_provider VARCHAR(100),
    insurance_number VARCHAR(50),
    preferred_doctor_id INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (preferred_doctor_id) REFERENCES doctors(id) ON DELETE SET NULL,
    INDEX idx_patient_id (patient_id),
    INDEX idx_preferred_doctor (preferred_doctor_id)
);

-- =============================================
-- APPOINTMENT MANAGEMENT
-- =============================================

-- Appointments table with role-based visibility
CREATE TABLE appointments (
    id INT PRIMARY KEY AUTO_INCREMENT,
    appointment_number VARCHAR(20) NOT NULL UNIQUE,
    patient_id INT NOT NULL,
    doctor_id INT NOT NULL,
    appointment_date DATE NOT NULL,
    appointment_time TIME NOT NULL,
    duration_minutes INT DEFAULT 30,
    status ENUM('scheduled', 'confirmed', 'in_progress', 'completed', 'cancelled', 'no_show') DEFAULT 'scheduled',
    appointment_type ENUM('consultation', 'follow_up', 'emergency', 'routine_checkup', 'treatment') DEFAULT 'consultation',
    chief_complaint TEXT,
    notes TEXT,
    created_by INT NOT NULL,
    cancelled_by INT NULL,
    cancellation_reason TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (patient_id) REFERENCES patients(id),
    FOREIGN KEY (doctor_id) REFERENCES doctors(id),
    FOREIGN KEY (created_by) REFERENCES users(id),
    FOREIGN KEY (cancelled_by) REFERENCES users(id),
    INDEX idx_appointment_date (appointment_date),
    INDEX idx_patient (patient_id),
    INDEX idx_doctor (doctor_id),
    INDEX idx_status (status),
    UNIQUE KEY unique_doctor_datetime (doctor_id, appointment_date, appointment_time)
);

-- =============================================
-- CLINICAL MODULE
-- =============================================

-- Clinical records
CREATE TABLE clinical_records (
    id INT PRIMARY KEY AUTO_INCREMENT,
    patient_id INT NOT NULL,
    doctor_id INT NOT NULL,
    appointment_id INT,
    visit_date DATE NOT NULL,
    chief_complaint TEXT,
    history_of_present_illness TEXT,
    examination_findings TEXT,
    diagnosis TEXT,
    treatment_plan TEXT,
    notes TEXT,
    follow_up_date DATE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (patient_id) REFERENCES patients(id),
    FOREIGN KEY (doctor_id) REFERENCES doctors(id),
    FOREIGN KEY (appointment_id) REFERENCES appointments(id),
    INDEX idx_patient (patient_id),
    INDEX idx_doctor (doctor_id),
    INDEX idx_visit_date (visit_date)
);

-- Treatment plans
CREATE TABLE treatment_plans (
    id INT PRIMARY KEY AUTO_INCREMENT,
    patient_id INT NOT NULL,
    doctor_id INT NOT NULL,
    clinical_record_id INT,
    treatment_name VARCHAR(200) NOT NULL,
    description TEXT,
    estimated_cost DECIMAL(10,2),
    estimated_sessions INT DEFAULT 1,
    priority ENUM('low', 'medium', 'high', 'urgent') DEFAULT 'medium',
    status ENUM('planned', 'in_progress', 'completed', 'cancelled') DEFAULT 'planned',
    start_date DATE,
    end_date DATE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (patient_id) REFERENCES patients(id),
    FOREIGN KEY (doctor_id) REFERENCES doctors(id),
    FOREIGN KEY (clinical_record_id) REFERENCES clinical_records(id),
    INDEX idx_patient (patient_id),
    INDEX idx_doctor (doctor_id),
    INDEX idx_status (status)
);

-- Prescriptions
CREATE TABLE prescriptions (
    id INT PRIMARY KEY AUTO_INCREMENT,
    patient_id INT NOT NULL,
    doctor_id INT NOT NULL,
    clinical_record_id INT,
    prescription_number VARCHAR(20) NOT NULL UNIQUE,
    medication_name VARCHAR(200) NOT NULL,
    dosage VARCHAR(100),
    frequency VARCHAR(100),
    duration VARCHAR(100),
    instructions TEXT,
    quantity INT,
    status ENUM('active', 'completed', 'cancelled') DEFAULT 'active',
    prescribed_date DATE NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (patient_id) REFERENCES patients(id),
    FOREIGN KEY (doctor_id) REFERENCES doctors(id),
    FOREIGN KEY (clinical_record_id) REFERENCES clinical_records(id),
    INDEX idx_patient (patient_id),
    INDEX idx_doctor (doctor_id),
    INDEX idx_prescription_number (prescription_number)
);

-- =============================================
-- INVENTORY MANAGEMENT
-- =============================================

-- Inventory categories
CREATE TABLE inventory_categories (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(100) NOT NULL UNIQUE,
    description TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Inventory items
CREATE TABLE inventory_items (
    id INT PRIMARY KEY AUTO_INCREMENT,
    category_id INT NOT NULL,
    item_code VARCHAR(50) NOT NULL UNIQUE,
    name VARCHAR(200) NOT NULL,
    description TEXT,
    unit VARCHAR(50) DEFAULT 'piece',
    current_stock INT DEFAULT 0,
    minimum_stock INT DEFAULT 0,
    maximum_stock INT DEFAULT 1000,
    unit_price DECIMAL(10,2) DEFAULT 0.00,
    supplier VARCHAR(200),
    expiry_date DATE,
    status ENUM('active', 'inactive', 'discontinued') DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (category_id) REFERENCES inventory_categories(id),
    INDEX idx_item_code (item_code),
    INDEX idx_category (category_id),
    INDEX idx_stock_level (current_stock),
    INDEX idx_status (status)
);

-- Stock movements
CREATE TABLE stock_movements (
    id INT PRIMARY KEY AUTO_INCREMENT,
    item_id INT NOT NULL,
    movement_type ENUM('in', 'out', 'adjustment') NOT NULL,
    quantity INT NOT NULL,
    reference_type ENUM('purchase', 'usage', 'adjustment', 'expired', 'damaged') NOT NULL,
    reference_id INT,
    notes TEXT,
    moved_by INT NOT NULL,
    movement_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (item_id) REFERENCES inventory_items(id),
    FOREIGN KEY (moved_by) REFERENCES users(id),
    INDEX idx_item (item_id),
    INDEX idx_movement_date (movement_date),
    INDEX idx_movement_type (movement_type)
);

-- =============================================
-- BILLING AND PAYMENTS
-- =============================================

-- Bills
CREATE TABLE bills (
    id INT PRIMARY KEY AUTO_INCREMENT,
    bill_number VARCHAR(20) NOT NULL UNIQUE,
    patient_id INT NOT NULL,
    appointment_id INT,
    treatment_plan_id INT,
    bill_date DATE NOT NULL,
    due_date DATE,
    subtotal DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    tax_amount DECIMAL(10,2) DEFAULT 0.00,
    discount_amount DECIMAL(10,2) DEFAULT 0.00,
    total_amount DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    paid_amount DECIMAL(10,2) DEFAULT 0.00,
    balance_amount DECIMAL(10,2) DEFAULT 0.00,
    status ENUM('draft', 'sent', 'paid', 'partially_paid', 'overdue', 'cancelled') DEFAULT 'draft',
    notes TEXT,
    created_by INT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (patient_id) REFERENCES patients(id),
    FOREIGN KEY (appointment_id) REFERENCES appointments(id),
    FOREIGN KEY (treatment_plan_id) REFERENCES treatment_plans(id),
    FOREIGN KEY (created_by) REFERENCES users(id),
    INDEX idx_bill_number (bill_number),
    INDEX idx_patient (patient_id),
    INDEX idx_bill_date (bill_date),
    INDEX idx_status (status)
);

-- Bill items
CREATE TABLE bill_items (
    id INT PRIMARY KEY AUTO_INCREMENT,
    bill_id INT NOT NULL,
    item_type ENUM('service', 'medication', 'equipment') NOT NULL,
    item_name VARCHAR(200) NOT NULL,
    description TEXT,
    quantity INT DEFAULT 1,
    unit_price DECIMAL(10,2) NOT NULL,
    total_price DECIMAL(10,2) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (bill_id) REFERENCES bills(id) ON DELETE CASCADE,
    INDEX idx_bill (bill_id)
);

-- Payments
CREATE TABLE payments (
    id INT PRIMARY KEY AUTO_INCREMENT,
    bill_id INT NOT NULL,
    payment_number VARCHAR(20) NOT NULL UNIQUE,
    payment_date DATE NOT NULL,
    amount DECIMAL(10,2) NOT NULL,
    payment_method ENUM('cash', 'card', 'bank_transfer', 'insurance', 'other') NOT NULL,
    transaction_reference VARCHAR(100),
    notes TEXT,
    received_by INT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (bill_id) REFERENCES bills(id),
    FOREIGN KEY (received_by) REFERENCES users(id),
    INDEX idx_bill (bill_id),
    INDEX idx_payment_date (payment_date),
    INDEX idx_payment_number (payment_number)
);

-- =============================================
-- MESSAGING SYSTEM
-- =============================================

-- Messages
CREATE TABLE messages (
    id INT PRIMARY KEY AUTO_INCREMENT,
    sender_id INT NOT NULL,
    recipient_id INT NOT NULL,
    subject VARCHAR(255),
    message TEXT NOT NULL,
    is_read BOOLEAN DEFAULT FALSE,
    message_type ENUM('general', 'appointment', 'treatment', 'billing', 'system') DEFAULT 'general',
    parent_message_id INT,
    sent_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    read_at TIMESTAMP NULL,
    FOREIGN KEY (sender_id) REFERENCES users(id),
    FOREIGN KEY (recipient_id) REFERENCES users(id),
    FOREIGN KEY (parent_message_id) REFERENCES messages(id),
    INDEX idx_sender (sender_id),
    INDEX idx_recipient (recipient_id),
    INDEX idx_sent_at (sent_at),
    INDEX idx_is_read (is_read)
);

-- =============================================
-- AUDIT AND LOGGING
-- =============================================

-- Audit logs for role-based actions
CREATE TABLE audit_logs (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT NOT NULL,
    action VARCHAR(100) NOT NULL,
    table_name VARCHAR(100),
    record_id INT,
    old_values JSON,
    new_values JSON,
    ip_address VARCHAR(45),
    user_agent TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id),
    INDEX idx_user (user_id),
    INDEX idx_action (action),
    INDEX idx_table (table_name),
    INDEX idx_created_at (created_at)
);

-- System settings
CREATE TABLE system_settings (
    id INT PRIMARY KEY AUTO_INCREMENT,
    setting_key VARCHAR(100) NOT NULL UNIQUE,
    setting_value TEXT,
    setting_type ENUM('string', 'number', 'boolean', 'json') DEFAULT 'string',
    description TEXT,
    is_public BOOLEAN DEFAULT FALSE,
    updated_by INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (updated_by) REFERENCES users(id),
    INDEX idx_setting_key (setting_key)
);

-- =============================================
-- INSERT DEFAULT DATA
-- =============================================

-- Insert default roles
INSERT INTO roles (name, description) VALUES
('admin', 'System Administrator with full access'),
('doctor', 'Medical Doctor with clinical access'),
('patient', 'Patient with limited access to own records');

-- Insert permissions
INSERT INTO permissions (name, description, module, action) VALUES
-- User management
('users.create', 'Create new users', 'users', 'create'),
('users.read', 'View user information', 'users', 'read'),
('users.update', 'Update user information', 'users', 'update'),
('users.delete', 'Delete users', 'users', 'delete'),

-- Patient management
('patients.create', 'Create new patients', 'patients', 'create'),
('patients.read', 'View patient information', 'patients', 'read'),
('patients.update', 'Update patient information', 'patients', 'update'),
('patients.delete', 'Delete patients', 'patients', 'delete'),
('patients.read_own', 'View own patient information', 'patients', 'read_own'),
('patients.update_own', 'Update own patient information', 'patients', 'update_own'),

-- Clinical module
('clinical.create', 'Create clinical records', 'clinical', 'create'),
('clinical.read', 'View clinical records', 'clinical', 'read'),
('clinical.update', 'Update clinical records', 'clinical', 'update'),
('clinical.delete', 'Delete clinical records', 'clinical', 'delete'),
('clinical.read_own', 'View own clinical records', 'clinical', 'read_own'),

-- Appointments
('appointments.create', 'Create appointments', 'appointments', 'create'),
('appointments.read', 'View appointments', 'appointments', 'read'),
('appointments.update', 'Update appointments', 'appointments', 'update'),
('appointments.delete', 'Delete appointments', 'appointments', 'delete'),
('appointments.create_own', 'Create own appointments', 'appointments', 'create_own'),
('appointments.read_own', 'View own appointments', 'appointments', 'read_own'),
('appointments.update_own', 'Update own appointments', 'appointments', 'update_own'),

-- Inventory
('inventory.create', 'Create inventory items', 'inventory', 'create'),
('inventory.read', 'View inventory', 'inventory', 'read'),
('inventory.update', 'Update inventory', 'inventory', 'update'),
('inventory.delete', 'Delete inventory items', 'inventory', 'delete'),

-- Billing
('billing.create', 'Create bills', 'billing', 'create'),
('billing.read', 'View bills', 'billing', 'read'),
('billing.update', 'Update bills', 'billing', 'update'),
('billing.delete', 'Delete bills', 'billing', 'delete'),
('billing.read_own', 'View own bills', 'billing', 'read_own'),

-- Reports
('reports.financial', 'View financial reports', 'reports', 'financial'),
('reports.clinical', 'View clinical reports', 'reports', 'clinical'),
('reports.inventory', 'View inventory reports', 'reports', 'inventory'),
('reports.user_activity', 'View user activity reports', 'reports', 'user_activity'),

-- System settings
('settings.read', 'View system settings', 'settings', 'read'),
('settings.update', 'Update system settings', 'settings', 'update'),

-- Messages
('messages.send', 'Send messages', 'messages', 'send'),
('messages.read', 'Read messages', 'messages', 'read'),
('messages.delete', 'Delete messages', 'messages', 'delete');

-- Assign permissions to roles
-- Admin gets all permissions
INSERT INTO role_permissions (role_id, permission_id)
SELECT 1, id FROM permissions;

-- Doctor permissions
INSERT INTO role_permissions (role_id, permission_id)
SELECT 2, id FROM permissions WHERE name IN (
    'patients.read', 'patients.create', 'patients.update',
    'clinical.create', 'clinical.read', 'clinical.update',
    'appointments.create', 'appointments.read', 'appointments.update',
    'inventory.read',
    'billing.create', 'billing.read',
    'reports.clinical',
    'messages.send', 'messages.read'
);

-- Patient permissions
INSERT INTO role_permissions (role_id, permission_id)
SELECT 3, id FROM permissions WHERE name IN (
    'patients.read_own', 'patients.update_own',
    'clinical.read_own',
    'appointments.create_own', 'appointments.read_own', 'appointments.update_own',
    'billing.read_own',
    'messages.send', 'messages.read'
);

-- Insert default admin user (password: admin123)
INSERT INTO users (email, password, role_id, first_name, last_name, status) VALUES
('admin@dentalclinic.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 1, 'System', 'Administrator', 'active');

-- Insert inventory categories
INSERT INTO inventory_categories (name, description) VALUES
('Dental Instruments', 'Basic dental instruments and tools'),
('Medications', 'Pharmaceutical products and medicines'),
('Consumables', 'Disposable items and consumables'),
('Equipment', 'Dental equipment and machinery'),
('Office Supplies', 'General office and administrative supplies');

-- Insert system settings
INSERT INTO system_settings (setting_key, setting_value, setting_type, description, is_public) VALUES
('clinic_name', 'Dental Care Clinic', 'string', 'Name of the dental clinic', TRUE),
('clinic_address', '123 Health Street, Medical City', 'string', 'Clinic address', TRUE),
('clinic_phone', '+1-234-567-8900', 'string', 'Clinic contact phone', TRUE),
('clinic_email', 'info@dentalclinic.com', 'string', 'Clinic contact email', TRUE),
('appointment_duration', '30', 'number', 'Default appointment duration in minutes', FALSE),
('working_hours_start', '09:00', 'string', 'Clinic opening time', TRUE),
('working_hours_end', '17:00', 'string', 'Clinic closing time', TRUE),
('tax_rate', '10', 'number', 'Default tax rate percentage', FALSE),
('currency', 'USD', 'string', 'Default currency', TRUE);

COMMIT;

-- =============================================
-- VIEWS FOR ROLE-BASED DATA ACCESS
-- =============================================

-- View for patient dashboard (own records only)
CREATE VIEW patient_dashboard AS
SELECT 
    p.id as patient_id,
    u.id as user_id,
    u.first_name,
    u.last_name,
    u.email,
    p.patient_id,
    COUNT(DISTINCT a.id) as total_appointments,
    COUNT(DISTINCT CASE WHEN a.status = 'scheduled' THEN a.id END) as upcoming_appointments,
    COUNT(DISTINCT cr.id) as total_visits,
    COALESCE(SUM(b.balance_amount), 0) as outstanding_balance
FROM patients p
JOIN users u ON p.user_id = u.id
LEFT JOIN appointments a ON p.id = a.patient_id
LEFT JOIN clinical_records cr ON p.id = cr.patient_id
LEFT JOIN bills b ON p.id = b.patient_id AND b.status != 'paid'
GROUP BY p.id, u.id;

-- View for doctor dashboard
CREATE VIEW doctor_dashboard AS
SELECT 
    d.id as doctor_id,
    u.id as user_id,
    u.first_name,
    u.last_name,
    d.specialization,
    COUNT(DISTINCT a.id) as total_appointments,
    COUNT(DISTINCT CASE WHEN a.appointment_date = CURDATE() THEN a.id END) as today_appointments,
    COUNT(DISTINCT p.id) as total_patients,
    COUNT(DISTINCT cr.id) as total_consultations
FROM doctors d
JOIN users u ON d.user_id = u.id
LEFT JOIN appointments a ON d.id = a.doctor_id
LEFT JOIN patients p ON a.patient_id = p.id
LEFT JOIN clinical_records cr ON d.id = cr.doctor_id
GROUP BY d.id, u.id;

-- View for admin dashboard
CREATE VIEW admin_dashboard AS
SELECT 
    (SELECT COUNT(*) FROM users WHERE status = 'active') as total_users,
    (SELECT COUNT(*) FROM patients) as total_patients,
    (SELECT COUNT(*) FROM doctors) as total_doctors,
    (SELECT COUNT(*) FROM appointments WHERE appointment_date = CURDATE()) as today_appointments,
    (SELECT COUNT(*) FROM appointments WHERE status = 'scheduled') as scheduled_appointments,
    (SELECT COALESCE(SUM(total_amount), 0) FROM bills WHERE bill_date = CURDATE()) as today_revenue,
    (SELECT COALESCE(SUM(balance_amount), 0) FROM bills WHERE status != 'paid') as outstanding_amount,
    (SELECT COUNT(*) FROM inventory_items WHERE current_stock <= minimum_stock) as low_stock_items;