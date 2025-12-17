<?php
// Receive JSON
$data = json_decode(file_get_contents("php://input"), true);

if (!isset($data['employee_id'], $data['image'], $data['index'])) {
    http_response_code(400 );
    echo "Missing data";
    exit;
}

$employee_id = intval($data['employee_id']);
$image = $data['image'];
$index = intval($data['index']);

// Save directory
$baseDir = __DIR__ . "/face_data/$employee_id";

if (!is_dir($baseDir)) {
    mkdir($baseDir, 0777, true);
}

// Remove base64 header
$image = str_replace('data:image/png;base64,', '', $image);
$image = str_replace(' ', '+', $image);

$imageData = base64_decode($image);

if ($imageData === false) {
    echo "Base64 decoding failed";
    exit;
}

// File name
$filePath = "$baseDir/face_$index.png";

// Save the image
if (file_put_contents($filePath, $imageData)) {
    echo "Image $index saved successfully";
} else {
    echo "Failed to save image";
}
