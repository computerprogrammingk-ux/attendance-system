<?php
/**
 * نظام حذف بصمة الوجه
 * 
 * هذا الملف يحذف بصمة الوجه المخزنة للموظف
 */

header('Content-Type: application/json');

// التحقق من طريقة الطلب
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode([
        'success' => false,
        'message' => 'طريقة الطلب غير صالحة'
    ]);
    exit;
}

// التحقق من تسجيل الدخول
if (!isset($_SESSION['employee_id'])) {
    echo json_encode([
        'success' => false,
        'message' => 'يجب تسجيل الدخول أولاً'
    ]);
    exit;
}

// التحقق من الدور
if ($_SESSION['role'] !== 'admin') {
    echo json_encode([
        'success' => false,
        'message' => 'لا تملك الصلاحيات الكافية'
    ]);
    exit;
}

require_once '../../config/database.php';
require_once '../../includes/functions.php';

// التحقق من وجود employee_id
if (!isset($_POST['employee_id'])) {
    echo json_encode([
        'success' => false,
        'message' => 'لم يتم تحديد الموظف'
    ]);
    exit;
}

$employee_id = $_POST['employee_id'];

// التحقق من وجود الموظف
$stmt = $pdo->prepare("SELECT * FROM employees WHERE id = ?");
$stmt->execute([$employee_id]);
$employee = $stmt->fetch();

if (!$employee) {
    echo json_encode([
        'success' => false,
        'message' => 'الموظف غير موجود'
    ]);
    exit;
}

// حذف بصمة الوجه
$stmt = $pdo->prepare("DELETE FROM face_embeddings WHERE employee_id = ?");
$stmt->execute([$employee_id]);

// تسجيل في السجلات
$stmt = $pdo->prepare("INSERT INTO audit_logs (user_id, action, table_name, record_id, ip_address, user_agent) VALUES (?, 'remove_face', 'face_embeddings', ?, ?, ?)");
$stmt->execute([$_SESSION['employee_id'], $employee_id, $_SERVER['REMOTE_ADDR'], $_SERVER['HTTP_USER_AGENT']]);

echo json_encode([
    'success' => true,
    'message' => 'تم حذف بصمة الوجه بنجاح',
    'employee_name' => $employee['name']
]);
