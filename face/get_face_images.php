<?php
// get_face_images.php
require_once '../includes/functions.php';

header('Content-Type: application/json');

if (!is_logged_in()) {
    echo json_encode(['success' => false, 'message' => 'Not logged in']);
    exit();
}

$employee_id = intval($_GET['employee_id'] ?? 0);

if ($employee_id === 0) {
    echo json_encode(['success' => false, 'message' => 'Invalid employee ID']);
    exit();
}

// Verify that the user is requesting their own images only, unless they are an admin
if ($_SESSION['user_id'] != $employee_id && $_SESSION['role'] !== 'admin') {
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit();
}

// Fetch face images
$face_dir = dirname(__DIR__) . "/face_data/employee_{$employee_id}";
$images = [];

if (is_dir($face_dir)) {
    // Assuming images could be jpg or png as in previous examples
    $image_files = glob("$face_dir/*.{jpg,png}", GLOB_BRACE); 
    
    foreach ($image_files as $img_file) {
        // Create a URL for the image
        $filename = basename($img_file);
        $web_path = "/attendance_system/face_data/employee_{$employee_id}/{$filename}";
        $images[] = $web_path;
    }
}

if (count($images) >= 3) {
    echo json_encode([
        'success' => true,
        'images' => $images,
        'count' => count($images)
    ]);
} else {
    echo json_encode([
        'success' => false,
        'message' => 'At least 3 face images must be registered'
    ]);
}
?>
