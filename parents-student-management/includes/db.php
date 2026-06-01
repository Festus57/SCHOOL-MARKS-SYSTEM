<?php
// PSMS shares the same database as school-marks-management
$conn = mysqli_connect("localhost", "root", "", "school_marks_management");
if (!$conn) die("Connection Failed: " . mysqli_connect_error());

// Auto-create PSMS tables if not exist
$tables_sql = file_get_contents(__DIR__ . '/../database/psms.sql');
// Run each statement
$statements = array_filter(array_map('trim', explode(';', $tables_sql)));
foreach ($statements as $sql) {
    if (!empty($sql) && stripos($sql, 'CREATE TABLE') !== false) {
        mysqli_query($conn, $sql);
    }
}
?>
