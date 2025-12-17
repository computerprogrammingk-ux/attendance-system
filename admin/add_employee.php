<?php
/**
 * Add new employee page with face fingerprint registration
 */

require_once '../includes/functions.php';

// Check login and permissions
if (!is_logged_in()) {
    header('Location: ../login/');
    exit();
}

if ($_SESSION['role'] !== 'admin') {
    echo "<div class='alert alert-danger'>You do not have access permission</div>";
    include '../includes/footer.php';
    exit();
}

// ===================== Process POST =====================
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_SERVER['CONTENT_TYPE']) && strpos($_SERVER['CONTENT_TYPE'], 'application/json') !== false) {
        header('Content-Type: application/json');
        $input = json_decode(file_get_contents('php://input'), true);

        // Save face images
        if (isset($input['action']) && $input['action'] === 'save_faces') {
            $employee_id = intval($input['employee_id'] ?? 0);
            $images = $input['images'] ?? [];

            if ($employee_id === 0 || count($images) !== 3) {
                echo json_encode(['success' => false, 'message' => 'Must capture 3 images']);
                exit();
            }

            $dir = dirname(__DIR__) . "/face_data/employee_{$employee_id}";
            if (!file_exists($dir)) mkdir($dir, 0777, true);

            foreach ($images as $i => $img) {
                $img = explode(',', $img)[1];
                file_put_contents("$dir/face_" . ($i+1) . ".jpg", base64_decode($img));
            }

            echo json_encode(['success' => true]);
            exit();
        }

        // Save employee data
        $conn = connect_db();
        $stmt = $conn->prepare("INSERT INTO employees (job_id,email,password,name,phone,department_id,role,status,created_at)
            VALUES (?,?,?,?,?,?,?, 'active', NOW())");
        $stmt->bind_param(
            "sssssis",
            $input['employee_id'],
            $input['email'],
            password_hash($input['password'], PASSWORD_DEFAULT),
            $input['full_name'],
            $input['phone'],
            $input['department_id'],
            $input['role']
        );
        $stmt->execute();

        echo json_encode(['success' => true, 'employee_id' => $stmt->insert_id]);
        exit();
    }
}

// ===================== Get data =====================
$conn = connect_db();
$departments = $conn->query("SELECT id,name FROM departments")->fetch_all(MYSQLI_ASSOC);
$conn->close();

$roles = ['employee'=>'Employee','manager'=>'Department Manager','admin'=>'System Administrator'];

$page_title = 'Add New Employee';
include '../includes/header.php';
?>

<div class="container py-4">
<form id="addEmployeeForm">

<!-- ===== Employee data ===== -->
<h5>Employee Data</h5>
<input name="employee_id" class="form-control mb-2" placeholder="Employee ID" required>
<input name="email" class="form-control mb-2" placeholder="Email" required>
<input name="full_name" class="form-control mb-2" placeholder="Full Name" required>
<input name="phone" class="form-control mb-2" placeholder="Phone">
<select name="department_id" class="form-select mb-2" required>
<option value="">Select Department</option>
<?php foreach($departments as $d): ?>
<option value="<?= $d['id'] ?>"><?= $d['name'] ?></option>
<?php endforeach; ?>
</select>

<select name="role" class="form-select mb-2">
<?php foreach($roles as $k=>$v): ?>
<option value="<?= $k ?>"><?= $v ?></option>
<?php endforeach; ?>
</select>

<input type="password" name="password" class="form-control mb-2" placeholder="Password" required>
<input type="password" name="confirm_password" class="form-control mb-3" placeholder="Confirm Password" required>

<button type="button" id="saveBtn" class="btn btn-primary">Save Data</button>

<hr>

<!-- ===== Camera ===== -->
<h5 class="text-danger mt-4">Register Face Fingerprint</h5>

<video id="video" width="400" height="300" autoplay muted playsinline style="display:none"></video>
<canvas id="canvas" width="400" height="300" style="display:none"></canvas>

<div id="camera-placeholder" class="border p-5 text-center">Camera will appear here</div>

<div class="mt-3">
<button type="button" id="startCameraBtn" class="btn btn-success">Start Camera</button>
<button type="button" id="captureBtn" class="btn btn-info" disabled>
Capture Image <span id="captureCount">0/3</span>
</button>
</div>

<!-- ===== Preview ===== -->
<div id="faces-review" style="display:none" class="mt-4">
<img id="review-img1" width="120">
<img id="review-img2" width="120">
<img id="review-img3" width="120">
</div>

<button type="button" id="saveAllBtn" class="btn btn-primary mt-3" style="display:none">
Save All Data
</button>

</form>
</div>

<script>
const video = document.getElementById('video');
const canvas = document.getElementById('canvas');
const ctx = canvas.getContext('2d');

let employeeId = null;
let captureCount = 0;
let capturedImages = [];

document.getElementById('saveBtn').onclick = async () => {
    const data = Object.fromEntries(new FormData(addEmployeeForm).entries());
    const res = await fetch('', {
        method:'POST',
        headers:{'Content-Type':'application/json'},
        body:JSON.stringify(data)
    });
    const j = await res.json();
    employeeId = j.employee_id;
};

document.getElementById('startCameraBtn').onclick = async () => {
    const stream = await navigator.mediaDevices.getUserMedia({video:true});
    video.srcObject = stream;
    video.style.display = 'block';
    document.getElementById('camera-placeholder').style.display='none';
    document.getElementById('captureBtn').disabled=false;
};

document.getElementById('captureBtn').onclick = () => {
    if (captureCount >= 3) return;

    ctx.drawImage(video,0,0,canvas.width,canvas.height);
    const img = canvas.toDataURL('image/jpeg',0.9);
    capturedImages.push(img);
    captureCount++;
    document.getElementById('captureCount').innerText = captureCount+'/3';

    // ===== Required addition (show images immediately) =====
    document.getElementById('faces-review').style.display='block';
    document.getElementById('review-img'+captureCount).src = img;

    if (captureCount === 3) {
        document.getElementById('saveAllBtn').style.display='block';
    }
};

document.getElementById('saveAllBtn').onclick = async () => {
    await fetch('',{
        method:'POST',
        headers:{'Content-Type':'application/json'},
        body:JSON.stringify({
            action:'save_faces',
            employee_id:employeeId,
            images:capturedImages
        })
    });
    alert('Saved successfully');
};
</script>

<?php include '../includes/footer.php'; ?>