<?php
/**
 * API لتسجيل الحضور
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
    echo json_encode(['success' => false, 'message' => 'ليس لديك صلاحية لتسجيل الحضور']);
    exit;
}

// الحصول على البيانات
$data = json_decode(file_get_contents('php://input'), true);
$time = $data['time'] ?? date('H:i');
$today = date('Y-m-d');

try {
    // التحقق من وجود تسجيل حضور لهذا اليوم
    $stmt = $pdo->prepare('SELECT * FROM attendance WHERE employee_id = ? AND date = ?');
    $stmt->execute([$user['id'], $today]);
    $attendance = $stmt->fetch();
    
    if ($attendance) {
        // تحديث وقت الحضور
        $stmt = $pdo->prepare('UPDATE attendance SET check_in_time = ? WHERE id = ?');
        $stmt->execute([$time, $attendance['id']]);
        
        // تحديد حالة الحضور
        $status = 'present';
        if (strtotime($time) > strtotime(WORK_START_TIME)) {
            $status = 'late';
        }
        
        $stmt = $pdo->prepare('UPDATE attendance SET status = ? WHERE id = ?');
        $stmt->execute([$status, $attendance['id']]);
        
        // تسجيل الإجراء
        logAction('تحديث وقت الحضور', 'attendance', $attendance['id']);
        
        http_response_code(200);
        echo json_encode([
            'success' => true,
            'message' => 'تم تحديث وقت الحضور بنجاح',
            'data' => [
                'time' => $time,
                'status' => $status
            ]
        ]);
    } else {
        // إنشاء تسجيل حضور جديد
        $status = 'present';
        if (strtotime($time) > strtotime(WORK_START_TIME)) {
            $status = 'late';
        }
        
        $stmt = $pdo->prepare('
            INSERT INTO attendance (employee_id, date, check_in_time, status)
            VALUES (?, ?, ?, ?)
        ');
        $stmt->execute([$user['id'], $today, $time, $status]);
        
        // تسجيل الإجراء
        logAction('تسجيل الحضور', 'attendance', $pdo->lastInsertId());
        
        http_response_code(201);
        echo json_encode([
            'success' => true,
            'message' => 'تم تسجيل الحضور بنجاح',
            'data' => [
                'time' => $time,
                'status' => $status
            ]
        ]);
    }
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'حدث خطأ في قاعدة البيانات: ' . $e->getMessage()
    ]);
}
?>
