<?php
/**
 * Face Recognition Attendance Registration Page
 * 
 * This page allows employees to register attendance using camera and face recognition
 */

session_start();

// Check login
if (!isset($_SESSION['employee_id'])) {
    header('Location: ../login/');
    exit;
}

require_once '../config/database.php';
require_once '../includes/functions.php';

$employee_id = $_SESSION['employee_id'];

// Get employee data
$stmt = $pdo->prepare("SELECT * FROM employees WHERE id = ?");
$stmt->execute([$employee_id]);
$employee = $stmt->fetch();

// Check if employee has face data
$stmt = $pdo->prepare("SELECT * FROM face_embeddings WHERE employee_id = ?");
$stmt->execute([$employee_id]);
$face_data = $stmt->fetch();

if (!$face_data) {
    $error_message = "Your face data has not been registered yet. Please contact administration.";
}
?>

<!DOCTYPE html>
<html lang="en" dir="ltr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Attendance Registration - Face Recognition</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        .container-main {
            background: white;
            border-radius: 20px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
            padding: 40px;
            max-width: 600px;
            width: 100%;
        }

        .header {
            text-align: center;
            margin-bottom: 30px;
        }

        .header h1 {
            color: #333;
            font-weight: 700;
            margin-bottom: 10px;
            font-size: 28px;
        }

        .header p {
            color: #666;
            font-size: 14px;
        }

        .camera-container {
            position: relative;
            background: #000;
            border-radius: 15px;
            overflow: hidden;
            margin-bottom: 20px;
            aspect-ratio: 4/3;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        video {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        canvas {
            display: none;
        }

        .camera-overlay {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            border: 3px solid #667eea;
            border-radius: 15px;
            pointer-events: none;
        }

        .face-guide {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            width: 200px;
            height: 250px;
            border: 3px dashed #667eea;
            border-radius: 50%;
            opacity: 0.5;
            pointer-events: none;
        }

        .controls {
            display: flex;
            gap: 10px;
            margin-bottom: 20px;
            flex-wrap: wrap;
        }

        .btn-control {
            flex: 1;
            min-width: 120px;
            padding: 12px 20px;
            border: none;
            border-radius: 10px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            font-size: 14px;
        }

        .btn-capture {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
        }

        .btn-capture:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(102, 126, 234, 0.4);
        }

        .btn-capture:disabled {
            opacity: 0.5;
            cursor: not-allowed;
            transform: none;
        }

        .btn-secondary {
            background: #f0f0f0;
            color: #333;
        }

        .btn-secondary:hover {
            background: #e0e0e0;
        }

        .status-message {
            padding: 15px;
            border-radius: 10px;
            margin-bottom: 20px;
            display: none;
        }

        .status-message.success {
            background: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
            display: block;
        }

        .status-message.error {
            background: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
            display: block;
        }

        .status-message.info {
            background: #d1ecf1;
            color: #0c5460;
            border: 1px solid #bee5eb;
            display: block;
        }

        .status-message.warning {
            background: #fff3cd;
            color: #856404;
            border: 1px solid #ffeaa7;
            display: block;
        }

        .spinner {
            display: none;
            text-align: center;
            margin: 20px 0;
        }

        .spinner.active {
            display: block;
        }

        .employee-info {
            background: #f8f9fa;
            padding: 15px;
            border-radius: 10px;
            margin-bottom: 20px;
            text-align: center;
        }

        .employee-info p {
            margin: 5px 0;
            color: #666;
        }

        .employee-info strong {
            color: #333;
        }

        .time-display {
            font-size: 24px;
            font-weight: 700;
            color: #667eea;
            margin-top: 10px;
        }

        .progress-bar-container {
            margin-bottom: 20px;
        }

        .face-detection-indicator {
            position: absolute;
            bottom: 10px;
            right: 10px;
            background: rgba(0, 0, 0, 0.7);
            color: white;
            padding: 8px 12px;
            border-radius: 5px;
            font-size: 12px;
            display: none;
        }

        .face-detection-indicator.active {
            display: block;
            background: rgba(102, 126, 234, 0.9);
        }

        @media (max-width: 600px) {
            .container-main {
                padding: 20px;
            }

            .header h1 {
                font-size: 22px;
            }

            .btn-control {
                min-width: 100px;
                padding: 10px 15px;
                font-size: 13px;
            }
        }
    </style>
</head>
<body>
    <div class="container-main">
        <div class="header">
            <h1><i class="fas fa-face-smile"></i> Attendance Registration</h1>
            <p>Register attendance using face recognition</p>
        </div>

        <?php if (isset($error_message)): ?>
            <div class="status-message error">
                <i class="fas fa-exclamation-circle"></i> <?php echo $error_message; ?>
            </div>
        <?php else: ?>
            <div class="employee-info">
                <p>Welcome, <strong><?php echo htmlspecialchars($employee['name']); ?></strong></p>
                <p>Employee ID: <strong><?php echo htmlspecialchars($employee['job_id']); ?></strong></p>
                <div class="time-display" id="currentTime"></div>
            </div>

            <div class="status-message" id="statusMessage"></div>

            <div class="camera-container">
                <video id="videoStream" autoplay playsinline></video>
                <canvas id="captureCanvas"></canvas>
                <div class="camera-overlay"></div>
                <div class="face-guide"></div>
                <div class="face-detection-indicator" id="faceIndicator">
                    <i class="fas fa-circle"></i> Face Detected
                </div>
            </div>

            <div class="controls">
                <button class="btn-control btn-capture" id="captureBtn" onclick="captureImage()">
                    <i class="fas fa-camera"></i> Capture Image
                </button>
                <button class="btn-control btn-secondary" id="switchCameraBtn" onclick="switchCamera()">
                    <i class="fas fa-sync"></i> Switch Camera
                </button>
            </div>

            <div class="spinner" id="processingSpinner">
                <div class="spinner-border text-primary" role="status">
                    <span class="visually-hidden">Processing...</span>
                </div>
                <p class="mt-2">Processing image...</p>
            </div>

            <div class="progress-bar-container" id="progressContainer" style="display: none;">
                <div class="progress">
                    <div class="progress-bar bg-success" id="progressBar" role="progressbar" style="width: 0%"></div>
                </div>
            </div>

            <div style="text-align: center; margin-top: 20px;">
                <a href="dashboard.php" class="btn btn-outline-secondary">
                    <i class="fas fa-arrow-right"></i> Back to Dashboard
                </a>
            </div>
        <?php endif; ?>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Global variables
        let videoStream = null;
        let currentCamera = 'user'; // 'user' for front camera, 'environment' for back
        let isProcessing = false;

        // Update current time
        function updateTime() {
            const now = new Date();
            const timeString = now.toLocaleTimeString('en-US', {
                hour: '2-digit',
                minute: '2-digit',
                second: '2-digit'
            });
            document.getElementById('currentTime').textContent = timeString;
        }

        // Initialize camera
        async function initCamera() {
            try {
                const constraints = {
                    video: {
                        facingMode: currentCamera,
                        width: { ideal: 1280 },
                        height: { ideal: 720 }
                    },
                    audio: false
                };

                videoStream = await navigator.mediaDevices.getUserMedia(constraints);
                document.getElementById('videoStream').srcObject = videoStream;
                showStatus('Camera activated successfully', 'success');
            } catch (error) {
                console.error('Camera access error:', error);
                showStatus('System cannot access camera. Please allow camera access.', 'error');
            }
        }

        // Capture image
        function captureImage() {
            if (isProcessing) return;

            const video = document.getElementById('videoStream');
            const canvas = document.getElementById('captureCanvas');
            const ctx = canvas.getContext('2d');

            // Set canvas size
            canvas.width = video.videoWidth;
            canvas.height = video.videoHeight;

            // Draw video on canvas
            ctx.drawImage(video, 0, 0, canvas.width, canvas.height);

            // Convert image to blob
            canvas.toBlob(blob => {
                sendImageToServer(blob);
            }, 'image/jpeg', 0.9);
        }

        // Send image to server
        function sendImageToServer(blob) {
            isProcessing = true;
            document.getElementById('captureBtn').disabled = true;
            document.getElementById('processingSpinner').classList.add('active');
            showStatus('Processing image...', 'info');

            const formData = new FormData();
            formData.append('image', blob, 'face_capture.jpg');

            fetch('../api/face_recognition/verify.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                document.getElementById('processingSpinner').classList.remove('active');
                document.getElementById('captureBtn').disabled = false;
                isProcessing = false;

                if (data.success) {
                    showStatus('Attendance registered successfully! ' + data.message, 'success');
                    // Redirect after 2 seconds
                    setTimeout(() => {
                        window.location.href = 'dashboard.php';
                    }, 2000);
                } else {
                    showStatus('Verification failed: ' + data.message, 'error');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                document.getElementById('processingSpinner').classList.remove('active');
                document.getElementById('captureBtn').disabled = false;
                isProcessing = false;
                showStatus('An error occurred while processing the image. Please try again.', 'error');
            });
        }

        // Switch camera
        async function switchCamera() {
            if (videoStream) {
                videoStream.getTracks().forEach(track => track.stop());
            }

            currentCamera = currentCamera === 'user' ? 'environment' : 'user';
            await initCamera();
        }

        // Show status messages
        function showStatus(message, type) {
            const statusElement = document.getElementById('statusMessage');
            statusElement.textContent = message;
            statusElement.className = `status-message ${type}`;
        }

        // Real-time face detection (optional)
        function detectFaceInRealtime() {
            // This requires a library like face-api.js or ml5.js
            // Will be implemented in advanced version
        }

        // Page initialization
        document.addEventListener('DOMContentLoaded', () => {
            initCamera();
            updateTime();
            setInterval(updateTime, 1000);
        });

        // Stop camera when leaving
        window.addEventListener('beforeunload', () => {
            if (videoStream) {
                videoStream.getTracks().forEach(track => track.stop());
            }
        });
    </script>
</body>
</html>