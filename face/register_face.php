<?php
require_once '../includes/functions.php';

if (!is_logged_in()) {
    redirect('../login/');
}

$user = current_user();
$employee_id = $user['id'];

$page_title = "Face Recognition Registration";
include '../includes/header.php';
?>

<div class="container mt-5 text-center">

    <h3>📸 Face Recognition Registration</h3>
    <p>Look at the camera and press the capture button 3 times</p>

    <video id="video" width="420" height="320" autoplay muted class="border rounded"></video>
    <canvas id="canvas" width="420" height="320" style="display:none;"></canvas>

    <button id="captureBtn" class="btn btn-primary btn-lg">Capture Image</button>
    <p id="msg" class="mt-3"></p>

</div>

<!-- Face API -->
<script src="https://cdn.jsdelivr.net/npm/face-api.js"></script>

<script>
const video = document.getElementById("video" );
const canvas = document.getElementById("canvas");
const captureBtn = document.getElementById("captureBtn");
const msg = document.getElementById("msg");

let count = 0;

// Start the camera
navigator.mediaDevices.getUserMedia({ video: true })
    .then(stream => video.srcObject = stream)
    .catch(() => alert("❌ Camera access was not allowed"));

// Load models
Promise.all([
    faceapi.nets.tinyFaceDetector.loadFromUri('/attendance_system/face/models'),
    faceapi.nets.faceLandmark68Net.loadFromUri('/attendance_system/face/models'),
    faceapi.nets.faceRecognitionNet.loadFromUri('/attendance_system/face/models')
]).then(() => {
    console.log("All models loaded successfully");
    // You can enable the capture button here to ensure it's not used before models are loaded
    captureBtn.disabled = false; 
});

// Disable the button initially
captureBtn.disabled = true;

// When the capture button is clicked
captureBtn.onclick = async () => {

    const detection = await faceapi.detectSingleFace(
        video,
        new faceapi.TinyFaceDetectorOptions()
    );

    if (!detection) {
        alert("❌ No face detected, please try again");
        return;
    }

    // Capture the image from the video
    const ctx = canvas.getContext("2d");
    ctx.drawImage(video, 0, 0, canvas.width, canvas.height);

    const imageData = canvas.toDataURL("image/png");

    // Send the image to the server
    fetch("/attendance_system/face/save_face.php", {
        method: "POST",
        headers: { "Content-Type": "application/json" },
        body: JSON.stringify({
            employee_id: <?= $employee_id ?>,
            image: imageData,
            index: count + 1
        })
    })
    .then(res => res.text())
    .then(res => console.log(res));

    count++;
    msg.innerText = `Captured ${count} of 3`;

    if (count === 3) {
        alert("✅ Face recognition registered successfully");
        captureBtn.disabled = true;
    }
};
</script>

<?php include '../includes/footer.php'; ?>
