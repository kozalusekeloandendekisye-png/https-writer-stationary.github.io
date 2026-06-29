-- ============================================================
-- DATABASE: komucollege-fieldmanagment
-- ============================================================

USE `komucollege-fieldmanagment`;

-- ============================================================
-- 1. USERS TABLE
-- ============================================================
CREATE TABLE IF NOT EXISTS users (
    id INT PRIMARY KEY AUTO_INCREMENT,
    full_name VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    role ENUM('student', 'lecturer', 'admin') DEFAULT 'student',
    phone VARCHAR(20),
    profile_pic VARCHAR(255),
    status ENUM('active', 'inactive', 'suspended') DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_email (email),
    INDEX idx_role (role)
);

-- ============================================================
-- 2. STUDENTS TABLE
-- ============================================================
CREATE TABLE IF NOT EXISTS students (
    student_id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT UNIQUE NOT NULL,
    student_number VARCHAR(20) UNIQUE NOT NULL,
    course VARCHAR(100),
    year_of_study INT DEFAULT 1,
    placement_location VARCHAR(255),
    placement_latitude DECIMAL(10, 8),
    placement_longitude DECIMAL(11, 8),
    placement_radius INT DEFAULT 100,
    supervisor_id INT,
    status ENUM('active', 'inactive', 'graduated') DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (supervisor_id) REFERENCES users(id) ON DELETE SET NULL,
    INDEX idx_student_number (student_number),
    INDEX idx_course (course)
);

-- ============================================================
-- 3. ATTENDANCE TABLE
-- ============================================================
CREATE TABLE IF NOT EXISTS attendance (
    id INT PRIMARY KEY AUTO_INCREMENT,
    student_id INT NOT NULL,
    check_in_time DATETIME,
    check_out_time DATETIME,
    check_in_latitude DECIMAL(10, 8),
    check_in_longitude DECIMAL(11, 8),
    check_out_latitude DECIMAL(10, 8),
    check_out_longitude DECIMAL(11, 8),
    check_in_selfie VARCHAR(255),
    check_out_selfie VARCHAR(255),
    hours_worked DECIMAL(5, 2) DEFAULT 0.00,
    status ENUM('present', 'absent', 'excused') DEFAULT 'absent',
    is_within_radius BOOLEAN DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (student_id) REFERENCES students(student_id) ON DELETE CASCADE,
    INDEX idx_student_date (student_id, check_in_time)
);

-- ============================================================
-- 4. DAILY LOGS TABLE
-- ============================================================
CREATE TABLE IF NOT EXISTS daily_logs (
    id INT PRIMARY KEY AUTO_INCREMENT,
    student_id INT NOT NULL,
    attendance_id INT,
    date DATE NOT NULL,
    activities TEXT NOT NULL,
    skills_learned TEXT NOT NULL,
    challenges TEXT,
    solutions TEXT,
    photos TEXT,
    status ENUM('pending', 'approved', 'rejected') DEFAULT 'pending',
    approved_by INT,
    approved_at TIMESTAMP NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (student_id) REFERENCES students(student_id) ON DELETE CASCADE,
    FOREIGN KEY (attendance_id) REFERENCES attendance(id) ON DELETE SET NULL,
    FOREIGN KEY (approved_by) REFERENCES users(id) ON DELETE SET NULL,
    INDEX idx_student_date (student_id, date)
);

-- ============================================================
-- 5. PLACEMENT SITES TABLE
-- ============================================================
CREATE TABLE IF NOT EXISTS placement_sites (
    id INT PRIMARY KEY AUTO_INCREMENT,
    site_name VARCHAR(200) NOT NULL,
    address TEXT,
    latitude DECIMAL(10, 8),
    longitude DECIMAL(11, 8),
    radius INT DEFAULT 100,
    contact_person VARCHAR(100),
    contact_phone VARCHAR(20),
    contact_email VARCHAR(100),
    max_students INT DEFAULT 10,
    status ENUM('active', 'inactive') DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_status (status)
);

-- ============================================================
-- 6. STUDENT PLACEMENT TABLE
-- ============================================================
CREATE TABLE IF NOT EXISTS student_placement (
    id INT PRIMARY KEY AUTO_INCREMENT,
    student_id INT NOT NULL,
    site_id INT NOT NULL,
    start_date DATE NOT NULL,
    end_date DATE,
    status ENUM('active', 'completed', 'terminated') DEFAULT 'active',
    notes TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (student_id) REFERENCES students(student_id) ON DELETE CASCADE,
    FOREIGN KEY (site_id) REFERENCES placement_sites(id) ON DELETE CASCADE,
    INDEX idx_student (student_id)
);

