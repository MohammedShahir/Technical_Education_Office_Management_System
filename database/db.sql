/* =========================================================
   DATABASE CREATION
========================================================= */
DROP DATABASE IF EXISTS inventory_system;
CREATE DATABASE IF NOT EXISTS inventory_system CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE inventory_system;

/* =========================================================
   LOOKUP TABLES - Tables for standardized values
========================================================= */
-- جدول أنواع المخازن
CREATE TABLE IF NOT EXISTS store_types (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(50) UNIQUE NOT NULL,
    arabic_name VARCHAR(50) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- جدول الوحدات
CREATE TABLE IF NOT EXISTS units (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(50) UNIQUE NOT NULL,
    arabic_name VARCHAR(50) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- جدول حالات الأصناف
CREATE TABLE IF NOT EXISTS item_conditions (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(50) UNIQUE NOT NULL,
    arabic_name VARCHAR(50) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- جدول حالات عمليات الجرد
CREATE TABLE IF NOT EXISTS operation_statuses (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(50) UNIQUE NOT NULL,
    arabic_name VARCHAR(50) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- جدول أدوار المستخدمين
CREATE TABLE IF NOT EXISTS user_roles (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(50) UNIQUE NOT NULL,
    arabic_name VARCHAR(50) NOT NULL,
    permissions JSON,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

/* =========================================================
   INSERT LOOKUP DATA
========================================================= */
INSERT INTO store_types (name, arabic_name) VALUES
('classroom', 'صف'),
('lab', 'مختبر'),
('office', 'مكتب'),
('warehouse', 'مستودع'),
('workshop', 'ورشة'),
('department', 'قسم'),
('hall', 'قاعة'),
('room', 'غرفة'),
('storage', 'مخزن');

INSERT INTO units (name, arabic_name) VALUES
('piece', 'عدد'),
('carton', 'كرتون'),
('unit', 'قطعة'),
('set', 'مجموعة'),
('box', 'علبة'),
('pack', 'رزمة'),
('meter', 'متر'),
('liter', 'لتر'),
('kilogram', 'كيلوغرام');

INSERT INTO item_conditions (name, arabic_name) VALUES
('new', 'جديد'),
('good', 'جيد'),
('used', 'مستعمل'),
('damaged', 'تالف'),
('not_working', 'عاطل'),
('consumed', 'مستهلك'),
('expired', 'منتهي الصلاحية');

INSERT INTO operation_statuses (name, arabic_name) VALUES
('draft', 'مسودة'),
('in_progress', 'قيد التنفيذ'),
('completed', 'مكتمل'),
('approved', 'معتمد'),
('rejected', 'مرفوض'),
('archived', 'مؤرشف');

INSERT INTO user_roles (name, arabic_name, permissions) VALUES
('super_admin', 'مدير عام', '{"all": true}'),
('admin', 'مدير نظام', '{"inventory": ["create", "read", "update", "delete"], "users": ["create", "read", "update"]}'),
('manager', 'مدير قسم', '{"inventory": ["create", "read", "update"], "reports": ["read"]}'),
('auditor', 'مراجع', '{"inventory": ["read", "update"], "reports": ["create", "read"]}'),
('custodian', 'أمين عهدة', '{"inventory": ["create", "read"], "items": ["read"]}'),
('viewer', 'مشاهد', '{"inventory": ["read"], "reports": ["read"]}');

/* =========================================================
   DEPARTMENTS TABLE - الأقسام والإدارات
========================================================= */
CREATE TABLE IF NOT EXISTS departments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    parent_id INT NULL,
    code VARCHAR(20) UNIQUE,
    name VARCHAR(150) NOT NULL,
    arabic_name VARCHAR(150) NOT NULL,
    description TEXT,
    contact_phone VARCHAR(20),
    contact_email VARCHAR(100),
    location VARCHAR(200),
    is_active BOOLEAN DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (parent_id) REFERENCES departments(id) ON DELETE SET NULL,
    INDEX idx_dept_code (code),
    INDEX idx_dept_name (name),
    INDEX idx_dept_active (is_active)
);

/* =========================================================
   USERS TABLE - جدول المستخدمين
========================================================= */
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    employee_id VARCHAR(50) UNIQUE,
    username VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    name VARCHAR(150) NOT NULL,
    arabic_name VARCHAR(150) NOT NULL,
    email VARCHAR(150) UNIQUE NOT NULL,
    phone VARCHAR(20),
    role_id INT NOT NULL,
    department_id INT,
    signature_path VARCHAR(500),
    is_active BOOLEAN DEFAULT TRUE,
    last_login TIMESTAMP NULL,
    created_by INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (role_id) REFERENCES user_roles(id),
    FOREIGN KEY (department_id) REFERENCES departments(id) ON DELETE SET NULL,
    FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE SET NULL,
    INDEX idx_user_employee (employee_id),
    INDEX idx_user_role (role_id),
    INDEX idx_user_dept (department_id),
    INDEX idx_user_active (is_active)
);

/* =========================================================
   STORES TABLE - جدول المخازن والغرف
========================================================= */
CREATE TABLE IF NOT EXISTS stores (
    id INT AUTO_INCREMENT PRIMARY KEY,
    store_code VARCHAR(50) UNIQUE,
    department_id INT NOT NULL,
    store_name VARCHAR(200) NOT NULL,
    arabic_name VARCHAR(200) NOT NULL,
    store_type_id INT NOT NULL,
    location VARCHAR(300),
    building VARCHAR(100),
    floor VARCHAR(50),
    room_number VARCHAR(50),
    custodian_id INT NOT NULL,
    capacity INT,
    current_value DECIMAL(15,2) DEFAULT 0.00,
    is_active BOOLEAN DEFAULT TRUE,
    notes TEXT,
    created_by INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (department_id) REFERENCES departments(id) ON DELETE CASCADE,
    FOREIGN KEY (store_type_id) REFERENCES store_types(id),
    FOREIGN KEY (custodian_id) REFERENCES users(id),
    FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE SET NULL,
    INDEX idx_store_code (store_code),
    INDEX idx_store_dept (department_id),
    INDEX idx_store_type (store_type_id),
    INDEX idx_store_custodian (custodian_id),
    INDEX idx_store_active (is_active)
);

/* =========================================================
   ITEMS CATEGORIES - فئات الأصناف
========================================================= */
CREATE TABLE IF NOT EXISTS item_categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    parent_id INT NULL,
    category_code VARCHAR(50) UNIQUE,
    category_name VARCHAR(100) NOT NULL,
    arabic_name VARCHAR(100) NOT NULL,
    description TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (parent_id) REFERENCES item_categories(id) ON DELETE SET NULL,
    INDEX idx_category_code (category_code)
);

/* =========================================================
   ITEMS TABLE - جدول الأصناف
========================================================= */
CREATE TABLE IF NOT EXISTS items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    item_code VARCHAR(100) UNIQUE NOT NULL,
    barcode VARCHAR(100) UNIQUE,
    item_name VARCHAR(300) NOT NULL,
    arabic_name VARCHAR(300) NOT NULL,
    category_id INT,
    unit_id INT NOT NULL,
    description TEXT,
    specifications JSON,
    min_quantity INT DEFAULT 0,
    max_quantity INT DEFAULT 1000,
    default_price DECIMAL(15,2) DEFAULT 0.00,
    last_purchase_price DECIMAL(15,2),
    last_purchase_date DATE,
    supplier VARCHAR(200),
    is_active BOOLEAN DEFAULT TRUE,
    created_by INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (category_id) REFERENCES item_categories(id) ON DELETE SET NULL,
    FOREIGN KEY (unit_id) REFERENCES units(id),
    FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE SET NULL,
    INDEX idx_item_code (item_code),
    INDEX idx_item_barcode (barcode),
    INDEX idx_item_category (category_id),
    INDEX idx_item_active (is_active)
);

/* =========================================================
   INVENTORY OPERATIONS - عمليات الجرد
========================================================= */
CREATE TABLE IF NOT EXISTS inventory_operations (
    id INT AUTO_INCREMENT PRIMARY KEY,
    operation_number VARCHAR(100) UNIQUE NOT NULL,
    operation_year INT NOT NULL,
    store_id INT NOT NULL,
    inventory_date DATE NOT NULL,
    form_number VARCHAR(100),
    previous_inventory_date DATE,
    committee_head_id INT NOT NULL,
    status_id INT DEFAULT 1,
    total_items_count INT DEFAULT 0,
    total_quantity INT DEFAULT 0,
    total_value DECIMAL(15,2) DEFAULT 0.00,
    discrepancy_count INT DEFAULT 0,
    discrepancy_value DECIMAL(15,2) DEFAULT 0.00,
    notes TEXT,
    created_by INT NOT NULL,
    approved_by INT,
    approved_at TIMESTAMP NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (store_id) REFERENCES stores(id) ON DELETE CASCADE,
    FOREIGN KEY (committee_head_id) REFERENCES users(id),
    FOREIGN KEY (status_id) REFERENCES operation_statuses(id),
    FOREIGN KEY (created_by) REFERENCES users(id),
    FOREIGN KEY (approved_by) REFERENCES users(id) ON DELETE SET NULL,
    INDEX idx_op_number (operation_number),
    INDEX idx_op_store (store_id),
    INDEX idx_op_date (inventory_date),
    INDEX idx_op_status (status_id),
    INDEX idx_op_year (operation_year)
);

/* =========================================================
   INVENTORY DETAILS - تفاصيل الجرد
========================================================= */
CREATE TABLE IF NOT EXISTS inventory_details (
    id INT AUTO_INCREMENT PRIMARY KEY,
    inventory_operation_id INT NOT NULL,
    item_id INT NOT NULL,
    item_number INT NOT NULL,
    book_balance INT NOT NULL DEFAULT 0,
    actual_balance INT NOT NULL DEFAULT 0,
    increase_quantity INT DEFAULT 0,
    decrease_quantity INT DEFAULT 0,
    unit_price DECIMAL(15,2) NOT NULL,
    total_value DECIMAL(15,2) DEFAULT 0.00,
    item_condition_id INT NOT NULL,
    previous_condition_id INT,
    notes TEXT,
    discrepancy_reason VARCHAR(500),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (inventory_operation_id) REFERENCES inventory_operations(id) ON DELETE CASCADE,
    FOREIGN KEY (item_id) REFERENCES items(id) ON DELETE CASCADE,
    FOREIGN KEY (item_condition_id) REFERENCES item_conditions(id),
    FOREIGN KEY (previous_condition_id) REFERENCES item_conditions(id) ON DELETE SET NULL,
    UNIQUE KEY unique_item_in_operation (inventory_operation_id, item_id),
    INDEX idx_detail_operation (inventory_operation_id),
    INDEX idx_detail_item (item_id),
    INDEX idx_detail_condition (item_condition_id)
);

/* =========================================================
   COMMITTEE MEMBERS - أعضاء لجان الجرد
========================================================= */
CREATE TABLE IF NOT EXISTS committee_members (
    id INT AUTO_INCREMENT PRIMARY KEY,
    inventory_operation_id INT NOT NULL,
    user_id INT NOT NULL,
    role VARCHAR(50) NOT NULL DEFAULT 'member',
    signature_path VARCHAR(500),
    signed_at TIMESTAMP NULL,
    notes TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (inventory_operation_id) REFERENCES inventory_operations(id) ON DELETE CASCADE,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    UNIQUE KEY unique_member_in_committee (inventory_operation_id, user_id),
    INDEX idx_committee_operation (inventory_operation_id),
    INDEX idx_committee_user (user_id)
);

/* =========================================================
   ACKNOWLEDGMENTS - الإقرارات والالتزامات
========================================================= */
CREATE TABLE IF NOT EXISTS acknowledgments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    inventory_operation_id INT NOT NULL,
    custodian_id INT NOT NULL,
    acknowledgment_text TEXT NOT NULL,
    signature_path VARCHAR(500),
    acknowledgment_date DATE NOT NULL,
    witness_id INT,
    notes TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (inventory_operation_id) REFERENCES inventory_operations(id) ON DELETE CASCADE,
    FOREIGN KEY (custodian_id) REFERENCES users(id),
    FOREIGN KEY (witness_id) REFERENCES users(id) ON DELETE SET NULL,
    INDEX idx_ack_operation (inventory_operation_id),
    INDEX idx_ack_custodian (custodian_id)
);

