<?php
/**
 * Face Recognition Attendance Registration Page
 */

require_once '../includes/functions.php';

// Check login
if (!is_logged_in()) {
    redirect('../login/');
}

$user = current_user();
$employee_id = $user['id'];

$page_title = "Face Attendance Registration";
include '../includes/header.php';

// Check if employee has registered face images
$face_dir = dirname(__DIR__) . "/face_data/employee_{$employee_id}";
$has_face_images = false;

if (is_dir($face_dir)) {
    $image_files = glob("$face_dir/*.jpg");
    if (count($image_files) >= 3) {
        $has_face_images = true;
    }
}
?>

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow">
                <div class="card-header">
                    <h4 class="mb-0">
                        <i class="fas fa-clock me-2"></i>Face Attendance Registration
                    </h4>
                </div>
                <div class="card-body text-center">
                    
                    <!-- Face images availability status -->
                    <?php if (!$has_face_images): ?>
                        <div class="alert alert-danger">
                            <i class="fas fa-exclamation-triangle me-2"></i>
                            <strong>Warning:</strong> Face data has not been registered yet.
                            <br>Please register 3 face images through your profile page first.
                            <div class="mt-3">
                                <a href="../employee/profile.php" class="btn btn-warning">
                                    <i class="fas fa-user-cog me-2"></i>Register Face Data
                                </a>
                            </div>
                        </div>
                    <?php else: ?>
                        <div class="alert alert-success">
                            <i class="fas fa-check-circle me-2"></i>
                            <strong>Ready for Registration:</strong> Registered face images found
                        </div>
                    <?php endif; ?>
                    
                    <div class="mb-4">
                        <h5 class="text-info">
                            <i class="fas fa-user me-2"></i>
                            <?php echo htmlspecialchars($user['name']); ?>
                            <small class="text-muted">(ID: <?php echo $user['job_id']; ?>)</small>
                        </h5>
                        <p class="text-muted">Please look directly at the camera</p>
                    </div>
                    
                    <!-- Camera area -->
                    <div class="camera-container mb-4">
                        <video id="video" width="450" height="350" autoplay muted playsinline 
                               class="border rounded shadow" style="background: #000;"></video>
                        <canvas id="canvas" width="450" height="350" style="display:none;"></canvas>
                        
                        <!-- Camera status message -->
                        <div id="camera-status" class="mt-2">
                            <small class="text-muted">
                                <i class="fas fa-circle text-danger me-1"></i>Starting camera...
                            </small>
                        </div>
                    </div>
                    
                    <!-- Attendance info -->
                    <div id="attendance-info" class="alert alert-info" style="display: none;">
                        <i class="fas fa-spinner fa-spin me-2"></i>
                        <span id="attendance-message">Recognizing face...</span>
                    </div>
                    
                    <!-- Detected face preview -->
                    <div id="face-preview" class="card mb-4" style="display: none;">
                        <div class="card-header bg-light">
                            <h6 class="mb-0"><i class="fas fa-eye me-2"></i>Detected Face</h6>
                        </div>
                        <div class="card-body text-center">
                            <img id="detected-face" class="img-thumbnail" style="width: 150px; height: 150px; object-fit: cover;">
                            <div class="mt-2">
                                <span id="match-confidence" class="badge bg-info">0%</span>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Control buttons -->
                    <div class="d-flex justify-content-center gap-3">
                        <button id="startBtn" class="btn btn-primary btn-lg" 
                                <?php echo !$has_face_images ? 'disabled' : ''; ?>>
                            <i class="fas fa-play me-2"></i>Start Recognition
                        </button>
                        
                        <button id="stopBtn" class="btn btn-secondary btn-lg" style="display: none;">
                            <i class="fas fa-stop me-2"></i>Stop
                        </button>
                        
                        <button id="testBtn" class="btn btn-outline-info">
                            <i class="fas fa-video me-2"></i>Test Camera
                        </button>
                    </div>
                    
                    <!-- System status -->
                    <div class="mt-4">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="card border-success mb-3">
                                    <div class="card-body text-center py-2">
                                        <i class="fas fa-camera fa-lg text-success me-2"></i>
                                        <small>Camera: <span id="camera-status-text">✅ Working</span></small>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="card border-info mb-3">
                                    <div class="card-body text-center py-2">
                                        <i class="fas fa-brain fa-lg text-info me-2"></i>
                                        <small>Models: <span id="model-status-text">⚪ Loading</span></small>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                </div>
            </div>
        </div>
    </div>
</div>

<!-- FaceAPI -->
<script src="/attendance_system/face/face-api.min.js"></script>

