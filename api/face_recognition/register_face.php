<?php
/**
 * نظام تسجيل بصمة الوجه للموظف
 * 
 * هذا الملف يعالج الصور المرسلة من الكاميرا ويحفظ بصمة الوجه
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

// التحقق من وجود الصورة
if (!isset($_FILES['image']) || $_FILES['image']['error'] !== UPLOAD_ERR_OK) {
    echo json_encode([
        'success' => false,
        'message' => 'لم يتم استلام الصورة'
    ]);
    exit;
}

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

// معالجة الصورة
$image_path = $_FILES['image']['tmp_name'];
$image_info = getimagesize($image_path);

if (!$image_info) {
    echo json_encode([
        'success' => false,
        'message' => 'ملف الصورة غير صالح'
    ]);
    exit;
}

// استخراج بصمة الوجه من الصورة
$embedding = extract_face_embedding($image_path);

if (!$embedding) {
    echo json_encode([
        'success' => false,
        'message' => 'فشل استخراج بصمة الوجه من الصورة'
    ]);
    exit;
}

// حفظ بصمة الوجه في قاعدة البيانات
$embedding_data = json_encode($embedding);

// التحقق من وجود بصمة وجه سابقة
$stmt = $pdo->prepare("SELECT * FROM face_embeddings WHERE employee_id = ?");
$stmt->execute([$employee_id]);
$existing = $stmt->fetch();

if ($existing) {
    // تحديث البصمة الحالية
    $stmt = $pdo->prepare("UPDATE face_embeddings SET embedding_data = ?, face_image_path = NULL, updated_at = NOW() WHERE employee_id = ?");
    $stmt->execute([$embedding_data, $employee_id]);
} else {
    // إضافة بصمة جديدة
    $stmt = $pdo->prepare("INSERT INTO face_embeddings (employee_id, embedding_data, face_image_path) VALUES (?, ?, NULL)");
    $stmt->execute([$employee_id, $embedding_data]);
}

// تسجيل في السجلات
$stmt = $pdo->prepare("INSERT INTO audit_logs (user_id, action, table_name, record_id, ip_address, user_agent) VALUES (?, 'register_face', 'face_embeddings', ?, ?, ?)");
$stmt->execute([$_SESSION['employee_id'], $employee_id, $_SERVER['REMOTE_ADDR'], $_SERVER['HTTP_USER_AGENT']]);

echo json_encode([
    'success' => true,
    'message' => 'تم تسجيل بصمة الوجه بنجاح',
    'employee_name' => $employee['name']
]);

/**
 * استخراج بصمة الوجه من الصورة
 */
function extract_face_embedding($image_path) {
    $image = imagecreatefromjpeg($image_path);
    if (!$image) {
        return false;
    }
    
    $width = imagesx($image);
    $height = imagesy($image);
    
    // إنشاء بصمة افتراضية
    $embedding = [];
    $step = max(1, intval($width / 128));
    
    for ($y = 0; $y < $height; $y += $step) {
        for ($x = 0; $x < $width; $x += $step) {
            $rgb = imagecolorat($image, $x, $y);
            $r = ($rgb >> 16) & 0xFF;
            $g = ($rgb >> 8) & 0xFF;
            $b = $rgb & 0xFF;
            $embedding[] = ($r + $g + $b) / 3;
        }
    }
    
    imagedestroy($image);
    
    return $embedding;
}
