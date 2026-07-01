<?php
$conn = mysqli_connect("localhost","root","","school_marks_management");
if (!$conn) die("DB Connection Failed: " . mysqli_connect_error());

// Auto-create SPMS tables
$tbls = [];
$tr = mysqli_query($conn,"SHOW TABLES LIKE 'spms_%'");
while($r=mysqli_fetch_row($tr)) $tbls[]=$r[0];
if(count($tbls)<6){
    $sql=file_get_contents(__DIR__.'/../database/spms.sql');
    foreach(explode(';',$sql) as $s){
        $s=trim(preg_replace('/--[^\n]*/','',str_replace("\r",'',$s)));
        if(strlen($s)>10) @mysqli_query($conn,$s);
    }
}
// Also ensure messages and report_requests tables exist
@mysqli_query($conn,"CREATE TABLE IF NOT EXISTS spms_messages (
    id INT AUTO_INCREMENT PRIMARY KEY,
    parent_id INT NOT NULL,
    sender ENUM('parent','admin') NOT NULL,
    message TEXT NOT NULL,
    is_read TINYINT(1) DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (parent_id) REFERENCES spms_parents(id) ON DELETE CASCADE
)");
@mysqli_query($conn,"CREATE TABLE IF NOT EXISTS spms_report_requests (
    id INT AUTO_INCREMENT PRIMARY KEY,
    parent_id INT NOT NULL,
    report_type VARCHAR(100) NOT NULL,
    description TEXT,
    status ENUM('pending','processing','ready','rejected') DEFAULT 'pending',
    admin_note TEXT,
    file_name VARCHAR(255),
    file_path VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (parent_id) REFERENCES spms_parents(id) ON DELETE CASCADE
)");
?>