<script>
// ========== Variables ==========
const video = document.getElementById('video');
const canvas = document.getElementById('canvas');
const startBtn = document.getElementById('startBtn');
const stopBtn = document.getElementById('stopBtn');
const testBtn = document.getElementById('testBtn');
const cameraStatusText = document.getElementById('camera-status-text');
const modelStatusText = document.getElementById('model-status-text');
const attendanceInfo = document.getElementById('attendance-info');
const attendanceMessage = document.getElementById('attendance-message');
const facePreview = document.getElementById('face-preview');
const detectedFace = document.getElementById('detected-face');
const matchConfidence = document.getElementById('match-confidence');

let isRecognitionActive = false;
let recognitionInterval = null;
let modelsLoaded = false;
let faceMatcher = null;
let isProcessing = false;
let employeeId = <?php echo $employee_id; ?>;

// ========== Load Face Models ==========
async function loadFaceModels() {
    try {
        console.log('Loading FaceAPI models...');
        modelStatusText.innerHTML = '🔄 Loading...';
        modelStatusText.className = 'text-warning';
        
        // Try loading from multiple paths
        const modelPaths = [
            '/attendance_system/face/models',
            './models',
            '/models'
        ];
        
        let loadedSuccessfully = false;
        
        for (const path of modelPaths) {
            try {
                await faceapi.nets.tinyFaceDetector.loadFromUri(path);
                await faceapi.nets.faceLandmark68Net.loadFromUri(path);
                await faceapi.nets.faceRecognitionNet.loadFromUri(path);
                
                modelsLoaded = true;
                loadedSuccessfully = true;
                console.log(`✅ Models loaded from: ${path}`);
                break;
            } catch (pathError) {
                console.log(`❌ Failed to load from ${path}`);
                continue;
            }
        }
        
        if (!loadedSuccessfully) {
            // Try from CDN
            try {
                await faceapi.nets.tinyFaceDetector.loadFromUri('https://cdn.jsdelivr.net/npm/face-api.js@0.22.2/weights');
                await faceapi.nets.faceLandmark68Net.loadFromUri('https://cdn.jsdelivr.net/npm/face-api.js@0.22.2/weights');
                await faceapi.nets.faceRecognitionNet.loadFromUri('https://cdn.jsdelivr.net/npm/face-api.js@0.22.2/weights');
                
                modelsLoaded = true;
                console.log('✅ Models loaded from internet');
            } catch (cdnError) {
                console.error('❌ Failed to load models from internet:', cdnError);
                throw new Error('Cannot load face recognition models');
            }
        }
        
        modelStatusText.innerHTML = '✅ Loaded';
        modelStatusText.className = 'text-success';
        console.log('✅ FaceAPI models loaded successfully');
        
    } catch (error) {
        console.error('❌ Error loading models:', error);
        modelStatusText.innerHTML = '❌ Failed to load';
        modelStatusText.className = 'text-danger';
        showAlert('Error loading face recognition models', 'danger');
    }
}

// ========== Start Camera ==========
async function startCamera() {
    try {
        // Stop camera if already running
        if (video.srcObject) {
            video.srcObject.getTracks().forEach(track => track.stop());
        }
        
        // Request camera permission
        const stream = await navigator.mediaDevices.getUserMedia({
            video: {
                width: { ideal: 450 },
                height: { ideal: 350 },
                facingMode: 'user'
            }
        });
        
        video.srcObject = stream;
        
        // Wait for video to load
        await new Promise((resolve, reject) => {
            video.onloadedmetadata = () => {
                video.play().then(resolve).catch(reject);
            };
            video.onerror = reject;
        });
        
        cameraStatusText.innerHTML = '✅ Working';
        cameraStatusText.className = 'text-success';
        console.log('✅ Camera working successfully');
        
    } catch (error) {
        console.error('❌ Camera error:', error);
        cameraStatusText.innerHTML = '❌ Failed';
        cameraStatusText.className = 'text-danger';
        
        let errorMsg = 'Camera error';
        if (error.name === 'NotAllowedError') {
            errorMsg = 'Camera permission denied. Please allow camera access';
        } else if (error.name === 'NotFoundError') {
            errorMsg = 'No camera found';
        }
        
        showAlert(errorMsg, 'danger');
    }
}

