<?php
require_once '../includes/functions.php';

// Check login
if (!is_logged_in()) {
    redirect('login/');
}

$user = current_user();
$conn = connect_db();

// ----------------------------------------------------
// Update basic data
// ----------------------------------------------------
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_profile'])) {

    $full_name = sanitize_input($_POST['full_name'] ?? '');
    $email     = sanitize_input($_POST['email'] ?? '');
    $phone     = sanitize_input($_POST['phone'] ?? '');

    if (empty($full_name) || empty($email)) {
        show_error("Please fill in required fields.");
    } else {
        $stmt = $conn->prepare("UPDATE employees SET name = ?, email = ?, phone = ? WHERE id = ?");
        $stmt->bind_param("sssi", $full_name, $email, $phone, $user['id']);
        $stmt->execute();

        show_success("Data updated successfully.");
        redirect('employee/profile.php'); 
    }
}

// ----------------------------------------------------
// Update profile picture
// ----------------------------------------------------
if (isset($_POST['update_picture']) && isset($_FILES['profile_picture'])) {

    $file = $_FILES['profile_picture'];

    if ($file['error'] === 0) {

        $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        $newName = "user_" . $user['id'] . "." . $ext;

        // Upload image
        $upload = upload_image($file, $newName);

        if ($upload) {
            $stmt = $conn->prepare("UPDATE employees SET profile_picture = ? WHERE id = ?");
            $stmt->bind_param("si", $newName, $user['id']);
            $stmt->execute();

            show_success("Picture updated successfully.");
        } else {
            show_error("Failed to upload image. Make sure it's in a valid format.");
        }
    }

    redirect('employee/profile.php'); 
}

close_db($conn);

$page_title = "Profile";
include '../includes/header.php';

// Check for employee face images
$face_dir = dirname(__DIR__) . "/face_data/employee_{$user['id']}";
$has_face_images = false;
$face_images_count = 0;

if (is_dir($face_dir)) {
    $image_files = glob("$face_dir/*.jpg");
    $face_images_count = count($image_files);
    $has_face_images = ($face_images_count >= 3);
}
?>

