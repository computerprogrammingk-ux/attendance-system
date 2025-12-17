<?php
/**
 * نظام التحقق من بصمة الوجه للانصراف
 * 
 * هذا الملف يعالج الصور المرسلة من الكاميرا ويتحقق من هوية الموظف
 * ثم يسجل وقت الانصراف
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

// التحقق من وجود الصورة
if (!isset($_FILES['image']) || $_FILES['image']['error'] !== UPLOAD_ERR_OK) {
    echo json_encode([
        'success' => false,
        'message' => 'لم يتم استلام الصورة'
    ]);
    exit;
}

require_once '../../config/database.php';
require_once '../../includes/functions.php';

// التحقق من تسجيل الدخول
if (!isset($_SESSION['employee_id'])) {
    echo json_encode([
        'success' => false,
        'message' => 'يجب تسجيل الدخول أولاً'
    ]);
    exit;
}

$employee_id = $_SESSION['employee_id'];

// التحقق من وجود بصمة وجه للموظف
$stmt = $pdo->prepare("SELECT * FROM face_embeddings WHERE employee_id = ?");
$stmt->execute([$employee_id]);
$face_data = $stmt->fetch();

if (!$face_data) {
    echo json_encode([
        'success' => false,
        'message' => 'لم يتم تسجيل بصمة وجهك بعد'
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

// استخراج بصمة الوجه من الصورة المرسلة
$captured_embedding = extract_face_embedding($image_path);

if (!$captured_embedding) {
    echo json_encode([
        'success' => false,
        'message' => 'فشل استخراج بصمة الوجه من الصورة'
    ]);
    exit;
}

// استخراج بصمة الوجه المخزنة
$stored_embedding = json_decode($face_data['embedding_data'], true);

if (!$stored_embedding) {
    echo json_encode([
        'success' => false,
        'message' => 'فشل قراءة بصمة الوجه المخزنة'
    ]);
    exit;
}

// مقارنة البصمات
$similarity = compare_face_embeddings($captured_embedding, $stored_embedding);

// عتبة التحقق
$threshold = 0.6;

if ($similarity < $threshold) {
    // التحقق ناجح - تسجيل الانصراف
    $today = date('Y-m-d');
    $now_time = date('H:i:s');
    
    // التحقق من وجود تسجيل للحضور اليوم
    $stmt = $pdo->prepare("SELECT * FROM attendance WHERE employee_id = ? AND date = ?");
    $stmt->execute([$employee_id, $today]);
    $attendance_record = $stmt->fetch();
    
    if (!$attendance_record) {
        echo json_encode([
            'success' => false,
            'message' => 'لم يتم تسجيل حضورك اليوم'
        ]);
        exit;
    }
    
    if ($attendance_record['check_out_time']) {
        echo json_encode([
            'success' => false,
            'message' => 'تم تسجيل انصرافك بالفعل في ' . $attendance_record['check_out_time']
        ]);
        exit;
    }
    
    // تحديث وقت الانصراف
    $stmt = $pdo->prepare("UPDATE attendance SET check_out_time = ? WHERE id = ?");
    $stmt->execute([$now_time, $attendance_record['id']]);
    
    // حساب مدة العمل
    $check_in = new DateTime($attendance_record['check_in_time']);
    $check_out = new DateTime($now_time);
    $duration = $check_in->diff($check_out);
    $duration_hours = $duration->h + ($duration->i / 60);
    
    // تحديث حالة الحضور إذا كانت مدة العمل أقل من 8 ساعات
    if ($duration_hours < 8) {
        $stmt = $pdo->prepare("UPDATE attendance SET status = 'half_day' WHERE id = ?");
        $stmt->execute([$attendance_record['id']]);
    }
    
    // تسجيل في السجلات
    $stmt = $pdo->prepare("INSERT INTO audit_logs (user_id, action, table_name, record_id, ip_address, user_agent) VALUES (?, 'face_checkout', 'attendance', ?, ?, ?)");
    $stmt->execute([$employee_id, $attendance_record['id'], $_SERVER['REMOTE_ADDR'], $_SERVER['HTTP_USER_AGENT']]);
    
    echo json_encode([
        'success' => true,
        'message' => 'تم تسجيل انصرافك بنجاح في ' . $now_time,
        'duration' => $duration->format('%H ساعة و %I دقيقة'),
        'similarity' => $similarity,
        'threshold' => $threshold
    ]);
} else {
    // فشل التحقق
    echo json_encode([
        'success' => false,
        'message' => 'فشل التحقق من الهوية. البصمة غير متطابقة',
        'similarity' => $similarity,
        'threshold' => $threshold
    ]);
}

/**
 * استخراج بصمة الوجه من الصورة
 * 
 * ملاحظة: هذا الإجراء يتطلب مكتبة معالجة صور متقدمة
 * يمكن استخدام:
 * 1. مكتبات محلية مثل OpenCV مع Python
 * 2. خدمات API خارجية مثل Face++ أو Microsoft Azure Face API
 * 3. مكتبات PHP متخصصة
 * 
 * في هذا الإصدار، سنستخدم طريقة بسيطة للتمثيل
 */
function extract_face_embedding($image_path) {
    // في التطبيق الحقيقي، سيتم استخدام مكتبة متخصصة
    // مثل: face-api.js، OpenCV، أو خدمات API خارجية
    
    // للتجربة، سنقوم بإنشاء بصمة افتراضية
    // في التطبيق الحقيقي، يجب استبدال هذا بمعالجة فعلية
    
    $image = imagecreatefromjpeg($image_path);
    if (!$image) {
        return false;
    }
    
    // الحصول على أبعاد الصورة
    $width = imagesx($image);
    $height = imagesy($image);
    
    // إنشاء بصمة افتراضية (في التطبيق الحقيقي، سيتم استخدام خوارزمية متقدمة)
    $embedding = [];
    $step = max(1, intval($width / 128));
    
    for ($y = 0; $y < $height; $y += $step) {
        for ($x = 0; $x < $width; $x += $step) {
            $rgb = imagecolorat($image, $x, $y);
            $r = ($rgb >> 16) & 0xFF;
            $g = ($rgb >> 8) & 0xFF;
            $b = $rgb & 0xFF;
            $embedding[] = ($r + $g + $b) / 3; // متوسط اللون
        }
    }
    
    imagedestroy($image);
    
    return $embedding;
}

/**
 * مقارنة بصمتين للوجه
 * 
 * @param array $embedding1 البصمة الأولى
 * @param array $embedding2 البصمة الثانية
 * @return float المسافة بين البصمتين (أقل = أكثر تشابهاً)
 */
function compare_face_embeddings($embedding1, $embedding2) {
    // حساب المسافة الإقليدية (Euclidean Distance)
    $sum = 0;
    $length = min(count($embedding1), count($embedding2));
    
    for ($i = 0; $i < $length; $i++) {
        $diff = $embedding1[$i] - $embedding2[$i];
        $sum += $diff * $diff;
    }
    
    return sqrt($sum);
}
