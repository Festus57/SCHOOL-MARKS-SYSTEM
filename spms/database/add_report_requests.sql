USE school_marks_management;

-- Parent report requests table
CREATE TABLE IF NOT EXISTS spms_report_requests (
    id           INT AUTO_INCREMENT PRIMARY KEY,
    parent_id    INT NOT NULL,
    report_type  VARCHAR(100) NOT NULL,  -- e.g. "Term 1 Report", "Annual Report"
    description  TEXT,                   -- parent notes/details
    status       ENUM('pending','processing','ready','rejected') DEFAULT 'pending',
    admin_note   TEXT,                   -- admin reply note
    file_name    VARCHAR(255),           -- uploaded file name
    file_path    VARCHAR(255),           -- stored file path
    created_at   TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at   TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (parent_id) REFERENCES spms_parents(id) ON DELETE CASCADE
);
