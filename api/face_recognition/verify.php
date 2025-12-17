<?php
/**
 * نظام التحقق من بصمة الوجه للحضور
 * 
 * هذا الملف يعالج الصور المرسلة من الكاميرا ويتحقق من هوية الموظف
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

// عتبة التحقق (يمكن تعديلها)
$threshold = 0.6;

if ($similarity < $threshold) {
    // التحقق ناجح - تسجيل الحضور
    $today = date('Y-m-d');
    $now_time = date('H:i:s');
    
    // التحقق من وجود تسجيل للحضور اليوم
    $stmt = $pdo->prepare("SELECT * FROM attendance WHERE employee_id = ? AND date = ?");
    $stmt->execute([$employee_id, $today]);
    $attendance_record = $stmt->fetch();
    
    if ($attendance_record) {
        // تم تسجيل الحضور بالفعل
        echo json_encode([
            'success' => false,
            'message' => 'تم تسجيل حضورك بالفعل اليوم في ' . $attendance_record['check_in_time']
        ]);
        exit;
    }
    
    // تسجيل الحضور
    $stmt = $pdo->prepare("INSERT INTO attendance (employee_id, date, check_in_time, status) VALUES (?, ?, ?, 'present')");
    $stmt->execute([$employee_id, $today, $now_time]);
    
    // تسجيل في السجلات
    $stmt = $pdo->prepare("INSERT INTO audit_logs (user_id, action, table_name, record_id, ip_address, user_agent) VALUES (?, 'face_checkin', 'attendance', ?, ?, ?)");
    $stmt->execute([$employee_id, $pdo->lastInsertId(), $_SERVER['REMOTE_ADDR'], $_SERVER['HTTP_USER_AGENT']]);
    
    echo json_encode([
        'success' => true,
        'message' => 'تم تسجيل حضورك بنجاح في ' . $now_time,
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
    
    // مثال: استخدام OpenCV مع Python (عبر exec)
    // $command = "python3 extract_face.py '$image_path'";
    // $output = shell_exec($command);
    // return json_decode($output, true);
    
    // للتجربة، سنستخدم طريقة بسيطة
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

/**
 * استخراج بصمة الوجه باستخدام OpenCV (Python)
 * 
 * مثال على استخدام OpenCV مع Python
 */
function extract_face_embedding_opencv($image_path) {
    // إنشاء سكريبت Python مؤقت
    $python_script = """
import cv2
import numpy as np
import json

# قراءة الصورة
img = cv2.imread('$image_path')

# تحويل إلى RGB
img_rgb = cv2.cvtColor(img, cv2.COLOR_BGR2RGB)

# استخدام مكتبة face_recognition (يجب تثبيتها)
import face_recognition

# اكتشاف الوجوه
face_locations = face_recognition.face_locations(img_rgb)

if len(face_locations) == 0:
    print(json.dumps({'error': 'لم يتم العثور على وجوه'}))
    exit(1)

# استخراج البصمات
face_encodings = face_recognition.face_encodings(img_rgb, face_locations)

# إرجاع البصمة الأولى
embedding = face_encodings[0].tolist()
print(json.dumps({'embedding': embedding}))
""";
    
    $temp_file = tempnam(sys_get_temp_dir(), 'face_');
    file_put_contents($temp_file, $python_script);
    
    $command = "python3 " . $temp_file;
    $output = shell_exec($command);
    
    unlink($temp_file);
    
    $result = json_decode($output, true);
    
    if (isset($result['error'])) {
        return false;
    }
    
    return $result['embedding'];
}
