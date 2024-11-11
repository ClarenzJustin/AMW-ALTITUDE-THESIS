<?php
require('../core/sessionValidation.php');

// Set inactivity timeout duration (600 seconds = 10 minutes)
$inactivityLimit = 10;

// Check if last activity is set and if the timeout period has passed
if (isset($_SESSION['last_activity']) && (time() - $_SESSION['last_activity'] > $inactivityLimit)) {
    // Destroy session and log out user if inactive for too long
    session_unset();
    session_destroy();
    header("Location: ../core/logout.php"); // Redirect to logout page
    exit();
}

// Update last activity timestamp
$_SESSION['last_activity'] = time();
?>
<script>
    // Set inactivity limit in milliseconds (600000ms = 10 minutes)
    const inactivityLimit = 10000;
    let inactivityTimer;

    // Function to reset the inactivity timer
    function resetInactivityTimer() {
        // Clear existing timer
        clearTimeout(inactivityTimer);

        // Set a new timer that redirects after inactivity
        inactivityTimer = setTimeout(() => {
            window.location.href = '../core/logout.php';
        }, inactivityLimit);
    }

    // Event listeners for resetting the timer on user activity
    window.onload = resetInactivityTimer;
    document.onmousemove = resetInactivityTimer;
    document.onkeypress = resetInactivityTimer;
    document.onscroll = resetInactivityTimer;
</script>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Car Estimation</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/estimates.css">
    <style>
        /* Adjust CSS styles to center the photo preview like the video camera */
        #photoPreview {
            display: none;
            width: 320px;
            height: 240px;
            margin: 0 auto;
            text-align: center;
        }

        #capturedImage {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        #video {
            display: block;
            width: 320px;
            height: 240px;
            margin: 0 auto;
        }

        #captureOptions {
            display: none;
            text-align: center;
        }

        /* Modal for previewing the captured image */
        .modal-dialog {
            max-width: 80%;
        }
    </style>
</head>
<body>
<div class="header-home">
        <img src="../assets/images/Logo2.png" alt="Logo2">
    </div>
<div class="container">
    <h2 class="form-heading">Car Estimation</h2>
    <p class="form-subheading">Estimation covers repair costs, parts, and labor.</p>
    
    <form action="submit_estimation.php" method="POST" enctype="multipart/form-data" id="estimationForm">
        <div class="mb-3">
            <label for="carBrandModel" class="form-label">Car Brand and Model:</label>
            <input type="text" class="form-control" id="carBrandModel" name="carBrandModel" required>
        </div>
        
        <div class="mb-3">
            <label for="description" class="form-label">Description:</label>
            <textarea class="form-control" id="description" name="description" rows="4" required></textarea>
        </div>
        
        <div class="mb-3 text-center">
            <input type="file" class="form-control btn btn-outline-secondary btn-custom" name="uploadImage" id="uploadImage" accept="image/*">
            <button type="button" class="btn btn-outline-secondary btn-custom" data-bs-toggle="modal" data-bs-target="#cameraModal">Take a Photo</button>
        </div>
        
        <!-- Modal for Camera -->
        <div class="modal fade" id="cameraModal" tabindex="-1" aria-labelledby="cameraModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="cameraModalLabel">Capture a Photo</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body text-center">
                        <video id="video" width="320" height="240" autoplay></video>
                        <br>
                        <button type="button" class="btn btn-success" id="captureButton" onclick="takeSnapshot()">Capture</button>
                        <canvas id="canvas" style="display: none;"></canvas>

                        <!-- Display the captured image and filename below -->
                        <div id="photoPreview" style="display: none;">
                            <img id="capturedImage" src="" alt="Captured Image" class="img-fluid">
                            <p id="fileName"></p>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-danger" id="takeAnotherBtn" onclick="takeAnotherPhoto()" style="display:none;">Take Another Photo</button>
                    </div>
                </div>
            </div>
        </div>

        <div id="captureOptions" style="display: none;">
            <button type="submit" class="btn btn-primary submit-btn">Submit</button>
        </div>
    </form>
</div>

<!-- Modal for Previewing Image -->
<div class="modal fade" id="imagePreviewModal" tabindex="-1" aria-labelledby="imagePreviewModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="imagePreviewModalLabel">Preview Captured Image</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body text-center">
                <img id="imagePreview" src="" alt="Captured Image" class="img-fluid">
            </div>
        </div>
    </div>
</div>
<div class="home-footer">
    <button class="home-footer-button" onclick="location.href='homepage.php'">
        <img src="../assets/images/home.png" alt="Home">
        <span>Home</span>
    </button>
    <button class="home-footer-button" onclick="location.href='myAppointments.php'">
        <img src="../assets/images/user-appoint.png" alt="Appointments">
        <span>Appointments</span>
    </button>
    <button class="home-footer-button" onclick="location.href='estimates.php'">
        <img src="../assets/images/calculator.png" alt="Estimation">
        <span>Estimation</span>
    </button>
    <button class="home-footer-button" onclick="location.href='carRegister.php'">
        <img src="../assets/images/car-register.png" alt="Car Register">
        <span>Vehicle</span>
    </button>
    <button class="home-footer-button" onclick="location.href='profile_form.php'">
        <img src="../assets/images/user-profile.png" alt="Profile">
        <span>Profile</span>
    </button>
