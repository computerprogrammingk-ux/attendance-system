<?php
/**
 * API لتسجيل الانصراف
 */

require_once '../../config/database.php';
require_once '../../includes/helpers.php';

header('Content-Type: application/json; charset=utf-8');

// التحقق من تسجيل الدخول
if (!isLoggedIn()) {
    http_response_code(401);
    echo json_encode(['success' => false, 'message' => 'يجب تسجيل الدخول أولاً']);
    exit;
}

// التحقق من أن المستخدم موظف
$user = getCurrentUser();
if ($user['role'] !== 'employee') {
    http_response_code(403);
    echo json_encode(['success' => false, 'message' => 'ليس لديك صلاحية لتسجيل الانصراف']);
    exit;
}

// الحصول على البيانات
$data = json_decode(file_get_contents('php://input'), true);
$time = $data['time'] ?? date('H:i');
$today = date('Y-m-d');

try {
    // البحث عن تسجيل الحضور لهذا اليوم
    $stmt = $pdo->prepare('SELECT * FROM attendance WHERE employee_id = ? AND date = ?');
    $stmt->execute([$user['id'], $today]);
    $attendance = $stmt->fetch();
    
    if (!$attendance) {
        http_response_code(400);
        echo json_encode([
            'success' => false,
            'message' => 'لم يتم تسجيل حضورك اليوم بعد'
        ]);
        exit;
    }
    
    if ($attendance['check_out_time']) {
        http_response_code(400);
        echo json_encode([
            'success' => false,
            'message' => 'تم تسجيل انصرافك بالفعل اليوم'
        ]);
        exit;
    }
    
    // تحديث وقت الانصراف
    $stmt = $pdo->prepare('UPDATE attendance SET check_out_time = ? WHERE id = ?');
    $stmt->execute([$time, $attendance['id']]);
    
    // تسجيل الإجراء
    logAction('تسجيل الانصراف', 'attendance', $attendance['id']);
    
    http_response_code(200);
    echo json_encode([
        'success' => true,
        'message' => 'تم تسجيل الانصراف بنجاح',
        'data' => [
            'time' => $time
        ]
    ]);
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'حدث خطأ في قاعدة البيانات: ' . $e->getMessage()
    ]);
}
?>