// ========== Show Alert ==========
function showAlert(message, type = 'info') {
    // Remove previous alerts
    const existingAlerts = document.querySelectorAll('.custom-alert');
    existingAlerts.forEach(alert => alert.remove());
    
    const alertClass = {
        'success': 'alert-success',
        'danger': 'alert-danger',
        'warning': 'alert-warning',
        'info': 'alert-info'
    }[type];
    
    const alertDiv = document.createElement('div');
    alertDiv.className = `alert ${alertClass} custom-alert alert-dismissible fade show`;
    alertDiv.style.position = 'fixed';
    alertDiv.style.top = '20px';
    alertDiv.style.right = '20px';
    alertDiv.style.zIndex = '9999';
    alertDiv.style.minWidth = '300px';
    alertDiv.innerHTML = `
        ${message}
        <button type="button" class="btn-close" onclick="this.parentElement.remove()"></button>
    `;
    
    document.body.appendChild(alertDiv);
    
    // Auto remove after 5 seconds
    setTimeout(() => {
        if (alertDiv.parentElement) {
            alertDiv.remove();
        }
    }, 5000);
}

// ========== Load Employee Face Images ==========
async function loadEmployeeFaceDescriptors() {
    try {
        console.log('Loading employee face images...');
        attendanceMessage.innerHTML = 'Loading face data...';
        attendanceInfo.style.display = 'block';
        
        // Get face images from server
        const response = await fetch(`get_face_images.php?employee_id=${employeeId}`);
        const result = await response.json();
        
        if (!result.success) {
            throw new Error(result.message || 'Failed to load face images');
        }
        
        const images = result.images;
        
        if (images.length < 3) {
            throw new Error('At least 3 face images must be registered');
        }
        
        // Load images and convert to descriptors
        const labeledDescriptors = [];
        
        for (let i = 0; i < images.length; i++) {
            const img = await faceapi.fetchImage(images[i]);
            const detection = await faceapi.detectSingleFace(img, new faceapi.TinyFaceDetectorOptions())
                .withFaceLandmarks()
                .withFaceDescriptor();
            
            if (detection) {
                labeledDescriptors.push(detection.descriptor);
                console.log(`✅ Image ${i + 1} loaded`);
            }
        }
        
        if (labeledDescriptors.length === 0) {
            throw new Error('Could not process face images');
        }
        
        // Create FaceMatcher
        faceMatcher = new faceapi.FaceMatcher(
            new faceapi.LabeledFaceDescriptors("employee_" + employeeId, labeledDescriptors),
            0.5
        );
        
        attendanceMessage.innerHTML = '✅ Face data loaded';
        setTimeout(() => {
            attendanceInfo.style.display = 'none';
        }, 2000);
        
        console.log('✅ Employee face data loaded and labeled');
        return true;
        
    } catch (error) {
        console.error('❌ Error loading face images:', error);
        attendanceMessage.innerHTML = '❌ ' + error.message;
        showAlert(error.message, 'danger');
        return false;
    }
}

// ========== Start Face Recognition ==========
async function startFaceRecognition() {
    if (!modelsLoaded || !faceMatcher || isProcessing) {
        return;
    }
    
    isRecognitionActive = true;
    startBtn.style.display = 'none';
    stopBtn.style.display = 'inline-block';
    attendanceInfo.style.display = 'block';
    attendanceMessage.innerHTML = '🔍 Recognizing face...';
    
    recognitionInterval = setInterval(async () => {
        if (!isRecognitionActive || isProcessing) {
            return;
        }
        
        try {
            isProcessing = true;
            
            // Detect face
            const detection = await faceapi.detectSingleFace(video, new faceapi.TinyFaceDetectorOptions())
                .withFaceLandmarks()
                .withFaceDescriptor();
            
            if (!detection) {
                attendanceMessage.innerHTML = '⚠️ No face detected. Look directly at the camera';
                facePreview.style.display = 'none';
                isProcessing = false;
                return;
            }
            
            // Show detected face preview
            const context = canvas.getContext('2d');
            context.clearRect(0, 0, canvas.width, canvas.height);
            context.drawImage(video, 0, 0, canvas.width, canvas.height);
            detectedFace.src = canvas.toDataURL('image/jpeg', 0.8);
            facePreview.style.display = 'block';
            
            // Match face
            const bestMatch = faceMatcher.findBestMatch(detection.descriptor);
            
            // Calculate confidence as percentage
            const confidencePercent = Math.round((1 - bestMatch.distance) * 100);
            matchConfidence.textContent = `${confidencePercent}%`;
            matchConfidence.className = confidencePercent >= 70 ? 'badge bg-success' : 'badge bg-warning';
            
            // If match is successful
            if (bestMatch.label === "employee_" + employeeId && confidencePercent >= 70) {
                // Stop searching
                clearInterval(recognitionInterval);
                isRecognitionActive = false;
                
                // Register attendance
                await markAttendance();
            } else {
                attendanceMessage.innerHTML = `🔍 Recognizing... (${confidencePercent}%)`;
                isProcessing = false;
            }
            
        } catch (error) {
            console.error('Recognition error:', error);
            isProcessing = false;
        }
    }, 1000); // Check every second
}