</div>

<script>
    let cameraStream;
    let photoTaken = false;

    // Start the camera when the modal is shown
    document.getElementById('cameraModal').addEventListener('shown.bs.modal', function () {
        // Delay the camera stream start slightly to ensure the modal is fully displayed
        setTimeout(openCamera, 100);
    });

    // Open the camera
    function openCamera() {
        const video = document.getElementById('video');

        // Access the user's camera
        navigator.mediaDevices.getUserMedia({ video: true })
            .then((stream) => {
                video.srcObject = stream;
                video.play();
                cameraStream = stream; // store the stream to stop later
            })
            .catch((error) => {
                alert("Could not access the camera: " + error);
            });
    }

    // Capture a snapshot from the video feed
    function takeSnapshot() {
        const video = document.getElementById('video');
        const canvas = document.getElementById('canvas');
        const context = canvas.getContext('2d');

        // Set canvas size to match video size
        canvas.width = video.videoWidth || 320;
        canvas.height = video.videoHeight || 240;

        // Draw the video frame onto the canvas
        context.drawImage(video, 0, 0, canvas.width, canvas.height);

        // Show the captured image
        const imageUrl = canvas.toDataURL('image/png');

        // Create a file from the image data URL
        const file = dataURLtoFile(imageUrl, "snapshot.png");
        const fileName = file.name;

        // Display the captured image in the modal
        const capturedImage = document.getElementById('capturedImage');
        const photoPreview = document.getElementById('photoPreview');
        const fileNameElement = document.getElementById('fileName');

        capturedImage.src = imageUrl;
        fileNameElement.textContent = fileName;

        // Show the image and filename
        photoPreview.style.display = 'block';

        // Optionally, set the base64 image as the value of the file input
        const uploadImage = document.getElementById('uploadImage');
        const dataTransfer = new DataTransfer();
        dataTransfer.items.add(file);
        uploadImage.files = dataTransfer.files;

        // Hide the video stream after capturing the photo
        const videoContainer = document.getElementById('video');
        videoContainer.style.display = 'none';

        // Show the buttons for "Take Another Photo" and "Submit"
        document.getElementById('captureOptions').style.display = 'block';
        document.getElementById('captureButton').style.display = 'none';

        // Enable "Take Another Photo" button after photo is taken
        document.getElementById('takeAnotherBtn').style.display = 'inline-block';

        // Set photoTaken flag to true
        photoTaken = true;

        // Replace the "Take a Photo" button with the captured image
        const takePhotoButton = document.querySelector('button[data-bs-toggle="modal"]');
        takePhotoButton.style.display = 'none'; // Hide the "Take a Photo" button
        const imageButton = document.createElement('button');
        imageButton.classList.add('btn', 'btn-outline-secondary', 'btn-custom');
        imageButton.setAttribute('data-bs-toggle', 'modal');
        imageButton.setAttribute('data-bs-target', '#imagePreviewModal');
        imageButton.innerHTML = `<img src="${imageUrl}" alt="Captured Image" class="img-fluid" />`;
        takePhotoButton.parentElement.appendChild(imageButton);
    }

    // Convert the base64 image to a File object
    function dataURLtoFile(dataURL, filename) {
        const [meta, base64Data] = dataURL.split(',');
        const byteCharacters = atob(base64Data);
        const byteArrays = [];
        for (let offset = 0; offset < byteCharacters.length; offset += 1024) {
            const slice = byteCharacters.slice(offset, offset + 1024);
            const byteNumbers = Array.from(slice).map(c => c.charCodeAt(0));
            const byteArray = new Uint8Array(byteNumbers);
            byteArrays.push(byteArray);
        }
        return new File(byteArrays, filename, { type: 'image/png' });
    }

    // Open the modal for image preview
    $('#imagePreviewModal').on('show.bs.modal', function () {
        const capturedImageSrc = document.getElementById('capturedImage').src;
        document.getElementById('imagePreview').src = capturedImageSrc;
    });

    // Take another photo
    function takeAnotherPhoto() {
        const photoPreview = document.getElementById('photoPreview');
        const captureButton = document.getElementById('captureButton');
        const takeAnotherBtn = document.getElementById('takeAnotherBtn');
        const videoContainer = document.getElementById('video');
        const captureOptions = document.getElementById('captureOptions');
        const takePhotoButton = document.querySelector('button[data-bs-toggle="modal"]');

        // Reset the UI for another photo
        photoPreview.style.display = 'none';
        captureButton.style.display = 'inline-block';
        captureOptions.style.display = 'none';
        takeAnotherBtn.style.display = 'none';
        videoContainer.style.display = 'block';
        takePhotoButton.style.display = 'block'; // Show the "Take a Photo" button again

        // Reset files in the input
        const uploadImage = document.getElementById('uploadImage');
        uploadImage.value = '';

        // Enable the capture button
        photoTaken = false;

        function openTab(event, tabId) {
            // Remove active class from all tabs and content
            document.querySelectorAll('.tab').forEach(tab => tab.classList.remove('active'));
            document.querySelectorAll('.tab-content').forEach(content => content.classList.remove('active'));

            // Add active class to clicked tab and corresponding content
            event.currentTarget.classList.add('active');
            document.getElementById(tabId).classList.add('active');
        }
    }
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
