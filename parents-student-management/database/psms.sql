-- ============================================================
-- Parents Student Management System (PSMS)
-- Uses database: school_marks_management
-- All tables prefixed with psms_ to avoid conflicts
-- ============================================================

USE school_marks_management;

-- PSMS USERS (admin, teacher, parent, student roles)
CREATE TABLE IF NOT EXISTS psms_users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    fullname VARCHAR(150) NOT NULL,
    email VARCHAR(150),
    phone VARCHAR(30),
    role ENUM('admin','teacher','parent','student') NOT NULL,
    photo VARCHAR(255) DEFAULT '',
    status ENUM('active','inactive') DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- PSMS PARENTS
CREATE TABLE IF NOT EXISTS psms_parents (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT,
    first_name VARCHAR(80) NOT NULL,
    last_name VARCHAR(80) NOT NULL,
    gender ENUM('Male','Female','Other') DEFAULT 'Male',
    phone VARCHAR(30),
    email VARCHAR(150),
    national_id VARCHAR(50),
    address TEXT,
    occupation VARCHAR(100),
    photo VARCHAR(255) DEFAULT '',
    status ENUM('active','inactive') DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES psms_users(id) ON DELETE SET NULL
);

-- PSMS STUDENTS (extends existing students table)
CREATE TABLE IF NOT EXISTS psms_students (
    id INT AUTO_INCREMENT PRIMARY KEY,
    student_id INT,           -- links to existing students.student_id
    reg_number VARCHAR(50),
    first_name VARCHAR(80) NOT NULL,
    last_name VARCHAR(80) NOT NULL,
    gender ENUM('Male','Female','Other') DEFAULT 'Male',
    dob DATE,
    class_id INT,             -- links to existing classes.class_id
    parent_id INT,
    photo VARCHAR(255) DEFAULT '',
    status ENUM('active','inactive','graduated') DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (parent_id) REFERENCES psms_parents(id) ON DELETE SET NULL
);

-- PSMS ATTENDANCE
CREATE TABLE IF NOT EXISTS psms_attendance (
    id INT AUTO_INCREMENT PRIMARY KEY,
    student_id INT NOT NULL,
    class_id INT,
    date DATE NOT NULL,
    status ENUM('present','absent','late','excused') DEFAULT 'present',
    remarks VARCHAR(255),
    marked_by INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (student_id) REFERENCES psms_students(id) ON DELETE CASCADE,
    FOREIGN KEY (marked_by) REFERENCES psms_users(id) ON DELETE SET NULL
);

-- PSMS FEES
CREATE TABLE IF NOT EXISTS psms_fees (
    id INT AUTO_INCREMENT PRIMARY KEY,
    student_id INT NOT NULL,
    amount_due DECIMAL(10,2) DEFAULT 0,
    amount_paid DECIMAL(10,2) DEFAULT 0,
    balance DECIMAL(10,2) GENERATED ALWAYS AS (amount_due - amount_paid) STORED,
    payment_date DATE,
    term VARCHAR(30),
    academic_year VARCHAR(20),
    receipt_no VARCHAR(50),
    notes TEXT,
    recorded_by INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (student_id) REFERENCES psms_students(id) ON DELETE CASCADE,
    FOREIGN KEY (recorded_by) REFERENCES psms_users(id) ON DELETE SET NULL
);

-- PSMS DISCIPLINE
CREATE TABLE IF NOT EXISTS psms_discipline (
    id INT AUTO_INCREMENT PRIMARY KEY,
    student_id INT NOT NULL,
    incident_date DATE NOT NULL,
    description TEXT NOT NULL,
    action_taken TEXT,
    severity ENUM('minor','moderate','serious') DEFAULT 'minor',
    recorded_by INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (student_id) REFERENCES psms_students(id) ON DELETE CASCADE,
    FOREIGN KEY (recorded_by) REFERENCES psms_users(id) ON DELETE SET NULL
);

-- PSMS ANNOUNCEMENTS
CREATE TABLE IF NOT EXISTS psms_announcements (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(200) NOT NULL,
    content TEXT NOT NULL,
    type ENUM('general','exam','event','fee','other') DEFAULT 'general',
    target ENUM('all','parents','teachers','students') DEFAULT 'all',
    posted_by INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (posted_by) REFERENCES psms_users(id) ON DELETE SET NULL
);

-- PSMS MESSAGES
CREATE TABLE IF NOT EXISTS psms_messages (
    id INT AUTO_INCREMENT PRIMARY KEY,
    sender_id INT NOT NULL,
    receiver_id INT NOT NULL,
    message TEXT NOT NULL,
    is_read TINYINT(1) DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (sender_id)   REFERENCES psms_users(id) ON DELETE CASCADE,
    FOREIGN KEY (receiver_id) REFERENCES psms_users(id) ON DELETE CASCADE
);

-- PSMS ASSIGNMENTS
CREATE TABLE IF NOT EXISTS psms_assignments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(200) NOT NULL,
    description TEXT,
    subject_id INT,
    class_id INT,
    due_date DATE,
    file_path VARCHAR(255),
    posted_by INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (posted_by) REFERENCES psms_users(id) ON DELETE SET NULL
);

-- DEFAULT ADMIN
INSERT IGNORE INTO psms_users (username, password, fullname, email, role)
VALUES ('psms_admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'PSMS Administrator', 'admin@psms.com', 'admin');
