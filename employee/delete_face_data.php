<?php
// delete_face_data.php
require_once '../includes/functions.php';

header('Content-Type: application/json');

if (!is_logged_in()) {
    echo json_encode(['success' => false, 'message' => 'Not logged in']);
    exit();
}

$input = json_decode(file_get_contents('php://input'), true);
$employee_id = intval($input['employee_id'] ?? 0);

// Check that user is only deleting their own images
if ($_SESSION['user_id'] != $employee_id) {
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit();
}

// Delete image folder
$face_dir = dirname(__DIR__) . "/face_data/employee_{$employee_id}";
if (is_dir($face_dir)) {
    // Delete all files inside the folder
    $files = glob("$face_dir/*");
    foreach ($files as $file) {
        if (is_file($file)) {
            unlink($file);
        }
    }
    
    // Delete the folder itself
    rmdir($face_dir);
    
    // Update database
    $conn = connect_db();
    $stmt = $conn->prepare("UPDATE employees SET has_face_data = 0 WHERE id = ?");
    $stmt->bind_param("i", $employee_id);
    $stmt->execute();
    $stmt->close();
    close_db($conn);
    
    echo json_encode([
        'success' => true,
        'message' => 'Face images deleted successfully'
    ]);
} else {
    echo json_encode([
        'success' => false,
        'message' => 'No images to delete'
    ]);
}
?>