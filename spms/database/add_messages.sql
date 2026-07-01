USE school_marks_management;

-- Direct messages between parent and admin
CREATE TABLE IF NOT EXISTS spms_messages (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    parent_id   INT NOT NULL,
    sender      ENUM('parent','admin') NOT NULL,
    message     TEXT NOT NULL,
    is_read     TINYINT(1) DEFAULT 0,
    created_at  TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (parent_id) REFERENCES spms_parents(id) ON DELETE CASCADE
);
