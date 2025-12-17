<?php
// /attendance_system/employee/save_face_data.php
session_start();

require_once '../includes/functions.php';

// Check if logged in
if (!is_logged_in()) {
    http_response_code(401);
    echo json_encode(['success' => false, 'message' => 'Not logged in']);
    exit();
}

// Check if request is POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Method not allowed']);
    exit();
}

// Get sent data
$input = json_decode(file_get_contents('php://input'), true);

if (json_last_error() !== JSON_ERROR_NONE) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Invalid JSON data']);
    exit();
}

$employee_id = intval($input['employee_id'] ?? 0);
$images = $input['images'] ?? [];

// Check that user is only saving their own images
if ($_SESSION['user_id'] != $employee_id) {
    http_response_code(403);
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit();
}

// Check for exactly 3 images
if (!is_array($images) || count($images) !== 3) {
    echo json_encode(['success' => false, 'message' => 'Must capture 3 images']);
    exit();
}

// Create folder for face images
$face_dir = dirname(__DIR__) . "/face_data/employee_{$employee_id}";

// Delete old folder if it exists
if (is_dir($face_dir)) {
    $files = glob($face_dir . '/*');
    foreach ($files as $file) {
        if (is_file($file)) {
            unlink($file);
        }
    }
    rmdir($face_dir);
}

// Create new folder
if (!mkdir($face_dir, 0777, true)) {
    echo json_encode(['success' => false, 'message' => 'Failed to create image folder']);
    exit();
}

// Save new images
$saved_count = 0;
foreach ($images as $index => $imageData) {
    $image_index = $index + 1;
    $image_path = $face_dir . "/face_{$image_index}.jpg";
    
    // Remove base64 prefix if exists
    if (strpos($imageData, 'base64,') !== false) {
        $parts = explode(',', $imageData);
        $imageData = $parts[1];
    }
    
    // Decode base64
    $image_binary = base64_decode($imageData, true);
    
    if ($image_binary === false) {
        continue; // Skip this image
    }
    
    // Save image
    if (file_put_contents($image_path, $image_binary) !== false) {
        $saved_count++;
    }
}

if ($saved_count === 3) {
    // Update database
    $conn = connect_db();
    $stmt = $conn->prepare("UPDATE employees SET has_face_data = 1, face_updated = NOW() WHERE id = ?");
    $stmt->bind_param("i", $employee_id);
    $stmt->execute();
    $stmt->close();
    close_db($conn);
    
    echo json_encode([
        'success' => true,
        'message' => 'Face fingerprint registered successfully',
        'saved_count' => $saved_count
    ]);
} else {
    // Delete what was saved
    $files = glob($face_dir . '/*');
    foreach ($files as $file) {
        if (is_file($file)) {
            unlink($file);
        }
    }
    
    echo json_encode([
        'success' => false,
        'message' => 'Saved ' . $saved_count . ' out of 3 images. Please try again'
    ]);
}
?>