-- ============================================================
-- 7. LECTURER_STUDENT TABLE
-- ============================================================
CREATE TABLE IF NOT EXISTS lecturer_students (
    id INT PRIMARY KEY AUTO_INCREMENT,
    lecturer_id INT NOT NULL,
    student_id INT NOT NULL,
    assigned_date DATE DEFAULT CURRENT_DATE,
    status ENUM('active', 'inactive') DEFAULT 'active',
    UNIQUE KEY unique_assignment (lecturer_id, student_id),
    FOREIGN KEY (lecturer_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (student_id) REFERENCES students(student_id) ON DELETE CASCADE,
    INDEX idx_lecturer (lecturer_id)
);

-- ============================================================
-- 8. NOTIFICATIONS TABLE
-- ============================================================
CREATE TABLE IF NOT EXISTS notifications (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT NOT NULL,
    title VARCHAR(255) NOT NULL,
    message TEXT NOT NULL,
    type ENUM('info', 'warning', 'success', 'error') DEFAULT 'info',
    is_read BOOLEAN DEFAULT FALSE,
    link VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    INDEX idx_user_read (user_id, is_read)
);

-- ============================================================
-- 9. SETTINGS TABLE
-- ============================================================
CREATE TABLE IF NOT EXISTS settings (
    id INT PRIMARY KEY AUTO_INCREMENT,
    setting_key VARCHAR(100) UNIQUE NOT NULL,
    setting_value TEXT,
    description TEXT,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_key (setting_key)
);

-- ============================================================
-- 10. DEFAULT DATA
-- ============================================================

-- System Settings
INSERT IGNORE INTO settings (setting_key, setting_value, description) VALUES
('app_name', 'Komu College Field Management System', 'Application name'),
('app_version', '1.0.0', 'Application version');

-- Admin (password: admin123)
INSERT IGNORE INTO users (full_name, email, password, role, status) 
VALUES ('Admin', 'admin@komu.ac.tz', MD5('admin123'), 'admin', 'active');

-- Lecturer (password: lecturer123)
INSERT IGNORE INTO users (full_name, email, password, role, status) 
VALUES ('Dr. John Mwangi', 'john.mwangi@komu.ac.tz', MD5('lecturer123'), 'lecturer', 'active');

-- Students (password: student123)
INSERT IGNORE INTO users (full_name, email, password, role, status) VALUES 
('Alice Mwamba', 'alice.mwamba@student.komu.ac.tz', MD5('student123'), 'student', 'active'),
('Bob Mushi', 'bob.mushi@student.komu.ac.tz', MD5('student123'), 'student', 'active'),
('Catherine John', 'catherine.john@student.komu.ac.tz', MD5('student123'), 'student', 'active'),
('David Mwakyusa', 'david.mwakyusa@student.komu.ac.tz', MD5('student123'), 'student', 'active');

-- Student Details
INSERT IGNORE INTO students (user_id, student_number, course, placement_location, supervisor_id) VALUES 
(2, 'KOMU/2024/001', 'Computer Science', 'Tanzania Telecom, Mbeya', 1),
(3, 'KOMU/2024/002', 'Business Administration', 'NMB Bank, Mbeya', 1),
(4, 'KOMU/2024/003', 'Computer Science', 'Tanzania Telecom, Mbeya', 1),
(5, 'KOMU/2024/004', 'Business Administration', 'NMB Bank, Mbeya', 1);

-- Placement Sites
INSERT IGNORE INTO placement_sites (site_name, address, latitude, longitude, contact_person, contact_phone) VALUES 
('Tanzania Telecom', 'Mbeya City Center, Tanzania', -8.900000, 33.450000, 'Joseph Mgaya', '0712345678'),
('NMB Bank Mbeya', 'Mbeya Main Street, Tanzania', -8.905000, 33.455000, 'Rose Mwakyembe', '0712345679');

-- Assign Lecturers to Students
INSERT IGNORE INTO lecturer_students (lecturer_id, student_id) VALUES 
(1, 1), (1, 2), (1, 3), (1, 4);