<div class="container mt-4">

    <h3 class="mb-4"><i class="bi bi-person-circle"></i> Profile</h3>

    <?php display_messages(); ?>

    <div class="row">

        <!-- User image -->
        <div class="col-md-4">
            <div class="card shadow-sm mb-4">
                <div class="card-header">
                    <h5 class="mb-0">Profile Picture</h5>
                </div>
                <div class="card-body text-center">

                    <?php if (!empty($user['profile_picture'])): ?>
                        <img src="<?= PROFILE_PICTURE_URL . htmlspecialchars($user['profile_picture']) ?>"
                             class="rounded-circle mb-3"
                             height="140" width="140" style="object-fit: cover;">
                    <?php else: ?>
                        <i class="bi bi-person-circle" style="font-size: 6rem;"></i>
                    <?php endif; ?>

                    <form method="POST" enctype="multipart/form-data">
                        <input type="file" name="profile_picture" class="form-control mb-2" required>
                        <button type="submit" name="update_picture" class="btn btn-primary w-100">
                            Update Picture
                        </button>
                    </form>

                </div>
            </div>

            <!-- Account information -->
            <div class="card shadow-sm mb-4">
                <div class="card-header bg-info text-white">
                    <h5 class="mb-0">Account Information</h5>
                </div>
                <div class="card-body">
                    <div class="mb-2">
                        <strong>Employee ID:</strong>
                        <span class="float-start"><?= htmlspecialchars($user['job_id']) ?></span>
                    </div>
                    <div class="mb-2">
                        <strong>Department:</strong>
                        <span class="float-start">
                            <?php 
                            $conn = connect_db();
                            $dept_stmt = $conn->prepare("SELECT name FROM departments WHERE id = ?");
                            $dept_stmt->bind_param("i", $user['department_id']);
                            $dept_stmt->execute();
                            $dept_result = $dept_stmt->get_result();
                            $department = $dept_result->fetch_assoc();
                            echo htmlspecialchars($department['name'] ?? 'Not specified');
                            $dept_stmt->close();
                            close_db($conn);
                            ?>
                        </span>
                    </div>
                    <div class="mb-2">
                        <strong>Role:</strong>
                        <span class="float-start">
                            <?php 
                            $role_names = [
                                'employee' => 'Employee',
                                'manager' => 'Department Manager',
                                'admin' => 'System Administrator'
                            ];
                            echo $role_names[$user['role']] ?? $user['role'];
                            ?>
                        </span>
                    </div>
                    <div class="mb-2">
                        <strong>Status:</strong>
                        <span class="float-start">
                            <span class="badge bg-<?= $user['status'] == 'active' ? 'success' : 'danger' ?>">
                                <?= $user['status'] == 'active' ? 'Active' : 'Inactive' ?>
                            </span>
                        </span>
                    </div>
                </div>
            </div>
        </div>

        <!-- User information -->
        <div class="col-md-8">
            <div class="card shadow-sm mb-4">
                <div class="card-header bg-secondary text-white">
                    <h5 class="mb-0">Account Information</h5>
                </div>

                <div class="card-body">

                    <form method="POST">
                        <div class="mb-3">
                            <label class="form-label">Full Name</label>
                            <input type="text" name="full_name" class="form-control"
                                   value="<?= htmlspecialchars($user['name']) ?>" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Email</label>
                            <input type="email" name="email" class="form-control"
                                   value="<?= htmlspecialchars($user['email']) ?>" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Phone Number</label>
                            <input type="text" name="phone" class="form-control"
                                   value="<?= htmlspecialchars($user['phone'] ?? '') ?>">
                        </div>

                        <button type="submit" name="update_profile" class="btn btn-success w-100">
                            <i class="bi bi-check-circle"></i> Save Changes
                        </button>
                    </form>

                </div>
            </div>

            <!-- Face fingerprint registration -->
            <div class="card shadow-sm">
                <div class="card-header bg-danger text-white">
                    <h5 class="mb-0">
                        <i class="bi bi-camera-fill me-2"></i>Face Fingerprint Registration
                        <?php if ($has_face_images): ?>
                            <span class="badge bg-success float-end">
                                <i class="bi bi-check-circle me-1"></i>Registered
                            </span>
                        <?php else: ?>
                            <span class="badge bg-warning float-end">
                                <i class="bi bi-exclamation-triangle me-1"></i>Required
                            </span>
                        <?php endif; ?>
                    </h5>
                </div>

                <div class="card-body">
                    
                    <!-- Face registration status -->
                    <div class="alert <?= $has_face_images ? 'alert-success' : 'alert-warning' ?>">
                        <i class="bi <?= $has_face_images ? 'bi-check-circle' : 'bi-exclamation-triangle' ?> me-2"></i>
                        <?php if ($has_face_images): ?>
                            Face fingerprint registered successfully (<?= $face_images_count ?> images)
                        <?php else: ?>
                            You must register 3 face images to enable face attendance
                            <?php if ($face_images_count > 0): ?>
                                <br><small>Currently registered: <?= $face_images_count ?> out of 3 images</small>
                            <?php endif; ?>
                        <?php endif; ?>
                    </div>

                    <!-- If they have face images -->
                    <?php if ($has_face_images): ?>
                        <div class="row mb-4">
                            <div class="col-12">
                                <h6 class="border-bottom pb-2">Registered Images:</h6>
                                <div class="row text-center">
                                    <?php 
                                    $images = glob("$face_dir/*.jpg");
                                    for ($i = 0; $i < min(3, count($images)); $i++): 
                                        $img_path = "face_data/employee_{$user['id']}/" . basename($images[$i]);
                                    ?>
                                    <div class="col-4 mb-3">
                                        <img src="<?= $img_path ?>" 
                                             class="img-thumbnail"
                                             style="width: 120px; height: 120px; object-fit: cover;">
                                        <div class="mt-1">
                                            <small class="text-muted">Image <?= $i + 1 ?></small>
                                        </div>
                                    </div>
                                    <?php endfor; ?>
                                </div>
                            </div>
                        </div>
                        
                        <div class="d-grid gap-2">
                            <button type="button" id="retakeFaceBtn" class="btn btn-warning">
                                <i class="bi bi-arrow-clockwise me-2"></i>Re-register Face Fingerprint
                            </button>
                            <a href="../employee/face_attendance.php" class="btn btn-success">
                                <i class="bi bi-camera me-2"></i>Try Face Attendance
                            </a>
                        </div>
                    
                    <!-- If they don't have face images -->
                    <?php else: ?>
                        
                        <!-- Camera area -->
                        <div class="text-center mb-4">
                            <video id="video" width="400" height="300" autoplay muted playsinline 
                                   class="border rounded" style="background: #000; display: none;"></video>
                            <canvas id="canvas" width="400" height="300" style="display:none"></canvas>
                            
                            <!-- Camera placeholder -->
                            <div id="camera-placeholder" class="border rounded d-inline-flex flex-column align-items-center justify-content-center"
                                 style="width: 400px; height: 300px; background: #f5f5f5;">
                                <i class="bi bi-camera-fill text-muted" style="font-size: 4rem;"></i>
                                <p class="text-muted mb-0 mt-2">Camera will appear here</p>
                            </div>
                        </div>
                        
                        <!-- Image preview -->
                        <div id="faces-preview" class="row mb-4" style="display: none;">
                            <div class="col-4 text-center">
                                <img id="preview1" class="img-thumbnail" style="width: 100px; height: 100px; object-fit: cover;">
                                <p class="small mt-1">Image 1</p>
                            </div>
                            <div class="col-4 text-center">
                                <img id="preview2" class="img-thumbnail" style="width: 100px; height: 100px; object-fit: cover;">
                                <p class="small mt-1">Image 2</p>
                            </div>
                            <div class="col-4 text-center">
                                <img id="preview3" class="img-thumbnail" style="width: 100px; height: 100px; object-fit: cover;">
                                <p class="small mt-1">Image 3</p>
                            </div>
                        </div>
                        
                        <!-- Control buttons -->
                        <div class="d-flex justify-content-center flex-wrap gap-3 mb-4">
                            <button type="button" id="startCameraBtn" class="btn btn-success">
                                <i class="bi bi-camera me-2"></i>Start Camera
                            </button>
                            
                            <button type="button" id="captureBtn" class="btn btn-info" disabled>
                                <i class="bi bi-camera2 me-2"></i>Capture Image
                                <span id="captureCount" class="badge bg-white text-dark ms-1">0/3</span>
                            </button>
                            
                            <button type="button" id="saveFacesBtn" class="btn btn-primary" style="display: none;">
                                <i class="bi bi-save me-2"></i>Save Fingerprint
                            </button>
                        </div>
                        
                        <!-- Status messages -->
                        <div class="text-center">
                            <p id="face-msg" class="text-muted mb-2">
                                Press "Start Camera" then "Capture Image" 3 times
                            </p>
                            <div id="capture-progress" class="progress" style="height: 8px; display: none; max-width: 400px; margin: 0 auto;">
                                <div id="progress-bar" class="progress-bar bg-success progress-bar-striped progress-bar-animated" 
                                     role="progressbar" style="width: 0%"></div>
                            </div>
                        </div>
                        
                    <?php endif; ?>
                    
                </div>
            </div>
        </div>

    </div>