/* =========================================================
   AUDIT LOG - سجل التدقيق
========================================================= */
CREATE TABLE IF NOT EXISTS audit_log (
    id INT AUTO_INCREMENT PRIMARY KEY,
    table_name VARCHAR(100) NOT NULL,
    record_id INT NOT NULL,
    action_type VARCHAR(50) NOT NULL,
    old_values JSON,
    new_values JSON,
    user_id INT NOT NULL,
    ip_address VARCHAR(45),
    user_agent TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_audit_table (table_name),
    INDEX idx_audit_record (record_id),
    INDEX idx_audit_user (user_id),
    INDEX idx_audit_date (created_at)
);

/* =========================================================
   REPORTS - التقارير المحفوظة
========================================================= */
CREATE TABLE IF NOT EXISTS reports (
    id INT AUTO_INCREMENT PRIMARY KEY,
    report_code VARCHAR(100) UNIQUE NOT NULL,
    report_name VARCHAR(200) NOT NULL,
    report_type VARCHAR(50) NOT NULL,
    parameters JSON NOT NULL,
    filters JSON,
    generated_by INT NOT NULL,
    file_path VARCHAR(500),
    is_scheduled BOOLEAN DEFAULT FALSE,
    schedule_frequency VARCHAR(50),
    last_generated TIMESTAMP NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (generated_by) REFERENCES users(id),
    INDEX idx_report_code (report_code),
    INDEX idx_report_type (report_type),
    INDEX idx_report_scheduled (is_scheduled)
);

