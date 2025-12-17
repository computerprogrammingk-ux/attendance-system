<?php
require_once '../includes/functions.php';
header('Content-Type: application/json; charset=utf-8');

if (!is_logged_in()) {
    echo json_encode(['success' => false, 'message' => 'Not logged in']);
    exit;
}

$data = json_decode(file_get_contents('php://input'), true);
$employee_id = intval($data['employee_id'] ?? 0);

if ($employee_id === 0 || $_SESSION['user_id'] != $employee_id) {
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit;
}

date_default_timezone_set('Asia/Aden'); // Timezone remains the same

$conn  = connect_db();
$today = date('Y-m-d');
$now   = date('H:i:s');
$method = $data['method'] ?? 'face_recognition';

/* 🔍 Check today's record */
$stmt = $conn->prepare(
    "SELECT id, check_in_time, check_out_time 
     FROM attendance 
     WHERE employee_id = ? AND date = ?"
);
$stmt->bind_param("is", $employee_id, $today);
$stmt->execute();
$result = $stmt->get_result();
$record = $result->fetch_assoc();
$stmt->close();

/* 🟢 Case 1: No record found → Record check-in */
if (!$record) {

    $stmt = $conn->prepare(
        "INSERT INTO attendance 
        (employee_id, date, check_in_time, method, status)
        VALUES (?, ?, ?, ?, 'present')"
    );
    $stmt->bind_param("isss", $employee_id, $today, $now, $method);
    $stmt->execute();
    $stmt->close();

    echo json_encode([
        'success' => true,
        'type'    => 'checkin',
        'message' => '✅ Check-in recorded successfully',
        'time'    => $now
    ]);

}
/* 🟡 Case 2: Record exists without checkout → Record check-out */
elseif (empty($record['check_out_time'])) {

    $stmt = $conn->prepare(
        "UPDATE attendance 
         SET check_out_time = ?, updated_at = NOW()
         WHERE id = ?"
    );
    $stmt->bind_param("si", $now, $record['id']);
    $stmt->execute();
    $stmt->close();

    echo json_encode([
        'success' => true,
        'type'    => 'checkout',
        'message' => '🚪 Check-out recorded successfully',
        'time'    => $now
    ]);

}
/* 🔴 Case 3: Check-in and check-out already done */
else {

    echo json_encode([
        'success' => false,
        'type'    => 'done',
        'message' => 'ℹ️ You have already checked in and out for today'
    ]);
}

$conn->close();
exit;
