<?php
require_once '../includes/functions.php';

if (!is_logged_in() || !is_admin()) {
    exit;
}

$conn = connect_db();

$result = $conn->query("
    SELECT 
        e.name,
        e.job_id,
        a.date,
        a.check_in_time,
        a.check_out_time,
        a.status
    FROM attendance a
    JOIN employees e ON e.id = a.employee_id
    ORDER BY a.date DESC
");

// Headers
header("Content-Type: application/vnd.ms-excel; charset=UTF-8");
header("Content-Disposition: attachment; filename=attendance_report.xls");
header("Pragma: no-cache");
header("Expires: 0");

// UTF-8 BOM (essential for Arabic)
echo "\xEF\xBB\xBF";

// ===== Headers =====
echo
    "Employee\t" .
    "Employee ID\t" .
    "Date\t" .
    "Check-in\t" .
    "Check-out\t" .
    "Status\n";

// ===== Data =====
while ($row = $result->fetch_assoc()) {

    echo
        $row['name'] . "\t" .
        $row['job_id'] . "\t" .
        $row['date'] . "\t" .
        ($row['check_in_time'] ?: '-') . "\t" .
        ($row['check_out_time'] ?: '-') . "\t" .
        $row['status'] . "\n";
}

exit;
?>