/* =========================================================
   NOTIFICATIONS - الإشعارات
========================================================= */
CREATE TABLE IF NOT EXISTS notifications (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    title VARCHAR(200) NOT NULL,
    message TEXT NOT NULL,
    type VARCHAR(50) NOT NULL,
    related_table VARCHAR(100),
    related_id INT,
    is_read BOOLEAN DEFAULT FALSE,
    read_at TIMESTAMP NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    INDEX idx_notif_user (user_id),
    INDEX idx_notif_read (is_read),
    INDEX idx_notif_type (type)
);

/* =========================================================
   BACKUP LOG - سجل النسخ الاحتياطي
========================================================= */
CREATE TABLE IF NOT EXISTS backup_log (
    id INT AUTO_INCREMENT PRIMARY KEY,
    backup_type VARCHAR(50) NOT NULL,
    file_path VARCHAR(500) NOT NULL,
    file_size BIGINT,
    records_count INT,
    backed_up_by INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (backed_up_by) REFERENCES users(id) ON DELETE SET NULL,
    INDEX idx_backup_type (backup_type),
    INDEX idx_backup_date (created_at)
);

/* =========================================================
   INSERT DEPARTMENTS DATA
========================================================= */
INSERT INTO departments (id, code, name, arabic_name, is_active) VALUES
(1, 'NAV-001', 'Navigation Department', 'الملاحة', TRUE),
(2, 'MAINT-001', 'Maintenance Department', 'قسم الصيانة', TRUE),
(3, 'WORKSHOP-001', 'General Workshop', 'الورشة العامة', TRUE),
(4, 'CLASS-001', 'Classrooms Building', 'مبنى الصفوف', TRUE),
(5, 'FOOD-001', 'Food Industries', 'الصناعات الغذائية', TRUE),
(6, 'REFRIG-001', 'Refrigeration Department', 'التبريد', TRUE),
(7, 'ART-001', 'Drawing Department', 'الرسم', TRUE),
(8, 'HR-001', 'Employee Affairs', 'شؤون الموظفين', TRUE),
(9, 'REG-001', 'Registration Department', 'التسجيل', TRUE),
(10, 'TEACHERS-001', 'Teachers Office', 'المدرسين', TRUE),
(11, 'VSA-001', 'Vice Dean for Student Affairs', 'نائب العميد لشؤون الطلاب', TRUE),
(12, 'VAA-001', 'Vice Dean for Academic Affairs', 'نائب العميد للشؤون الأكاديمية', TRUE),
(13, 'VFA-001', 'Vice Dean for Financial & Administrative Affairs', 'نائب العميد للشؤون المالية والإدارية', TRUE),
(14, 'SEC-001', 'Dean Secretariat', 'سكرتارية العميد', TRUE),
(15, 'DEAN-001', 'Dean Office', 'مكتب العميد', TRUE),
(16, 'MEDIA-001', 'Educational Media Hall', 'قاعة الوسائل التعليمية', TRUE),
(17, 'GUARD-001', 'Security Guard', 'الحراسة', TRUE),
(18, 'GEN-001', 'General Materials', 'المواد العامة', TRUE),
(19, 'PHYSICS-001', 'Physics Department', 'الفيزياء', TRUE),
(20, 'STORES-001', 'Storekeeper Office', 'أمين المستودع', TRUE);

