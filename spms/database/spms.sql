-- ============================================================
-- School Parent Management System (SPMS)
-- Same database: school_marks_management
-- All tables prefixed spms_
-- ============================================================

USE school_marks_management;

-- SPMS PARENT ACCOUNTS
CREATE TABLE IF NOT EXISTS spms_parents (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    fullname    VARCHAR(150) NOT NULL,
    username    VARCHAR(100) NOT NULL UNIQUE,
    password    VARCHAR(255) NOT NULL,
    phone       VARCHAR(30),
    email       VARCHAR(150),
    student_id  INT,           -- links to students.student_id
    status      ENUM('active','inactive','pending') DEFAULT 'active',
    created_at  TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (student_id) REFERENCES students(student_id) ON DELETE SET NULL
);

-- SPMS ADMIN ACCOUNTS
CREATE TABLE IF NOT EXISTS spms_admins (
    id         INT AUTO_INCREMENT PRIMARY KEY,
    fullname   VARCHAR(150) NOT NULL,
    username   VARCHAR(100) NOT NULL UNIQUE,
    password   VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- SPMS ANNOUNCEMENTS
CREATE TABLE IF NOT EXISTS spms_announcements (
    id         INT AUTO_INCREMENT PRIMARY KEY,
    title      VARCHAR(200) NOT NULL,
    content    TEXT NOT NULL,
    type       ENUM('general','exam','event','fee','discipline','other') DEFAULT 'general',
    target     ENUM('all','parents','public') DEFAULT 'all',
    admin_id   INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (admin_id) REFERENCES spms_admins(id) ON DELETE SET NULL
);

-- SPMS ANNOUNCEMENT COMMENTS
CREATE TABLE IF NOT EXISTS spms_comments (
    id              INT AUTO_INCREMENT PRIMARY KEY,
    announcement_id INT NOT NULL,
    parent_id       INT NOT NULL,
    comment         TEXT NOT NULL,
    created_at      TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (announcement_id) REFERENCES spms_announcements(id) ON DELETE CASCADE,
    FOREIGN KEY (parent_id)       REFERENCES spms_parents(id) ON DELETE CASCADE
);

-- SPMS REQUESTS / PROBLEMS
CREATE TABLE IF NOT EXISTS spms_requests (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    parent_id   INT NOT NULL,
    subject     VARCHAR(200) NOT NULL,
    message     TEXT NOT NULL,
    category    ENUM('academic','fees','discipline','general','other') DEFAULT 'general',
    status      ENUM('pending','read','replied','closed') DEFAULT 'pending',
    admin_reply TEXT,
    replied_at  DATETIME,
    created_at  TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (parent_id) REFERENCES spms_parents(id) ON DELETE CASCADE
);

-- DEFAULT ADMIN
INSERT IGNORE INTO spms_admins (fullname, username, password)
VALUES ('SPMS Admin', 'spms_admin',
        '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi');

-- SAMPLE ANNOUNCEMENTS
INSERT IGNORE INTO spms_announcements (title, content, type, target, admin_id) VALUES
('Welcome to SPMS', 'Welcome to the School Parent Management System. Stay updated on your child\'s progress.', 'general', 'all', 1),
('Term 1 Exams Schedule', 'Term 1 examinations will begin on the 15th of next month. Please ensure students are prepared.', 'exam', 'all', 1);
