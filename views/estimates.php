<?php
require('../core/sessionValidation.php');
require('../core/db.php');

// Set inactivity timeout duration (600 seconds = 10 minutes)
$inactivityLimit = 600;

// Check if last activity is set and if the timeout period has passed
if (isset($_SESSION['last_activity']) && (time() - $_SESSION['last_activity'] > $inactivityLimit)) {
    // Destroy session and log out user if inactive for too long
    if (isset($_SESSION['username'])) {
        $username = $_SESSION['username'];
      
        $updateStatusSQL = "UPDATE accounts SET Status = 'Offline' Where Username = ?";
        $updateStatusStmt = $conn->prepare($updateStatusSQL);
        $updateStatusStmt->bind_param("s", $username);
        $updateStatusStmt->execute();
        $updateStatusStmt->close();
    }

    session_unset();
    session_destroy();
    header("Location: ../core/logout.php"); // Redirect to logout page
    exit();
}

// Check if form is submitted
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['submitEstimation'])) {
    $carBrandModel = $_POST['carBrandModel'];
    $description = $_POST['description'];
    $status = 'Requested';

    // Fetch CarOwner_ID from the session or database
    $username = $_SESSION['username'];
    $carOwnerSQL = "SELECT CarOwner_ID FROM car_owner_credentials WHERE F_Name = ? OR L_Name = ?";
    $carOwnerStmt = $conn->prepare($carOwnerSQL);
    $carOwnerStmt->bind_param("ss", $username, $username);
    $carOwnerStmt->execute();
    $carOwnerStmt->bind_result($carOwnerID);
    $carOwnerStmt->fetch();
    $carOwnerStmt->close();

    // Handle uploaded image
    if (isset($_FILES['uploadImage']) && $_FILES['uploadImage']['error'] == UPLOAD_ERR_OK) {
        $allowedTypes = ['image/jpeg', 'image/jpg', 'image/png'];
        $imageTmpName = $_FILES['uploadImage']['tmp_name'];
        $imageName = $_FILES['uploadImage']['name'];
        $imageSize = $_FILES['uploadImage']['size'];
        $imageType = $_FILES['uploadImage']['type'];

        if (!in_array($imageType, $allowedTypes)) {
            echo "<script>alert('Error: Only JPEG, JPG, and PNG files are allowed.');</script>";
        } else {
            $imageData = file_get_contents($imageTmpName);

            // Fetch and display the user's estimations
            $username = $_SESSION['username'];
            $carOwnerSQL = "SELECT Acc_ID FROM accounts WHERE Username = ?";
            $carOwnerStmt = $conn->prepare($carOwnerSQL);
            $carOwnerStmt->bind_param("s", $username);
            $carOwnerStmt->execute();
            $carOwnerStmt->bind_result($acc_id);
            $carOwnerStmt->fetch();
            $carOwnerStmt->close();

            $getCarOwnerIdSQL = "SELECT CarOwner_ID FROM car_owner_credentials WHERE Acc_ID = ?";
            $getCarOwnerIdStmt = $conn->prepare($getCarOwnerIdSQL);
            $getCarOwnerIdStmt->bind_param("i", $acc_id);
            $getCarOwnerIdStmt->execute();
            $getCarOwnerIdStmt->bind_result($carOwnerID);
            $getCarOwnerIdStmt->fetch();
            $getCarOwnerIdStmt->close();

            // Prepare SQL to insert the data into the estimates table
            $insertSQL = "INSERT INTO estimates (CarOwner_ID, Brand_Model, Description, Image, Status) VALUES (?, ?, ?, ?, ?)";
            $stmt = $conn->prepare($insertSQL);
            $stmt->bind_param("isssb", $carOwnerID, $carBrandModel, $description, $imageData, $status);
            $stmt->send_long_data(3, $imageData);

            // Execute the query
            if ($stmt->execute()) {
                echo "<script>alert('Estimation request submitted successfully.');</script>";
                header("Location: estimates.php"); // Redirect to reload page and display header/footer again
                exit();
            } else {
                echo "<script>alert('Error: " . $stmt->error . "');</script>";
            }

            // Close the statement
            $stmt->close();
        }
    } else {
        echo "<script>alert('Error uploading the image.');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Car Estimation</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/estimates.css">
</head>
<body>
<div class="header-home">
    <img src="../assets/images/Logo2.png" alt="Logo2">
</div>
<div class="container">
    <h2 class="form-heading">Quick Inquiries</h2>
    <p class="form-subheading">Get a price estimate for your car's issues—ask Autobarts for quick answers and service details.</p>
    <p class="form-subheading">Please be noted that prices provided by Autobarts may vary based on additional issues identified in your car.</p>
    


    <!-- Initial Buttons -->
    <div id="initialButtons" class="text-center">
        <button class="btn btn-primary" onclick="showRequestForm()">Make an Inquiry</button>
        <button class="btn btn-secondary" onclick="showMyEstimations()">My Inquiries</button>
    </div>

    <!-- Request Estimation Form -->
    <form action="" method="POST" enctype="multipart/form-data" id="estimationForm" style="display: none;">
        <div class="mb-3">
            <label for="carBrandModel" class="form-label">Car Brand and Model:</label>
            <input type="text" class="form-control" id="carBrandModel" name="carBrandModel" required>
        </div>

        <div class="mb-3">
            <label for="description" class="form-label">Description:</label>
            <textarea class="form-control" id="description" name="description" rows="4" required></textarea>
        </div>

        <div class="mb-3 text-center">
            <input type="file" class="form-control btn btn-outline-secondary btn-custom" name="uploadImage" id="uploadImage" accept=".jpeg, .jpg, .png">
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

        <div class="text-center">
            <button type="submit" name="submitEstimation" class="btn btn-primary submit-btn">Submit</button>
        </div>
    </form>

    <!-- My Estimations Form -->
    <div id="myEstimations" style="display: none;">
        <h3>Your Inquiries</h3>
        <div id="estimationList">
            <?php
            // Fetch and display the user's estimations
            $username = $_SESSION['username'];
            $carOwnerSQL = "SELECT Acc_ID FROM accounts WHERE Username = ?";
            $carOwnerStmt = $conn->prepare($carOwnerSQL);
            $carOwnerStmt->bind_param("s", $username);
            $carOwnerStmt->execute();
            $carOwnerStmt->bind_result($acc_id);
            $carOwnerStmt->fetch();
            $carOwnerStmt->close();

            $getCarOwnerIdSQL = "SELECT CarOwner_ID FROM car_owner_credentials WHERE Acc_ID = ?";
            $getCarOwnerIdStmt = $conn->prepare($getCarOwnerIdSQL);
            $getCarOwnerIdStmt->bind_param("i", $acc_id);
            $getCarOwnerIdStmt->execute();
            $getCarOwnerIdStmt->bind_result($carOwnerID);
            $getCarOwnerIdStmt->fetch();
            $getCarOwnerIdStmt->close();

            $fetchEstimatesSQL = "SELECT Brand_Model, Pdf FROM estimates WHERE CarOwner_ID = ?";
            $fetchEstimatesStmt = $conn->prepare($fetchEstimatesSQL);
            $fetchEstimatesStmt->bind_param("i", $carOwnerID);
            $fetchEstimatesStmt->execute();
            $fetchEstimatesStmt->bind_result($brandModel, $pdf);

            while ($fetchEstimatesStmt->fetch()) {
                echo '<div class="estimation-item">';
                echo '<p><strong>Brand Model:</strong> ' . htmlspecialchars($brandModel) . '</p>';
                if ($pdf) {
                    echo '<a href="data:application/pdf;base64,' . base64_encode($pdf) . '" download="estimation.pdf" class="btn btn-primary">Download PDF</a>';
                }
                echo '</div><hr>';
            }

            $fetchEstimatesStmt->close();
            ?>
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
    function showRequestForm() {
        document.getElementById('initialButtons').style.display = 'none';
        document.getElementById('estimationForm').style.display = 'block';
    }

    function showMyEstimations() {
        document.getElementById('initialButtons').style.display = 'none';
        document.getElementById('myEstimations').style.display = 'block';
    }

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
    }
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
