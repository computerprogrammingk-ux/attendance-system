<?php
/**
 * Face Embeddings Management Page
 * 
 * Allows administrators to manage employee face embeddings
 */

session_start();

// Check login and role
if (!isset($_SESSION['employee_id']) || $_SESSION['role'] !== 'admin') {
    header('Location: ../login/');
    exit;
}

require_once '../config/database.php';
require_once '../includes/functions.php';

// Get all employees
$stmt = $pdo->prepare("SELECT * FROM employees ORDER BY name");
$stmt->execute();
$employees = $stmt->fetchAll();

// Get statistics
$stmt = $pdo->query("SELECT COUNT(*) as total FROM face_embeddings");
$total_embeddings = $stmt->fetch()['total'];

$stmt = $pdo->query("SELECT COUNT(*) as total FROM employees");
$total_employees = $stmt->fetch()['total'];

$registration_rate = $total_employees > 0 ? round(($total_embeddings / $total_employees) * 100, 1) : 0;
?>

<!DOCTYPE html>
<html lang="en" dir="ltr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Face Embeddings Management</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="../assets/css/style.css">
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f8f9fa;
        }

        .sidebar {
            background: #343a40;
            min-height: 100vh;
        }

        .sidebar .nav-link {
            color: #adb5bd;
            padding: 12px 20px;
            border-radius: 5px;
            margin-bottom: 5px;
        }

        .sidebar .nav-link:hover, .sidebar .nav-link.active {
            background: #495057;
            color: white;
        }

        .sidebar .nav-link i {
            margin-left: 10px;
        }

        .content {
            padding: 20px;
        }

        .header {
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
            margin-bottom: 20px;
        }

        .header h1 {
            color: #333;
            font-weight: 700;
            font-size: 24px;
        }

        .header p {
            color: #666;
            font-size: 14px;
        }

        .stats-card {
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
            text-align: center;
            margin-bottom: 20px;
        }

        .stats-card .icon {
            font-size: 36px;
            color: #667eea;
            margin-bottom: 10px;
        }

        .stats-card .number {
            font-size: 32px;
            font-weight: 700;
            color: #333;
        }

        .stats-card .label {
            font-size: 14px;
            color: #666;
        }

        .employee-card {
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
            margin-bottom: 15px;
            border-left: 4px solid;
        }

        .employee-card.registered {
            border-left-color: #28a745;
        }

        .employee-card.not-registered {
            border-left-color: #dc3545;
        }

        .employee-card .employee-name {
            font-size: 18px;
            font-weight: 600;
            color: #333;
        }

        .employee-card .employee-info {
            font-size: 14px;
            color: #666;
            margin-top: 5px;
        }

        .employee-card .status-badge {
            padding: 5px 12px;
            border-radius: 15px;
            font-size: 12px;
            font-weight: 600;
        }

        .employee-card .status-badge.registered {
            background: #d4edda;
            color: #155724;
        }

        .employee-card .status-badge.not-registered {
            background: #f8d7da;
            color: #721c24;
        }

        .btn-register {
            background: #667eea;
            color: white;
            border: none;
            border-radius: 5px;
            padding: 8px 15px;
            font-weight: 600;
            cursor: pointer;
        }

        .btn-register:hover {
            background: #5a6fd8;
        }

        .btn-view {
            background: #17a2b8;
            color: white;
            border: none;
            border-radius: 5px;
            padding: 8px 15px;
            font-weight: 600;
            cursor: pointer;
        }

        .btn-view:hover {
            background: #138496;
        }

        .btn-remove {
            background: #dc3545;
            color: white;
            border: none;
            border-radius: 5px;
            padding: 8px 15px;
            font-weight: 600;
            cursor: pointer;
        }

        .btn-remove:hover {
            background: #c82333;
        }

        .modal-content {
            border-radius: 10px;
        }

        .modal-header {
            background: #667eea;
            color: white;
            border-radius: 10px 10px 0 0;
        }

        .modal-body {
            padding: 30px;
        }

        .camera-container {
            position: relative;
            background: #000;
            border-radius: 10px;
            overflow: hidden;
            margin-bottom: 20px;
            aspect-ratio: 4/3;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .camera-container video {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .camera-container canvas {
            display: none;
        }

        .btn-capture {
            background: #667eea;
            color: white;
            border: none;
            border-radius: 5px;
            padding: 12px 25px;
            font-weight: 600;
            cursor: pointer;
            font-size: 16px;
        }

        .btn-capture:hover {
            background: #5a6fd8;
        }

        .btn-capture:disabled {
            opacity: 0.5;
            cursor: not-allowed;
        }

        .progress-bar-container {
            margin-top: 20px;
        }

        .progress {
            height: 20px;
            border-radius: 10px;
        }

        .progress-bar {
            border-radius: 10px;
            transition: width 0.3s;
        }

        .spinner {
            text-align: center;
            margin: 20px 0;
            display: none;
        }

        .spinner.active {
            display: block;
        }
    </style>
</head>
<body>
    <div class="container-fluid">
        <div class="row">
            <!-- Sidebar -->
            <div class="col-md-2 sidebar">
                <div class="p-4">
                    <h4 class="text-white mb-4">Dashboard</h4>
                    <div class="nav flex-column">
                        <a href="dashboard.php" class="nav-link">
                            <i class="fas fa-tachometer-alt"></i> Dashboard
                        </a>
                        <a href="employees.php" class="nav-link">
                            <i class="fas fa-users"></i> Employees Management
                        </a>
                        <a href="attendance.php" class="nav-link">
                            <i class="fas fa-calendar-check"></i> Attendance Records
                        </a>
                        <a href="departments.php" class="nav-link">
                            <i class="fas fa-building"></i> Departments Management
                        </a>
                        <a href="leaves.php" class="nav-link">
                            <i class="fas fa-plane"></i> Leave Requests
                        </a>
                        <a href="manage_face_embeddings.php" class="nav-link active">
                            <i class="fas fa-face-smile"></i> Face Embeddings Management
                        </a>
                        <a href="reports/index.php" class="nav-link">
                            <i class="fas fa-chart-bar"></i> Reports
                        </a>
                    </div>
                </div>
            </div>

            <!-- Content -->
            <div class="col-md-10 content">
                <!-- Header -->
                <div class="header">
                    <h1><i class="fas fa-face-smile"></i> Face Embeddings Management</h1>
                    <p>Manage employee face embeddings for attendance registration</p>
                </div>

                <!-- Stats -->
                <div class="row">
                    <div class="col-md-4">
                        <div class="stats-card">
                            <div class="icon">
                                <i class="fas fa-users"></i>
                            </div>
                            <div class="number"><?php echo $total_employees; ?></div>
                            <div class="label">Total Employees</div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="stats-card">
                            <div class="icon">
                                <i class="fas fa-face-smile"></i>
                            </div>
                            <div class="number"><?php echo $total_embeddings; ?></div>
                            <div class="label">Registered Faces</div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="stats-card">
                            <div class="icon">
                                <i class="fas fa-percentage"></i>
                            </div>
                            <div class="number"><?php echo $registration_rate; ?>%</div>
                            <div class="label">Registration Rate</div>
                        </div>
                    </div>
                </div>

                <!-- Employees List -->
                <div class="row">
                    <div class="col-12">
                        <h3><i class="fas fa-list"></i> Employees List</h3>
                        <div class="row">
                            <?php foreach ($employees as $employee): ?>
                                <?php
                                // Check if face embedding exists
                                $stmt = $pdo->prepare("SELECT * FROM face_embeddings WHERE employee_id = ?");
                                $stmt->execute([$employee['id']]);
                                $has_face = $stmt->fetch();
                                ?>
                                <div class="col-md-6 mb-3">
                                    <div class="employee-card <?php echo $has_face ? 'registered' : 'not-registered'; ?>">
                                        <div class="d-flex justify-content-between align-items-center">
                                            <div>
                                                <div class="employee-name"><?php echo htmlspecialchars($employee['name']); ?></div>
                                                <div class="employee-info">
                                                    Employee ID: <?php echo htmlspecialchars($employee['job_id']); ?>
                                                </div>
                                                <div class="employee-info">
                                                    Email: <?php echo htmlspecialchars($employee['email']); ?>
                                                </div>
                                                <div class="employee-info">
                                                    Role: <?php echo $employee['role'] === 'admin' ? 'Admin' : ($employee['role'] === 'manager' ? 'Manager' : 'Employee'); ?>
                                                </div>
                                            </div>
                                            <div class="text-end">
                                                <span class="status-badge <?php echo $has_face ? 'registered' : 'not-registered'; ?>">
                                                    <?php echo $has_face ? 'Registered' : 'Not Registered'; ?>
                                                </span>
                                                <div class="mt-2">
                                                    <?php if ($has_face): ?>
                                                        <button class="btn-view" onclick="viewFace(<?php echo $employee['id']; ?>, '<?php echo addslashes($employee['name']); ?>')">
                                                            <i class="fas fa-eye"></i> View
                                                        </button>
                                                        <button class="btn-remove" onclick="removeFace(<?php echo $employee['id']; ?>, '<?php echo addslashes($employee['name']); ?>')">
                                                            <i class="fas fa-trash"></i> Delete
                                                        </button>
                                                    <?php else: ?>
                                                        <button class="btn-register" onclick="registerFace(<?php echo $employee['id']; ?>, '<?php echo addslashes($employee['name']); ?>')">
                                                            <i class="fas fa-camera"></i> Register
                                                        </button>
                                                    <?php endif; ?>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal for Registering Face -->
    <div class="modal fade" id="faceModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="modalTitle">Face Registration</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6">
                            <h6>Employee: <span id="modalEmployeeName"></span></h6>
                            <div class="camera-container">
                                <video id="modalVideo" autoplay playsinline></video>
                                <canvas id="modalCanvas"></canvas>
                            </div>
                            <button class="btn-capture" id="captureBtn" onclick="captureFace()">
                                <i class="fas fa-camera"></i> Capture Image
                            </button>
                        </div>
                        <div class="col-md-6">
                            <h6>Instructions:</h6>
                            <ul>
                                <li>Ensure sufficient lighting</li>
                                <li>Look directly at the camera</li>
                                <li>Make sure your face is clearly visible</li>
                                <li>Capture a clear image</li>
                            </ul>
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
                            <div id="modalStatus" style="margin-top: 20px;"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        let modalEmployeeId = null;
        let videoStream = null;

        // Initialize camera
        async function initCamera() {
            try {
                const constraints = {
                    video: {
                        facingMode: 'user',
                        width: { ideal: 1280 },
                        height: { ideal: 720 }
                    },
                    audio: false
                };

                videoStream = await navigator.mediaDevices.getUserMedia(constraints);
                document.getElementById('modalVideo').srcObject = videoStream;
            } catch (error) {
                console.error('Camera access error:', error);
                showStatus('System cannot access camera', 'error');
            }
        }

        // Show face registration window
        function registerFace(employeeId, employeeName) {
            modalEmployeeId = employeeId;
            document.getElementById('modalEmployeeName').textContent = employeeName;
            document.getElementById('modalTitle').textContent = 'Face Registration - ' + employeeName;
            
            const modal = new bootstrap.Modal(document.getElementById('faceModal'));
            modal.show();
            
            setTimeout(initCamera, 500);
        }

        // Show face view window
        function viewFace(employeeId, employeeName) {
            // Will be implemented in advanced version
            alert('View face embedding for ' + employeeName);
        }

        // Delete face embedding
        function removeFace(employeeId, employeeName) {
            if (confirm('Are you sure you want to delete the face embedding for ' + employeeName + '?')) {
                fetch('api/face_recognition/remove_face.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ employee_id: employeeId })
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        alert('Face embedding deleted successfully');
                        location.reload();
                    } else {
                        alert('Failed to delete face embedding: ' + data.message);
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('An error occurred while deleting face embedding');
                });
            }
        }

        // Capture image
        function captureFace() {
            const video = document.getElementById('modalVideo');
            const canvas = document.getElementById('modalCanvas');
            const ctx = canvas.getContext('2d');

            canvas.width = video.videoWidth;
            canvas.height = video.videoHeight;

            ctx.drawImage(video, 0, 0, canvas.width, canvas.height);

            canvas.toBlob(blob => {
                sendFaceToServer(blob);
            }, 'image/jpeg', 0.9);
        }

        // Send image to server
        function sendFaceToServer(blob) {
            document.getElementById('captureBtn').disabled = true;
            document.getElementById('processingSpinner').classList.add('active');
            showStatus('Processing image...', 'info');

            const formData = new FormData();
            formData.append('image', blob, 'face_registration.jpg');
            formData.append('employee_id', modalEmployeeId);

            fetch('api/face_recognition/register_face.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                document.getElementById('processingSpinner').classList.remove('active');
                document.getElementById('captureBtn').disabled = false;

                if (data.success) {
                    showStatus('Face embedding registered successfully!', 'success');
                    setTimeout(() => {
                        const modal = bootstrap.Modal.getInstance(document.getElementById('faceModal'));
                        modal.hide();
                        location.reload();
                    }, 1500);
                } else {
                    showStatus('Face registration failed: ' + data.message, 'error');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                document.getElementById('processingSpinner').classList.remove('active');
                document.getElementById('captureBtn').disabled = false;
                showStatus('An error occurred while processing the image', 'error');
            });
        }

        // Show messages
        function showStatus(message, type) {
            const statusElement = document.getElementById('modalStatus');
            statusElement.innerHTML = '<div class="alert alert-' + (type === 'error' ? 'danger' : 'success') + '" role="alert">' + message + '</div>';
        }

        // Stop camera when modal is closed
        document.getElementById('faceModal').addEventListener('hidden.bs.modal', () => {
            if (videoStream) {
                videoStream.getTracks().forEach(track => track.stop());
            }
        });
    </script>
</body>
</html>