</div>

<!-- JavaScript for handling camera and face registration -->
<script>
// ========== Variables ==========
const video = document.getElementById('video');
const canvas = document.getElementById('canvas');
const startCameraBtn = document.getElementById('startCameraBtn');
const captureBtn = document.getElementById('captureBtn');
const saveFacesBtn = document.getElementById('saveFacesBtn');
const retakeFaceBtn = document.getElementById('retakeFaceBtn');
const faceMsg = document.getElementById('face-msg');
const captureCountSpan = document.getElementById('captureCount');
const cameraPlaceholder = document.getElementById('camera-placeholder');
const facesPreview = document.getElementById('faces-preview');
const preview1 = document.getElementById('preview1');
const preview2 = document.getElementById('preview2');
const preview3 = document.getElementById('preview3');
const captureProgress = document.getElementById('capture-progress');
const progressBar = document.getElementById('progress-bar');

let captureCount = 0;
let cameraStarted = false;
let capturedImages = [null, null, null];

// ========== Show Message ==========
function showMessage(message, type = 'info') {
    // Remove previous messages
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
    
    setTimeout(() => {
        if (alertDiv.parentElement) {
            alertDiv.remove();
        }
    }, 5000);
}

// ========== Update Progress ==========
function updateProgress() {
    const percent = (captureCount / 3) * 100;
    progressBar.style.width = `${percent}%`;
}

