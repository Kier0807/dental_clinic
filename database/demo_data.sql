-- Demo Data for Dental Clinic Management System
-- This file contains sample data for testing and demonstration purposes

USE dental_clinic_db;

-- Insert demo users (passwords are hashed versions of 'password123')
INSERT INTO users (email, password, role_id, first_name, last_name, phone, address, date_of_birth, gender, status) VALUES
-- Doctors
('dr.smith@dentalclinic.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 2, 'John', 'Smith', '+1-555-0101', '123 Medical Ave, Health City', '1980-05-15', 'male', 'active'),
('dr.johnson@dentalclinic.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 2, 'Sarah', 'Johnson', '+1-555-0102', '456 Dental St, Care Town', '1985-08-22', 'female', 'active'),
('dr.brown@dentalclinic.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 2, 'Michael', 'Brown', '+1-555-0103', '789 Oral Health Blvd', '1978-12-10', 'male', 'active'),

-- Patients
('patient1@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 3, 'Emily', 'Davis', '+1-555-0201', '321 Patient Lane, Hometown', '1990-03-25', 'female', 'active'),
('patient2@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 3, 'Robert', 'Wilson', '+1-555-0202', '654 Care Circle, Wellness City', '1985-07-18', 'male', 'active'),
('patient3@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 3, 'Lisa', 'Anderson', '+1-555-0203', '987 Health Street, Recovery Town', '1992-11-30', 'female', 'active'),
('patient4@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 3, 'David', 'Martinez', '+1-555-0204', '147 Smile Avenue, Happy Valley', '1988-01-12', 'male', 'active'),
('patient5@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 3, 'Jennifer', 'Taylor', '+1-555-0205', '258 Dental Drive, Bright City', '1995-09-05', 'female', 'active');

-- Insert doctors
INSERT INTO doctors (user_id, license_number, specialization, qualification, experience_years, consultation_fee, available_from, available_to, working_days, bio, is_available) VALUES
(2, 'DDS001', 'General Dentistry', 'DDS - Doctor of Dental Surgery, University of Health Sciences', 15, 150.00, '09:00:00', '17:00:00', 'monday,tuesday,wednesday,thursday,friday', 'Experienced general dentist with focus on preventive care and patient comfort.', 1),
(3, 'DDS002', 'Orthodontics', 'DDS, MS Orthodontics - Advanced Dental Institute', 12, 200.00, '08:00:00', '16:00:00', 'monday,tuesday,wednesday,thursday,friday,saturday', 'Specialist in orthodontics and dentofacial orthopedics. Expert in braces and Invisalign.', 1),
(4, 'DDS003', 'Oral Surgery', 'DDS, MD - Oral and Maxillofacial Surgery, Medical University', 18, 300.00, '10:00:00', '18:00:00', 'tuesday,wednesday,thursday,friday', 'Board-certified oral and maxillofacial surgeon specializing in complex extractions and implants.', 1);

-- Insert patients
INSERT INTO patients (user_id, patient_id, emergency_contact_name, emergency_contact_phone, blood_group, allergies, medical_history, insurance_provider, insurance_number, preferred_doctor_id) VALUES
(5, 'P20240001', 'Mark Davis', '+1-555-0301', 'A+', 'Penicillin', 'No significant medical history', 'HealthCare Plus', 'HC123456789', 1),
(6, 'P20240002', 'Mary Wilson', '+1-555-0302', 'O-', 'None known', 'Hypertension, controlled with medication', 'MediCare Pro', 'MP987654321', 2),
(7, 'P20240003', 'Tom Anderson', '+1-555-0303', 'B+', 'Latex', 'Diabetes Type 2', 'Universal Health', 'UH456789123', 1),
(8, 'P20240004', 'Anna Martinez', '+1-555-0304', 'AB+', 'None known', 'No significant medical history', 'HealthCare Plus', 'HC789123456', 3),
(9, 'P20240005', 'James Taylor', '+1-555-0305', 'A-', 'Aspirin', 'Asthma, uses inhaler', 'MediCare Pro', 'MP321654987', 2);

-- Insert sample appointments
INSERT INTO appointments (appointment_number, patient_id, doctor_id, appointment_date, appointment_time, duration_minutes, status, appointment_type, chief_complaint, notes, created_by) VALUES
('APT202410210001', 1, 1, '2024-10-22', '09:00:00', 30, 'scheduled', 'consultation', 'Routine checkup', 'Regular cleaning and examination', 1),
('APT202410210002', 2, 2, '2024-10-22', '10:30:00', 60, 'confirmed', 'consultation', 'Teeth alignment consultation', 'Patient interested in orthodontic treatment', 1),
('APT202410210003', 3, 1, '2024-10-22', '14:00:00', 45, 'scheduled', 'follow_up', 'Follow-up after filling', 'Check healing progress', 1),
('APT202410210004', 4, 3, '2024-10-23', '11:00:00', 90, 'scheduled', 'treatment', 'Wisdom tooth extraction', 'Impacted wisdom tooth removal', 1),
('APT202410210005', 5, 2, '2024-10-23', '15:30:00', 30, 'confirmed', 'routine_checkup', 'Regular cleaning', 'Routine maintenance visit', 1),
('APT202410210006', 1, 1, '2024-10-24', '09:30:00', 60, 'completed', 'treatment', 'Cavity filling', 'Composite filling on upper molar', 1),
('APT202410210007', 2, 1, '2024-10-25', '13:00:00', 30, 'scheduled', 'consultation', 'Tooth pain', 'Patient reports sensitivity', 1);

-- Insert clinical records for completed appointments
INSERT INTO clinical_records (patient_id, doctor_id, appointment_id, visit_date, chief_complaint, history_of_present_illness, examination_findings, diagnosis, treatment_plan, notes, follow_up_date) VALUES
(1, 1, 6, '2024-10-24', 'Cavity filling', 'Patient reported pain when chewing on upper right side for 2 weeks', 'Carious lesion on tooth #3 (upper right first molar), no signs of pulpal involvement', 'Dental caries - tooth #3', 'Composite restoration of tooth #3', 'Procedure completed successfully. Patient tolerated well. Post-operative instructions given.', '2024-11-24');

-- Insert treatment plans
INSERT INTO treatment_plans (patient_id, doctor_id, clinical_record_id, treatment_name, description, estimated_cost, estimated_sessions, priority, status, start_date, end_date) VALUES
(1, 1, 1, 'Composite Restoration', 'Tooth-colored filling for upper right molar', 250.00, 1, 'medium', 'completed', '2024-10-24', '2024-10-24'),
(2, 2, NULL, 'Orthodontic Treatment', 'Comprehensive orthodontic treatment with braces', 4500.00, 24, 'medium', 'planned', '2024-11-01', '2025-11-01'),
(4, 3, NULL, 'Wisdom Tooth Extraction', 'Surgical removal of impacted wisdom tooth', 800.00, 1, 'high', 'planned', '2024-10-23', '2024-10-23');

-- Insert prescriptions
INSERT INTO prescriptions (patient_id, doctor_id, clinical_record_id, prescription_number, medication_name, dosage, frequency, duration, instructions, quantity, status, prescribed_date) VALUES
(1, 1, 1, 'RX20241024001', 'Ibuprofen', '400mg', 'Every 6 hours as needed', '3 days', 'Take with food. For pain management only.', 12, 'active', '2024-10-24');

-- Insert inventory items
INSERT INTO inventory_items (category_id, item_code, name, description, unit, current_stock, minimum_stock, maximum_stock, unit_price, supplier, expiry_date, status) VALUES
-- Dental Instruments
(1, 'DEN0001', 'Dental Mirror', 'Stainless steel dental examination mirror', 'piece', 50, 10, 100, 15.99, 'Dental Supply Co.', NULL, 'active'),
(1, 'DEN0002', 'Dental Probe', 'Periodontal probe for examination', 'piece', 30, 5, 50, 25.50, 'Dental Supply Co.', NULL, 'active'),
(1, 'DEN0003', 'Dental Forceps', 'Extraction forceps set', 'set', 10, 2, 20, 150.00, 'Professional Dental Tools', NULL, 'active'),

-- Medications
(2, 'MED0001', 'Lidocaine 2%', 'Local anesthetic injection', 'vial', 25, 5, 50, 12.50, 'PharmaDental', '2025-06-30', 'active'),
(2, 'MED0002', 'Amoxicillin 500mg', 'Antibiotic capsules', 'bottle', 15, 3, 30, 18.75, 'MediSupply Inc.', '2025-12-31', 'active'),
(2, 'MED0003', 'Fluoride Varnish', 'Topical fluoride treatment', 'tube', 20, 5, 40, 22.00, 'Dental Care Products', '2025-08-15', 'active'),

-- Consumables
(3, 'CON0001', 'Disposable Gloves', 'Nitrile examination gloves', 'box', 100, 20, 200, 8.99, 'Safety First Medical', NULL, 'active'),
(3, 'CON0002', 'Face Masks', 'Surgical face masks', 'box', 75, 15, 150, 12.50, 'Safety First Medical', NULL, 'active'),
(3, 'CON0003', 'Dental Bibs', 'Patient protection bibs', 'pack', 40, 10, 80, 15.25, 'Comfort Dental Supplies', NULL, 'active');

-- Insert stock movements
INSERT INTO stock_movements (item_id, movement_type, quantity, reference_type, notes, moved_by) VALUES
(1, 'in', 50, 'purchase', 'Initial stock purchase', 1),
(2, 'in', 30, 'purchase', 'Initial stock purchase', 1),
(3, 'in', 10, 'purchase', 'Initial stock purchase', 1),
(4, 'in', 25, 'purchase', 'Initial stock purchase', 1),
(5, 'in', 15, 'purchase', 'Initial stock purchase', 1),
(6, 'in', 20, 'purchase', 'Initial stock purchase', 1),
(7, 'in', 100, 'purchase', 'Initial stock purchase', 1),
(8, 'in', 75, 'purchase', 'Initial stock purchase', 1),
(9, 'in', 40, 'purchase', 'Initial stock purchase', 1);

-- Insert bills
INSERT INTO bills (bill_number, patient_id, appointment_id, treatment_plan_id, bill_date, due_date, subtotal, tax_amount, discount_amount, total_amount, paid_amount, balance_amount, status, notes, created_by) VALUES
('INV202410240001', 1, 6, 1, '2024-10-24', '2024-11-23', 250.00, 25.00, 0.00, 275.00, 275.00, 0.00, 'paid', 'Composite restoration - fully paid', 1);

-- Insert bill items
INSERT INTO bill_items (bill_id, item_type, item_name, description, quantity, unit_price, total_price) VALUES
(1, 'service', 'Composite Restoration', 'Tooth-colored filling for upper right molar', 1, 250.00, 250.00);

-- Insert payments
INSERT INTO payments (bill_id, payment_number, payment_date, amount, payment_method, transaction_reference, notes, received_by) VALUES
(1, 'PAY202410240001', '2024-10-24', 275.00, 'card', 'CC-1234567890', 'Payment for composite restoration', 1);

-- Insert sample messages
INSERT INTO messages (sender_id, recipient_id, subject, message, message_type, sent_at) VALUES
(1, 5, 'Appointment Confirmation', 'Your appointment for October 22nd at 9:00 AM has been confirmed. Please arrive 15 minutes early.', 'appointment', '2024-10-21 10:30:00'),
(2, 6, 'Treatment Plan Discussion', 'Please review the orthodontic treatment plan we discussed. Feel free to contact us with any questions.', 'treatment', '2024-10-21 14:15:00'),
(1, 7, 'Post-Treatment Care', 'Thank you for visiting us today. Please follow the post-operative instructions provided. Contact us if you experience any unusual symptoms.', 'treatment', '2024-10-24 16:45:00');

-- Insert audit logs for demonstration
INSERT INTO audit_logs (user_id, action, table_name, record_id, ip_address, user_agent) VALUES
(1, 'login', 'users', 1, '192.168.1.100', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36'),
(2, 'login', 'users', 2, '192.168.1.101', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36'),
(1, 'create', 'appointments', 1, '192.168.1.100', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36'),
(1, 'create', 'bills', 1, '192.168.1.100', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36'),
(2, 'update', 'appointments', 2, '192.168.1.101', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36');

-- Update system settings with demo clinic information
UPDATE system_settings SET setting_value = 'Bright Smile Dental Clinic' WHERE setting_key = 'clinic_name';
UPDATE system_settings SET setting_value = '123 Dental Avenue, Healthcare City, HC 12345' WHERE setting_key = 'clinic_address';
UPDATE system_settings SET setting_value = '+1-555-DENTAL (336-8255)' WHERE setting_key = 'clinic_phone';
UPDATE system_settings SET setting_value = 'info@brightsmile.com' WHERE setting_key = 'clinic_email';