// ========== Register Attendance ==========
async function markAttendance() {
    try {
        attendanceMessage.innerHTML = '✅ Recognized! Registering attendance...';
        
        const response = await fetch('mark_attendance.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ 
                employee_id: employeeId,
                method: 'face_recognition'
            })
        });
        
        const result = await response.json();
        
        if (result.success) {
            attendanceMessage.innerHTML = '✅ ' + result.message;
            showAlert('✅ Attendance registered successfully!', 'success');
            
            // Change buttons
            stopBtn.style.display = 'none';
            startBtn.style.display = 'inline-block';
            startBtn.innerHTML = '<i class="fas fa-check me-2"></i>Registered';
            startBtn.className = 'btn btn-success btn-lg';
            startBtn.disabled = true;
            
            // Redirect after 3 seconds
            setTimeout(() => {
                window.location.href = '../employee/dashboard.php';
            }, 3000);
            
        } else {
            throw new Error(result.message || 'Failed to register attendance');
        }
        
    } catch (error) {
        console.error('❌ Attendance registration error:', error);
        attendanceMessage.innerHTML = '❌ ' + error.message;
        showAlert(error.message, 'danger');
        
        // Reactivate system
        isRecognitionActive = false;
        isProcessing = false;
        startBtn.style.display = 'inline-block';
        stopBtn.style.display = 'none';
        startBtn.innerHTML = '<i class="fas fa-play me-2"></i>Start Recognition';
        startBtn.disabled = false;
    }
}

// ========== Stop Recognition ==========
function stopFaceRecognition() {
    isRecognitionActive = false;
    isProcessing = false;
    
    if (recognitionInterval) {
        clearInterval(recognitionInterval);
        recognitionInterval = null;
    }
    
    startBtn.style.display = 'inline-block';
    stopBtn.style.display = 'none';
    attendanceInfo.style.display = 'none';
    facePreview.style.display = 'none';
    
    console.log('⏹️ Recognition stopped');
}

// ========== Test Camera ==========
function testCamera() {
    try {
        const context = canvas.getContext('2d');
        context.drawImage(video, 0, 0, canvas.width, canvas.height);
        const imageData = canvas.toDataURL('image/jpeg');
        
        const win = window.open();
        win.document.write(`
            <html>
            <head>
                <title>Camera Test</title>
                <style>
                    body { margin: 20px; text-align: center; background: #f0f0f0; }
                    img { max-width: 90%; border: 3px solid #28a745; border-radius: 10px; box-shadow: 0 5px 15px rgba(0,0,0,0.2); }
                    .info { margin-top: 20px; padding: 15px; background: #fff; border-radius: 5px; }
                </style>
            </head>
            <body>
                <h2>📸 Camera Test</h2>
                <p>This is a live image from your camera:</p>
                <img src="${imageData}" alt="Test Image">
                <div class="info">
                    <p><strong>Status:</strong> ✅ Camera working</p>
                    <p><strong>Resolution:</strong> ${canvas.width} × ${canvas.height} pixels</p>
                    <button onclick="window.close()" style="padding: 10px 20px; background: #dc3545; color: white; border: none; border-radius: 5px; cursor: pointer; margin-top: 10px;">
                        Close
                    </button>
                </div>
            </body>
            </html>
        `);
        
        showAlert('Camera test successful', 'success');
        
    } catch (error) {
        console.error('❌ Camera test error:', error);
        showAlert('Camera test failed', 'danger');
    }
}

// ========== Page Events ==========
document.addEventListener('DOMContentLoaded', async function() {
    console.log('🚀 Attendance page ready');
    
    // Start camera automatically
    await startCamera();
    
    // Load models
    await loadFaceModels();
    
    // Load employee face images
    const facesLoaded = await loadEmployeeFaceDescriptors();
    
    // Enable start button if everything is ready
    if (facesLoaded && modelsLoaded) {
        startBtn.disabled = false;
        startBtn.innerHTML = '<i class="fas fa-play me-2"></i>Start Recognition';
    }
    
    // Bind events
    startBtn.addEventListener('click', async () => {
        await startFaceRecognition();
    });
    
    stopBtn.addEventListener('click', stopFaceRecognition);
    testBtn.addEventListener('click', testCamera);
});

// Stop camera when leaving page
window.addEventListener('beforeunload', function() {
    if (video.srcObject) {
        video.srcObject.getTracks().forEach(track => track.stop());
    }
    if (recognitionInterval) {
        clearInterval(recognitionInterval);
    }
});
</script>

<?php include '../includes/footer.php'; ?>