// ========== Start Camera ==========
async function startCamera() {
    try {
        // Hide placeholder and show video
        cameraPlaceholder.style.display = 'none';
        video.style.display = 'block';
        
        // Stop camera if already running
        if (video.srcObject) {
            video.srcObject.getTracks().forEach(track => track.stop());
        }
        
        // Request camera permission
        const stream = await navigator.mediaDevices.getUserMedia({
            video: {
                width: { ideal: 400 },
                height: { ideal: 300 },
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
        
        cameraStarted = true;
        faceMsg.innerHTML = '<span class="text-success">✅ Camera is working. Press "Capture Image" 3 times</span>';
        captureBtn.disabled = false;
        startCameraBtn.disabled = true;
        startCameraBtn.innerHTML = '<i class="bi bi-check me-2"></i>Camera Active';
        startCameraBtn.classList.remove('btn-success');
        startCameraBtn.classList.add('btn-secondary');
        
        captureProgress.style.display = 'block';
        updateProgress();
        
        return true;
        
    } catch (err) {
        console.error('❌ Camera error:', err);
        
        // Show placeholder again
        cameraPlaceholder.style.display = 'flex';
        video.style.display = 'none';
        
        let errorMsg = '❌ Camera error';
        if (err.name === 'NotAllowedError') {
            errorMsg = '❌ Camera permission denied. Please allow camera in browser settings';
        } else if (err.name === 'NotFoundError') {
            errorMsg = '❌ No camera found';
        }
        
        faceMsg.innerHTML = `<span class="text-danger">${errorMsg}</span>`;
        showMessage(errorMsg, 'danger');
        return false;
    }
}

// ========== Capture Images ==========
function captureImage() {
    if (!cameraStarted) {
        showMessage('Start camera first', 'warning');
        return false;
    }
    
    if (captureCount >= 3) {
        return false;
    }
    
    try {
        // Draw image from video to canvas
        const context = canvas.getContext('2d');
        context.clearRect(0, 0, canvas.width, canvas.height);
        context.drawImage(video, 0, 0, canvas.width, canvas.height);
        
        // Convert image to base64
        const imageData = canvas.toDataURL('image/jpeg', 0.9);
        
        // Save image
        capturedImages[captureCount] = imageData;
        
        // Show preview
        const previews = [preview1, preview2, preview3];
        previews[captureCount].src = imageData;
        facesPreview.style.display = 'flex';
        
        // Increase counter
        captureCount++;
        captureCountSpan.textContent = `${captureCount}/3`;
        
        // Update progress bar
        updateProgress();
        
        // If 3 images captured
        if (captureCount === 3) {
            captureBtn.style.display = 'none';
            saveFacesBtn.style.display = 'block';
            faceMsg.innerHTML = '<span class="text-success">✅ 3 images captured! Press "Save Fingerprint"</span>';
            showMessage('✅ 3 images captured successfully!', 'success');
        } else {
            faceMsg.innerHTML = `<span class="text-success">✅ Image ${captureCount} of 3 captured</span>`;
        }
        
        return true;
        
    } catch (error) {
        console.error('Image capture error:', error);
        showMessage('❌ Image capture error', 'danger');
        return false;
    }
}

// ========== Save Face Images ==========
async function saveFaceImages() {
    if (captureCount !== 3) {
        showMessage('You must capture 3 images first', 'warning');
        return;
    }
    
    saveFacesBtn.disabled = true;
    saveFacesBtn.innerHTML = '<i class="bi bi-hourglass-split me-2"></i> Saving...';
    
    try {
        // Send images to server
        const response = await fetch('save_face_data.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({
                employee_id: <?= $user['id'] ?>,
                images: capturedImages
            })
        });
        
        const result = await response.json();
        
        if (result.success) {
            // Stop camera
            if (video.srcObject) {
                video.srcObject.getTracks().forEach(track => track.stop());
            }
            
            showMessage('🎉 Face fingerprint registered successfully!', 'success');
            
            // Reload page after 2 seconds
            setTimeout(() => {
                window.location.reload();
            }, 2000);
            
        } else {
            throw new Error(result.message || 'Failed to save images');
        }
        
    } catch (error) {
        console.error('Face images save error:', error);
        showMessage(`❌ Data save error: ${error.message}`, 'danger');
        saveFacesBtn.disabled = false;
        saveFacesBtn.innerHTML = '<i class="bi bi-save me-2"></i>Save Fingerprint';
    }
}

// ========== Re-register Face Fingerprint ==========
if (retakeFaceBtn) {
    retakeFaceBtn.addEventListener('click', function() {
        if (confirm('Do you want to re-register face fingerprint? Old images will be deleted.')) {
            // Delete old images via AJAX
            fetch('delete_face_data.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ employee_id: <?= $user['id'] ?> })
            })
            .then(response => response.json())
            .then(result => {
                if (result.success) {
                    window.location.reload();
                } else {
                    showMessage('❌ Failed to delete old images', 'danger');
                }
            })
            .catch(error => {
                console.error('Image deletion error:', error);
                showMessage('❌ Image deletion error', 'danger');
            });
        }
    });
}

// ========== Page Events ==========
document.addEventListener('DOMContentLoaded', function() {
    // Only if user needs face registration
    <?php if (!$has_face_images): ?>
        // Bind events
        if (startCameraBtn) {
            startCameraBtn.addEventListener('click', startCamera);
        }
        
        if (captureBtn) {
            captureBtn.addEventListener('click', captureImage);
        }
        
        if (saveFacesBtn) {
            saveFacesBtn.addEventListener('click', saveFaceImages);
        }
    <?php endif; ?>
});

// Stop camera when leaving page
window.addEventListener('beforeunload', function() {
    if (video.srcObject) {
        video.srcObject.getTracks().forEach(track => track.stop());
    }
});
</script>

<?php include '../includes/footer.php'; ?>