/* =========================================================
   INSERT USERS DATA
========================================================= */
-- أولاً: إنشاء مستخدم مدير النظام
INSERT INTO users (employee_id, username, password, name, arabic_name, email, phone, role_id, department_id, is_active) VALUES
('ADMIN-001', 'admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'System Administrator', 'مدير النظام', 'admin@inventory.edu', '0111111111', 2, 13, TRUE);

-- إدخال أمناء العهدة كمستخدمين
INSERT INTO users (employee_id, username, password, name, arabic_name, email, phone, role_id, department_id, is_active, created_by) VALUES
('EMP-001', 'akram', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Akram Abdulrashid', 'اكرم عبدالرشيد', 'akram@college.edu', '0111111112', 5, 1, TRUE, 1),
('EMP-002', 'hassan', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Hassan Qasim Saeed', 'حسن قاسم سعيد', 'hassan@college.edu', '0111111113', 5, 2, TRUE, 1),
('EMP-003', 'omar', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Omar Mohammed Maaroof', 'عمر محمد معروف', 'omar@college.edu', '0111111114', 5, 2, TRUE, 1),
('EMP-004', 'wajeeh', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Wajeeh Mohammed Thabet', 'وجيه محمد ثابت', 'wajeeh@college.edu', '0111111115', 5, 3, TRUE, 1),
('EMP-005', 'iyad', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Iyad Dilshad', 'اياد دلشاد', 'iyad@college.edu', '0111111116', 5, 4, TRUE, 1),
('EMP-006', 'fahad', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Fahad Iskandar', 'فهد اسكندر', 'fahad@college.edu', '0111111117', 5, 5, TRUE, 1),
('EMP-007', 'shaimaa', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Shaimaa Mohammed Ahmed Taramom', 'شيماء محمد احمد طرموم', 'shaimaa@college.edu', '0111111118', 5, 6, TRUE, 1),
('EMP-008', 'mazen', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Mazen Hameed', 'مازن حميد', 'mazen@college.edu', '0111111119', 5, 6, TRUE, 1),
('EMP-009', 'nasser', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Nasser Ali Abdullah', 'ناصر علي عبدالله', 'nasser@college.edu', '0111111120', 5, 7, TRUE, 1),
('EMP-010', 'basheer', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Basheer Ali Abdullah', 'بشير علي عبدالله', 'basheer@college.edu', '0111111121', 5, 8, TRUE, 1),
('EMP-011', 'abdulqader', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Abdulqader', 'عبدالقادر', 'abdulqader@college.edu', '0111111122', 5, 9, TRUE, 1),
('EMP-012', 'security', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Security Guard', 'الحراسة الامنية', 'security@college.edu', '0111111123', 5, 17, TRUE, 1),
('EMP-013', 'raed', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Raed Salem Al-Afari', 'رائد سالم العفاري', 'raed@college.edu', '0111111124', 5, 11, TRUE, 1),
('EMP-014', 'adeeb', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Adeeb Ahmed Fadhl Mabjar', 'اديب احمد فضل مبجر', 'adeeb@college.edu', '0111111125', 5, 12, TRUE, 1),
('EMP-015', 'abdulnasser1', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Abdulnasser Ahmed Mohammed', 'عبدالناصر احمد محمد', 'abdulnasser1@college.edu', '0111111126', 5, 14, TRUE, 1),
('EMP-016', 'abdulnasser2', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Abdulnasser Mohammed Ahmed', 'عبدالناصر محمد احمد', 'abdulnasser2@college.edu', '0111111127', 5, 15, TRUE, 1);

/* =========================================================
   INSERT STORES DATA
========================================================= */
INSERT INTO stores (store_code, department_id, store_name, arabic_name, store_type_id, location, custodian_id, created_by) VALUES
('ST-NAV-001', 1, 'Navigation Classroom', 'صف الملاحة البحرية', 1, 'Building A, First Floor, Room 101', 2, 1),
('ST-NAV-002', 1, 'Navigation Warehouse', 'مستودع قسم الملاحة والاصطياد', 4, 'Building A, Ground Floor, Room 010', 2, 1),
('ST-NAV-003', 1, 'Navigation Lab', 'مختبر الملاحة والاصطياد', 2, 'Building A, Second Floor, Room 201', 2, 1),
('ST-MAINT-001', 2, 'Maintenance Department', 'قسم الصيانة', 6, 'Building B, Ground Floor', 3, 1),
('ST-MAINT-002', 2, 'Electrical Warehouse', 'مستودع الكهرباء (داخل الصف)', 4, 'Building B, First Floor, Room 102', 4, 1),
('ST-WORK-001', 3, 'General Workshop', 'الورشة العامة', 5, 'Building C, Ground Floor', 5, 1),
('ST-PHYS-001', 19, 'Physics Lab', 'مختبر الفيزياء', 2, 'Building D, Second Floor, Room 205', 6, 1),
('ST-FOOD-001', 5, 'Food Industries Lab', 'مختبر الصناعات الغذائية', 2, 'Building E, First Floor, Room 103', 7, 1),
('ST-REFR-001', 6, 'Refrigeration Lab', 'مختبر التبريد', 2, 'Building F, Ground Floor', 8, 1),
('ST-REFR-002', 6, 'Refrigeration Workshop', 'ورشة التبريد', 5, 'Building F, Ground Floor', 9, 1),
('ST-ART-001', 7, 'Drawing Classroom', 'صف الرسم', 1, 'Building G, First Floor, Room 104', 10, 1),
('ST-HR-001', 8, 'Employee Affairs Office', 'مكتب شؤون الموظفين', 3, 'Administration Building, First Floor', 11, 1),
('ST-REG-001', 9, 'Registration Office', 'مكتب قسم التسجيل', 3, 'Administration Building, Ground Floor', 12, 1),
('ST-TEACH-001', 10, 'Teachers Office', 'مكتب المدرسين', 3, 'Building H, First Floor', 13, 1),
('ST-VSA-001', 11, 'Vice Dean Student Affairs Office', 'مكتب نائب العميد لشؤون الطلاب', 3, 'Administration Building, Second Floor', 14, 1),
('ST-VAA-001', 12, 'Vice Dean Academic Affairs Office', 'مكتب نائب العميد لشؤون الاكاديمية', 3, 'Administration Building, Second Floor', 15, 1),
('ST-VFA-001', 13, 'Vice Dean Financial Office', 'مكتب نائب العميد للشؤون المالية والادارية', 3, 'Administration Building, Second Floor', 11, 1),
('ST-SEC-001', 14, 'Dean Secretariat Office', 'مكتب سكرتارية العميد', 3, 'Administration Building, Third Floor', 16, 1),
('ST-DEAN-001', 15, 'Dean Office', 'مكتب العميد', 3, 'Administration Building, Third Floor', 17, 1),
('ST-MEDIA-001', 16, 'Educational Media Hall', 'قاعة الوسائل التعليمية', 7, 'Building I, Ground Floor', 15, 1),
('ST-GUARD-001', 17, 'Security Room', 'غرفة الحراسة', 8, 'Main Gate Building', 13, 1),
('ST-GEN-001', 18, 'General Materials Classroom', 'صفوف المواد العامة', 1, 'Building J, First Floor', 6, 1),
('ST-PHYS-002', 19, 'Physics Lab 2', 'مختبر الفيزياء', 2, 'Building D, Second Floor, Room 206', 6, 1),
('ST-STORES-001', 20, 'Storekeeper Office', 'مكتب امين المستودع', 3, 'Warehouse Building, Ground Floor', 9, 1);

/* =========================================================
   INSERT ITEM CATEGORIES
========================================================= */
INSERT INTO item_categories (category_code, category_name, arabic_name, description) VALUES
('CAT-001', 'Electronics', 'الكترونيات', 'Electronic devices and equipment'),
('CAT-002', 'Furniture', 'أثاث', 'Office and classroom furniture'),
('CAT-003', 'Laboratory Equipment', 'أجهزة المختبر', 'Scientific laboratory equipment'),
('CAT-004', 'Tools', 'أدوات', 'Hand and power tools'),
('CAT-005', 'Stationery', 'قرطاسية', 'Office supplies and stationery'),
('CAT-006', 'Books', 'كتب', 'Educational books and references'),
('CAT-007', 'Safety Equipment', 'معدات السلامة', 'Safety and protective equipment'),
('CAT-008', 'Cleaning Materials', 'مواد تنظيف', 'Cleaning supplies and materials'),
('CAT-009', 'Electrical', 'كهرباء', 'Electrical equipment and supplies'),
('CAT-010', 'Computer Equipment', 'معدات الحاسوب', 'Computers and related equipment');

/* =========================================================
   INSERT SAMPLE ITEMS
========================================================= */
INSERT INTO items (item_code, item_name, arabic_name, category_id, unit_id, description, default_price, is_active, created_by) VALUES
('ITEM-001', 'Desktop Computer', 'حاسوب مكتبي', 10, 1, 'Dell Optiplex 7060', 2500.00, TRUE, 1),
('ITEM-002', 'Office Chair', 'كرسي مكتب', 2, 1, 'Ergonomic office chair', 350.00, TRUE, 1),
('ITEM-003', 'Microscope', 'مجهر', 3, 1, 'Biological microscope 1000x', 1200.00, TRUE, 1),
('ITEM-004', 'Hammer', 'مطرقة', 4, 1, 'Steel hammer 500g', 25.00, TRUE, 1),
('ITEM-005', 'A4 Paper Pack', 'ورق A4', 5, 6, 'A4 paper 80gsm 500 sheets', 15.00, TRUE, 1),
('ITEM-006', 'Physics Book', 'كتاب فيزياء', 6, 1, 'University Physics 14th edition', 80.00, TRUE, 1),
('ITEM-007', 'Fire Extinguisher', 'مطفأة حريق', 7, 1, '6kg ABC fire extinguisher', 150.00, TRUE, 1),
('ITEM-008', 'Broom', 'مكنسة', 8, 1, 'Plastic broom', 12.00, TRUE, 1),
('ITEM-009', 'LED Bulb', 'لمبة LED', 9, 1, '18W LED bulb', 8.00, TRUE, 1),
('ITEM-010', 'Projector', 'جهاز عرض', 10, 1, 'Epson multimedia projector', 1800.00, TRUE, 1),
('ITEM-011', 'Desk', 'طاولة مكتب', 2, 1, 'Wooden office desk', 450.00, TRUE, 1),
('ITEM-012', 'Test Tube Set', 'مجموعة أنابيب اختبار', 3, 4, 'Set of 50 test tubes', 45.00, TRUE, 1),
('ITEM-013', 'Screwdriver Set', 'مجموعة مفكات', 4, 4, 'Set of 10 screwdrivers', 35.00, TRUE, 1),
('ITEM-014', 'Notebook', 'دفتر', 5, 1, '100-page notebook', 5.00, TRUE, 1),
('ITEM-015', 'Calculator', 'آلة حاسبة', 10, 1, 'Scientific calculator', 60.00, TRUE, 1);

/* =========================================================
   INSERT SAMPLE INVENTORY OPERATIONS
========================================================= */
INSERT INTO inventory_operations (operation_number, operation_year, store_id, inventory_date, committee_head_id, status_id, created_by) VALUES
('INV-2024-001', 2024, 1, '2024-01-15', 1, 3, 1),
('INV-2024-002', 2024, 2, '2024-01-20', 1, 3, 1),
('INV-2024-003', 2024, 3, '2024-02-10', 1, 4, 1);

/* =========================================================
   INSERT SAMPLE INVENTORY DETAILS
========================================================= */
INSERT INTO inventory_details (inventory_operation_id, item_id, item_number, book_balance, actual_balance, unit_price, item_condition_id) VALUES
(1, 1, 1, 10, 10, 2500.00, 2),
(1, 2, 2, 25, 24, 350.00, 2),
(1, 3, 3, 5, 5, 1200.00, 2),
(2, 4, 1, 15, 14, 25.00, 2),
(2, 5, 2, 100, 98, 15.00, 2),
(3, 6, 1, 50, 50, 80.00, 2),
(3, 7, 2, 8, 8, 150.00, 2);

/* =========================================================
   INSERT SAMPLE COMMITTEE MEMBERS
========================================================= */
INSERT INTO committee_members (inventory_operation_id, user_id, role) VALUES
(1, 1, 'head'),
(1, 2, 'member'),
(1, 3, 'member'),
(2, 1, 'head'),
(2, 4, 'member'),
(3, 1, 'head'),
(3, 5, 'member');

/* =========================================================
   INSERT SAMPLE ACKNOWLEDGMENTS
========================================================= */
INSERT INTO acknowledgments (inventory_operation_id, custodian_id, acknowledgment_text, acknowledgment_date, witness_id) VALUES
(1, 2, 'أقر بأن جميع الأصناف المذكورة في كشف الجرد صحيحة وتم جردها بحضوري', '2024-01-15', 1),
(2, 2, 'أقر بصحة كشف الجرد وتعهد بالمحافظة على الأصناف', '2024-01-20', 1),
(3, 2, 'تم الجرد بحضوري وأقر بصحة النتائج', '2024-02-10', 1);

/* =========================================================
   TRIGGERS - المشغلات التلقائية
========================================================= */
DELIMITER $$

-- لحساب القيم في تفاصيل الجرد عند الإدخال
CREATE TRIGGER trg_inventory_details_insert
BEFORE INSERT ON inventory_details
FOR EACH ROW
BEGIN
    DECLARE v_increase INT DEFAULT 0;
    DECLARE v_decrease INT DEFAULT 0;
    
    -- حساب الزيادة والنقصان
    IF NEW.actual_balance > NEW.book_balance THEN
        SET v_increase = NEW.actual_balance - NEW.book_balance;
        SET v_decrease = 0;
    ELSEIF NEW.actual_balance < NEW.book_balance THEN
        SET v_increase = 0;
        SET v_decrease = NEW.book_balance - NEW.actual_balance;
    ELSE
        SET v_increase = 0;
        SET v_decrease = 0;
    END IF;
    
    SET NEW.increase_quantity = v_increase;
    SET NEW.decrease_quantity = v_decrease;
    SET NEW.total_value = NEW.actual_balance * NEW.unit_price;
END$$

-- لحساب القيم في تفاصيل الجرد عند التحديث
CREATE TRIGGER trg_inventory_details_update
BEFORE UPDATE ON inventory_details
FOR EACH ROW
BEGIN
    DECLARE v_increase INT DEFAULT 0;
    DECLARE v_decrease INT DEFAULT 0;
    
    -- حساب الزيادة والنقصان
    IF NEW.actual_balance > NEW.book_balance THEN
        SET v_increase = NEW.actual_balance - NEW.book_balance;
        SET v_decrease = 0;
    ELSEIF NEW.actual_balance < NEW.book_balance THEN
        SET v_increase = 0;
        SET v_decrease = NEW.book_balance - NEW.actual_balance;
    ELSE
        SET v_increase = 0;
        SET v_decrease = 0;
    END IF;
    
    SET NEW.increase_quantity = v_increase;
    SET NEW.decrease_quantity = v_decrease;
    SET NEW.total_value = NEW.actual_balance * NEW.unit_price;
END$$

-- لتحديث إحصائيات عملية الجرد عند إضافة تفاصيل
CREATE TRIGGER trg_update_operation_stats_insert
AFTER INSERT ON inventory_details
FOR EACH ROW
BEGIN
    UPDATE inventory_operations io
    SET 
        total_items_count = (SELECT COUNT(DISTINCT item_id) FROM inventory_details WHERE inventory_operation_id = NEW.inventory_operation_id),
        total_quantity = (SELECT SUM(actual_balance) FROM inventory_details WHERE inventory_operation_id = NEW.inventory_operation_id),
        total_value = (SELECT SUM(total_value) FROM inventory_details WHERE inventory_operation_id = NEW.inventory_operation_id),
        discrepancy_count = (SELECT COUNT(*) FROM inventory_details WHERE inventory_operation_id = NEW.inventory_operation_id AND actual_balance != book_balance),
        discrepancy_value = (SELECT SUM((actual_balance - book_balance) * unit_price) FROM inventory_details WHERE inventory_operation_id = NEW.inventory_operation_id)
    WHERE id = NEW.inventory_operation_id;
END$$

-- لتحديث إحصائيات عملية الجرد عند تحديث تفاصيل
CREATE TRIGGER trg_update_operation_stats_update
AFTER UPDATE ON inventory_details
FOR EACH ROW
BEGIN
    UPDATE inventory_operations io
    SET 
        total_items_count = (SELECT COUNT(DISTINCT item_id) FROM inventory_details WHERE inventory_operation_id = NEW.inventory_operation_id),
        total_quantity = (SELECT SUM(actual_balance) FROM inventory_details WHERE inventory_operation_id = NEW.inventory_operation_id),
        total_value = (SELECT SUM(total_value) FROM inventory_details WHERE inventory_operation_id = NEW.inventory_operation_id),
        discrepancy_count = (SELECT COUNT(*) FROM inventory_details WHERE inventory_operation_id = NEW.inventory_operation_id AND actual_balance != book_balance),
        discrepancy_value = (SELECT SUM((actual_balance - book_balance) * unit_price) FROM inventory_details WHERE inventory_operation_id = NEW.inventory_operation_id)
    WHERE id = NEW.inventory_operation_id;
END$$

-- لتحديث إحصائيات عملية الجرد عند حذف تفاصيل
CREATE TRIGGER trg_update_operation_stats_delete
AFTER DELETE ON inventory_details
FOR EACH ROW
BEGIN
    UPDATE inventory_operations io
    SET 
        total_items_count = (SELECT COUNT(DISTINCT item_id) FROM inventory_details WHERE inventory_operation_id = OLD.inventory_operation_id),
        total_quantity = (SELECT SUM(actual_balance) FROM inventory_details WHERE inventory_operation_id = OLD.inventory_operation_id),
        total_value = (SELECT SUM(total_value) FROM inventory_details WHERE inventory_operation_id = OLD.inventory_operation_id),
        discrepancy_count = (SELECT COUNT(*) FROM inventory_details WHERE inventory_operation_id = OLD.inventory_operation_id AND actual_balance != book_balance),
        discrepancy_value = (SELECT SUM((actual_balance - book_balance) * unit_price) FROM inventory_details WHERE inventory_operation_id = OLD.inventory_operation_id)
    WHERE id = OLD.inventory_operation_id;
END$$

-- لتسجيل التغييرات في سجل التدقيق - الإصدار المصحح
CREATE TRIGGER trg_audit_inventory_operations
AFTER UPDATE ON inventory_operations
FOR EACH ROW
BEGIN
    DECLARE v_user_id INT;
    
    -- البحث عن معرف المستخدم الحالي بناءً على اسم المستخدم الحالي
    SELECT id INTO v_user_id FROM users WHERE username = SUBSTRING_INDEX(SESSION_USER(), '@', 1) LIMIT 1;
    
    IF OLD.status_id != NEW.status_id OR OLD.total_value != NEW.total_value THEN
        INSERT INTO audit_log (table_name, record_id, action_type, old_values, new_values, user_id)
        VALUES ('inventory_operations', NEW.id, 'UPDATE',
                JSON_OBJECT('status_id', OLD.status_id, 'total_value', OLD.total_value),
                JSON_OBJECT('status_id', NEW.status_id, 'total_value', NEW.total_value),
                COALESCE(v_user_id, NEW.created_by));
    END IF;
END$$

DELIMITER ;

/* =========================================================
   STORED PROCEDURES - الإجراءات المخزنة
========================================================= */
DELIMITER $$

-- لإجراء جرد كامل لمخزن
CREATE PROCEDURE sp_complete_inventory(
    IN p_operation_id INT,
    IN p_approved_by INT
)
BEGIN
    DECLARE v_store_id INT;
    DECLARE v_custodian_id INT;
    
    -- الحصول على بيانات المخزن وامين العهدة
    SELECT store_id, s.custodian_id INTO v_store_id, v_custodian_id
    FROM inventory_operations io
    JOIN stores s ON io.store_id = s.id
    WHERE io.id = p_operation_id;
    
    -- تحديث حالة العملية
    UPDATE inventory_operations 
    SET status_id = 3, -- مكتمل
        approved_by = p_approved_by,
        approved_at = NOW()
    WHERE id = p_operation_id;
    
    -- إرسال إشعار لأمين العهدة
    INSERT INTO notifications (user_id, title, message, type, related_table, related_id)
    VALUES (v_custodian_id, 'اكتمال الجرد', 'تم إكمال عملية الجرد للمخزن الخاص بك', 'inventory', 'inventory_operations', p_operation_id);
    
    COMMIT;
END$$

-- لتوليد رقم عملية جرد جديد
CREATE PROCEDURE sp_generate_operation_number(
    IN p_year INT,
    OUT p_operation_number VARCHAR(100)
)
BEGIN
    DECLARE v_next_number INT;
    
    -- الحصول على أكبر رقم عملية لهذا العام
    SELECT COALESCE(MAX(CAST(SUBSTRING(operation_number, 10) AS UNSIGNED)), 0) + 1
    INTO v_next_number
    FROM inventory_operations
    WHERE operation_year = p_year;
    
    -- توليد الرقم
    SET p_operation_number = CONCAT('INV-', p_year, '-', LPAD(v_next_number, 3, '0'));
END$$

-- للحصول على تقرير جرد مخزن
CREATE PROCEDURE sp_get_store_inventory_report(
    IN p_store_id INT,
    IN p_start_date DATE,
    IN p_end_date DATE
)
BEGIN
    SELECT 
        io.operation_number,
        io.inventory_date,
        s.store_name,
        s.arabic_name AS store_arabic_name,
        d.arabic_name AS department_name,
        u.arabic_name AS custodian_name,
        COUNT(DISTINCT id.item_id) AS total_items,
        SUM(id.book_balance) AS total_book_balance,
        SUM(id.actual_balance) AS total_actual_balance,
        SUM(id.increase_quantity) AS total_increase,
        SUM(id.decrease_quantity) AS total_decrease,
        SUM(id.total_value) AS total_value,
        os.arabic_name AS status,
        io.created_at
    FROM inventory_operations io
    JOIN stores s ON io.store_id = s.id
    JOIN departments d ON s.department_id = d.id
    JOIN users u ON s.custodian_id = u.id
    JOIN operation_statuses os ON io.status_id = os.id
    LEFT JOIN inventory_details id ON io.id = id.inventory_operation_id
    WHERE io.store_id = p_store_id
        AND io.inventory_date BETWEEN p_start_date AND p_end_date
    GROUP BY io.id, io.operation_number, io.inventory_date, s.store_name, s.arabic_name, 
             d.arabic_name, u.arabic_name, os.arabic_name, io.created_at
    ORDER BY io.inventory_date DESC;
END$$

DELIMITER ;

/* =========================================================
   FUNCTIONS - الدوال
========================================================= */
DELIMITER $$

-- لحساب القيمة الإجمالية لمخزن في تاريخ محدد
CREATE FUNCTION fn_get_store_value_on_date(
    p_store_id INT,
    p_date DATE
) RETURNS DECIMAL(15,2)
DETERMINISTIC
BEGIN
    DECLARE v_total_value DECIMAL(15,2) DEFAULT 0;
    
    SELECT COALESCE(SUM(id.total_value), 0)
    INTO v_total_value
    FROM inventory_details id
    JOIN inventory_operations io ON id.inventory_operation_id = io.id
    WHERE io.store_id = p_store_id
        AND io.inventory_date = p_date
        AND io.status_id IN (3, 4); -- مكتمل أو معتمد
    
    RETURN v_total_value;
END$$

-- للحصول على عدد الأصناف بحالة معينة في مخزن
CREATE FUNCTION fn_get_items_by_condition(
    p_store_id INT,
    p_condition_id INT
) RETURNS INT
DETERMINISTIC
BEGIN
    DECLARE v_count INT DEFAULT 0;
    
    SELECT COUNT(*)
    INTO v_count
    FROM inventory_details id
    JOIN inventory_operations io ON id.inventory_operation_id = io.id
    WHERE io.store_id = p_store_id
        AND id.item_condition_id = p_condition_id
        AND io.id = (
            SELECT MAX(id2.inventory_operation_id)
            FROM inventory_details id2
            JOIN inventory_operations io2 ON id2.inventory_operation_id = io2.id
            WHERE io2.store_id = p_store_id
        );
    
    RETURN v_count;
END$$

DELIMITER ;

/* =========================================================
   VIEWS - العروض
========================================================= */
-- عرض تقارير الجرد الموجزة
CREATE OR REPLACE VIEW vw_inventory_summary AS
SELECT 
    io.id,
    io.operation_number,
    io.inventory_date,
    s.store_code,
    s.store_name,
    s.arabic_name AS store_arabic_name,
    d.arabic_name AS department_name,
    u.arabic_name AS custodian_name,
    os.arabic_name AS status,
    COUNT(DISTINCT id.item_id) AS total_items,
    SUM(id.book_balance) AS total_book_balance,
    SUM(id.actual_balance) AS total_actual_balance,
    SUM(id.increase_quantity) AS total_increase,
    SUM(id.decrease_quantity) AS total_decrease,
    SUM(id.total_value) AS total_value,
    io.discrepancy_count,
    io.discrepancy_value,
    io.created_at,
    creator.arabic_name AS created_by_name
FROM inventory_operations io
JOIN stores s ON io.store_id = s.id
JOIN departments d ON s.department_id = d.id
JOIN users u ON s.custodian_id = u.id
JOIN operation_statuses os ON io.status_id = os.id
JOIN users creator ON io.created_by = creator.id
LEFT JOIN inventory_details id ON io.id = id.inventory_operation_id
GROUP BY io.id, io.operation_number, io.inventory_date, s.store_code, s.store_name, s.arabic_name,
         d.arabic_name, u.arabic_name, os.arabic_name, io.discrepancy_count, io.discrepancy_value,
         io.created_at, creator.arabic_name
ORDER BY io.inventory_date DESC, io.operation_number DESC;

-- عرض تفاصيل الجرد الكاملة (شكل Excel)
CREATE OR REPLACE VIEW vw_inventory_excel AS
SELECT 
    io.operation_number AS 'رقم_النموذج',
    s.store_name AS 'اسم_المخزن',
    s.arabic_name AS 'اسم_المخزن_عربي',
    u.arabic_name AS 'أمين_العهدة',
    io.inventory_date AS 'تاريخ_الجرد',
    d.arabic_name AS 'القسم',
    id.item_number AS 'رقم_الصنف',
    i.item_code AS 'كود_الصنف',
    i.item_name AS 'اسم_الصنف',
    i.arabic_name AS 'اسم_الصنف_عربي',
    un.arabic_name AS 'الوحدة',
    id.book_balance AS 'الرصيد_بالدفتر',
    id.actual_balance AS 'الرصيد_الفعلي',
    id.increase_quantity AS 'الزيادة',
    id.decrease_quantity AS 'النقص',
    id.unit_price AS 'سعر_الوحدة',
    id.total_value AS 'القيمة',
    ic.arabic_name AS 'الحالة',
    id.notes AS 'ملاحظات',
    os.arabic_name AS 'حالة_العملية',
    io.created_at AS 'تاريخ_الإدخال'
FROM inventory_operations io
JOIN stores s ON io.store_id = s.id
JOIN departments d ON s.department_id = d.id
JOIN users u ON s.custodian_id = u.id
JOIN operation_statuses os ON io.status_id = os.id
JOIN inventory_details id ON io.id = id.inventory_operation_id
JOIN items i ON id.item_id = i.id
JOIN units un ON i.unit_id = un.id
JOIN item_conditions ic ON id.item_condition_id = ic.id
WHERE io.status_id IN (3, 4) -- مكتمل أو معتمد
ORDER BY io.inventory_date DESC, io.operation_number DESC, id.item_number ASC;

-- عرض الأصناف المتاحة في كل مخزن
CREATE OR REPLACE VIEW vw_store_items AS
SELECT 
    s.store_code,
    s.store_name,
    s.arabic_name AS store_arabic_name,
    d.arabic_name AS department_name,
    i.item_code,
    i.item_name,
    i.arabic_name AS item_arabic_name,
    un.arabic_name AS unit_name,
    ic.arabic_name AS condition_name,
    MAX(io.inventory_date) AS last_inventory_date,
    MAX(id.actual_balance) AS current_quantity,
    MAX(id.unit_price) AS current_price,
    MAX(id.total_value) AS current_value
FROM stores s
JOIN departments d ON s.department_id = d.id
JOIN inventory_operations io ON s.id = io.store_id
JOIN inventory_details id ON io.id = id.inventory_operation_id
JOIN items i ON id.item_id = i.id
JOIN units un ON i.unit_id = un.id
JOIN item_conditions ic ON id.item_condition_id = ic.id
WHERE io.status_id IN (3, 4)
    AND io.id IN (
        SELECT MAX(id2.inventory_operation_id)
        FROM inventory_details id2
        JOIN inventory_operations io2 ON id2.inventory_operation_id = io2.id
        WHERE io2.store_id = s.id
        GROUP BY id2.item_id
    )
GROUP BY s.store_code, s.store_name, s.arabic_name, d.arabic_name, 
         i.item_code, i.item_name, i.arabic_name, un.arabic_name, ic.arabic_name;

/* =========================================================
   INDEXES - الفهارس لتحسين الأداء
========================================================= */
CREATE INDEX idx_items_code ON items(item_code);
CREATE INDEX idx_items_name ON items(item_name);
CREATE INDEX idx_items_category ON items(category_id);
CREATE INDEX idx_stores_department ON stores(department_id);
CREATE INDEX idx_stores_custodian ON stores(custodian_id);
CREATE INDEX idx_inventory_op_store ON inventory_operations(store_id);
CREATE INDEX idx_inventory_op_status ON inventory_operations(status_id);
CREATE INDEX idx_inventory_op_date ON inventory_operations(inventory_date);
CREATE INDEX idx_inventory_details_op ON inventory_details(inventory_operation_id);
CREATE INDEX idx_inventory_details_item ON inventory_details(item_id);
CREATE INDEX idx_users_department ON users(department_id);
CREATE INDEX idx_users_role ON users(role_id);
CREATE INDEX idx_audit_table_record ON audit_log(table_name, record_id);
CREATE INDEX idx_notifications_user ON notifications(user_id);
CREATE INDEX idx_notifications_read ON notifications(is_read);

/* =========================================================
   EVENT - الأحداث المجدولة
========================================================= */
DELIMITER $$

CREATE EVENT IF NOT EXISTS ev_cleanup_old_logs
ON SCHEDULE EVERY 1 MONTH
STARTS CURRENT_TIMESTAMP + INTERVAL 1 MONTH
DO
BEGIN
    -- حذف سجلات التدقيق الأقدم من سنة
    DELETE FROM audit_log WHERE created_at < DATE_SUB(NOW(), INTERVAL 1 YEAR);
    
    -- حذف الإشعارات المقروءة الأقدم من 6 أشهر
    DELETE FROM notifications WHERE is_read = TRUE AND created_at < DATE_SUB(NOW(), INTERVAL 6 MONTH);
END$$

DELIMITER ;

/* =========================================================
   FINAL SETUP
========================================================= */
-- تمكين الأحداث
SET GLOBAL event_scheduler = ON;

-- تعليقات على الجداول
ALTER TABLE departments COMMENT = 'جدول الأقسام والإدارات في الكلية';
ALTER TABLE stores COMMENT = 'جدول المخازن والغرف والمعامل';
ALTER TABLE items COMMENT = 'جدول الأصناف والمواد المخزنة';
ALTER TABLE inventory_operations COMMENT = 'جدول عمليات الجرد';
ALTER TABLE inventory_details COMMENT = 'جدول تفاصيل عمليات الجرد';
ALTER TABLE users COMMENT = 'جدول مستخدمي النظام';