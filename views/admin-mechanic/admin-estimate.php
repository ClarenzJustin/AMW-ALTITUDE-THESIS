<?php
session_start();
include('vendor/inc/config.php');
include('vendor/inc/checklogin.php');
check_login();
$aid = $_SESSION['a_id'];

// Handle PDF Upload
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['pdf_file'])) {
    $estimate_id = $_POST['estimate_id'];
    $pdf_file = $_FILES['pdf_file'];

    if ($pdf_file['error'] === UPLOAD_ERR_OK) {
        $pdf_data = file_get_contents($pdf_file['tmp_name']);
        $stmt = $mysqli->prepare("UPDATE estimates SET pdf = ?, Status = 'Done' WHERE Estimate_ID = ?");
        $stmt->bind_param('bi', $pdf_data, $estimate_id);
        $stmt->send_long_data(0, $pdf_data);
        if ($stmt->execute()) {
            echo "<script>showSuccessModal($estimate_id);</script>";
        } else {
            echo "<script>alert('Error uploading PDF. Please try again.');</script>";
        }
    } else {
        echo "<script>alert('Error uploading PDF file.');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<?php include('vendor/inc/head.php'); ?>
<body id="page-top">

<?php include("vendor/inc/nav.php"); ?>

<div id="wrapper">
    <!-- Sidebar -->
    <?php include('vendor/inc/sidebar.php'); ?>

    <div id="content-wrapper">
        <div class="container-fluid">
            <!-- Breadcrumbs-->
            <ol class="breadcrumb">
                <li class="breadcrumb-item">
                    <a href="#">Estimates</a>
                </li>
                <li class="breadcrumb-item active">Requests</li>
            </ol>

            <!--Bookings-->
            <div class="card mb-3">
                <div class="card-header">
                    <i class="fas fa-table"></i> Estimations
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                            <thead>
                            <tr>
                                <th>Car Owner</th>
                                <th>Brand and Model</th>
                                <th>Description</th>
                                <th>Image</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                            </thead>
                            <tbody>
                            <?php
                            $ret = "SELECT * FROM estimates";
                            $stmt = $mysqli->prepare($ret);
                            $stmt->execute();
                            $res = $stmt->get_result();
                            $cnt = 1;
                            while ($row = $res->fetch_object()) {
                                // Retrieve Car Owner's First Name and Last Name
                                $carOwnerQuery = "SELECT F_Name, L_Name FROM car_owner_credentials WHERE CarOwner_ID = ?";
                                $carOwnerStmt = $mysqli->prepare($carOwnerQuery);
                                $carOwnerStmt->bind_param('i', $row->CarOwner_ID);
                                $carOwnerStmt->execute();
                                $carOwnerRes = $carOwnerStmt->get_result();
                                $carOwner = $carOwnerRes->fetch_object();
                                
                                // Check if image data is available and convert it to base64
                                $image_mime_type = 'image/jpeg';
                                $base64_image = !empty($row->Image) ? base64_encode($row->Image) : '';
                                ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($carOwner->F_Name . ' ' . $carOwner->L_Name); ?></td>
                                    <td><?php echo htmlspecialchars($row->Brand_Model); ?></td>
                                    <td><?php echo htmlspecialchars($row->Description); ?></td>
                                    <td>
                                        <?php if (!empty($base64_image) && $row->Status !== 'Done') { ?>
                                            <button class="btn btn-primary btn-sm" onclick="viewImage('<?php echo $base64_image; ?>', <?php echo $row->Estimate_ID; ?>)">View</button>
                                        <?php } else { ?>
                                            <span>Already Viewed</span>
                                        <?php } ?>
                                    </td>
                                    <td id="status-<?php echo $row->Estimate_ID; ?>"><?php echo htmlspecialchars($row->Status); ?></td>
                                    <td>
                                        <form method="post" enctype="multipart/form-data" onsubmit="return validateUpload(<?php echo $row->Estimate_ID; ?>)">
                                            <input type="hidden" name="estimate_id" value="<?php echo htmlspecialchars($row->Estimate_ID); ?>">
                                            <input type="file" name="pdf_file" accept="application/pdf" required id="file-<?php echo $row->Estimate_ID; ?>" disabled>
                                            <button type="submit" class="btn btn-primary btn-sm" id="upload-button-<?php echo $row->Estimate_ID; ?>" disabled>Upload</button>
                                        </form>
                                    </td>
                                </tr>
                                <?php
                                $cnt++;
                            }
                            ?>
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="card-footer small text-muted"></div>
            </div>
        </div>
        <!-- /.container-fluid -->

        <!-- Footer -->
        <?php include("vendor/inc/footer.php"); ?>
    </div>
</div>
<!-- /#wrapper -->

<!-- Scroll to Top Button-->
<a class="scroll-to-top rounded" href="#page-top">
    <i class="fas fa-angle-up"></i>
</a>

    <!-- Logout Modal-->
    <?php include('vendor/inc/logoutModal.php');?>

    <!-- Bootstrap core JavaScript-->
    <script src="vendor/jquery/jquery.min.js"></script>
    <script src="vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
    <script src="vendor/jquery-easing/jquery.easing.min.js"></script>
    <script src="vendor/chart.js/Chart.min.js"></script>
    <script src="vendor/datatables/jquery.dataTables.js"></script>
    <script src="vendor/datatables/dataTables.bootstrap4.js"></script>
    <script src="vendor/js/sb-admin.min.js"></script>
    <script src="vendor/js/demo/datatables-demo.js"></script>
    <script src="vendor/js/book-admin.js"></script>
    <script>
    let hasViewedImage = {};
    let hasGeneratedPDF = {};

    function viewImage(base64Image, estimateID) {
        const modal = document.createElement('div');
        modal.style.position = 'fixed';
        modal.style.top = '0';
        modal.style.left = '0';
        modal.style.width = '100%';
        modal.style.height = '100%';
        modal.style.backgroundColor = 'rgba(0, 0, 0, 0.8)';
        modal.style.display = 'flex';
        modal.style.justifyContent = 'center';
        modal.style.alignItems = 'center';
        modal.style.zIndex = '1000';

        const contentContainer = document.createElement('div');
        contentContainer.style.backgroundColor = 'white';
        contentContainer.style.padding = '20px';
        contentContainer.style.display = 'flex';
        contentContainer.style.flexDirection = 'row';
        contentContainer.style.gap = '20px';
        contentContainer.style.width = '800px';
        contentContainer.style.maxWidth = '90%';
        contentContainer.style.height = '600px'; // Set fixed height to prevent adjustment
        contentContainer.style.overflowY = 'auto'; // Make it scrollable

        const imageContainer = document.createElement('div');
        imageContainer.style.display = 'flex';
        imageContainer.style.justifyContent = 'flex-start';
        imageContainer.style.alignItems = 'flex-start';
        imageContainer.style.width = '250px';
        imageContainer.style.height = '250px';

        const image = new Image();
        image.src = 'data:image/jpeg;base64,' + base64Image;
        image.style.width = '250px';
        image.style.height = '250px';
        image.style.border = '5px solid black';
        image.style.objectFit = 'contain';

        imageContainer.appendChild(image);

        const form = document.createElement('form');
        form.style.flexGrow = '1';
        form.style.width = '100%';
        form.onsubmit = function(event) {
            event.preventDefault();
            generatePDF(estimateID);
        };
        form.innerHTML = `
            <div>
                <label for="description">Description:</label>
                <textarea id="description" class="form-control" rows="3" required></textarea>
            </div>
            <div class="mt-3" id="parts-container">
                <div class="part-entry">
                    <label for="part-name">Part Name:</label>
                    <input type="text" class="form-control part-name" required>
                    <label for="price" class="mt-2">Price:</label>
                    <input type="number" class="form-control price" oninput="calculateTotal()" required>
                </div>
            </div>
            <button type="button" class="btn btn-success mt-3" onclick="addPart()">Add Another Part</button>
            <div class="mt-3">
                <label for="total-cost">Total Cost:</label>
                <input type="text" id="total-cost" class="form-control" readonly>
            </div>
            <button type="submit" class="btn btn-primary mt-3" style="margin-top: 20px; border-radius: 8px;">Submit</button>
            <div style="margin-bottom: 200px;"></div> <!-- Added more space at the bottom for scrolling -->
        `;

        const closeButton = document.createElement('button');
        closeButton.innerText = '×';
        closeButton.style.position = 'absolute';
        closeButton.style.top = '10px';
        closeButton.style.right = '10px';
        closeButton.style.padding = '10px';
        closeButton.style.backgroundColor = '#f44336';
        closeButton.style.color = 'white';
        closeButton.style.border = 'none';
        closeButton.style.cursor = 'pointer';
        closeButton.style.fontSize = '24px';
        closeButton.onclick = function() {
            document.body.removeChild(modal);
        };

        contentContainer.appendChild(imageContainer);
        contentContainer.appendChild(form);
        modal.appendChild(contentContainer);
        modal.appendChild(closeButton);
        document.body.appendChild(modal);

        // Mark image as viewed
        hasViewedImage[estimateID] = true;
        enableUpload(estimateID);
    }

    function addPart() {
        const partsContainer = document.getElementById('parts-container');
        const newPart = document.createElement('div');
        newPart.classList.add('part-entry');
        newPart.innerHTML = `
            <label for="part-name">Part Name:</label>
            <input type="text" class="form-control part-name">
            <label for="price" class="mt-2">Price:</label>
            <input type="number" class="form-control price" oninput="calculateTotal()">
        `;
        partsContainer.appendChild(newPart);
    }

    function calculateTotal() {
        const prices = document.querySelectorAll('.price');
        let total = 0;
        prices.forEach(priceInput => {
            const price = parseFloat(priceInput.value);
            if (!isNaN(price)) {
                total += price;
            }
        });
        document.getElementById('total-cost').value = '₱' + total;
    }

    function generatePDF(estimateID) {
        const description = document.getElementById('description').value;
        const parts = document.querySelectorAll('.part-entry');
        const totalCost = document.getElementById('total-cost').value;

        let partDetails = '<table border="1" style="width:100%; border-collapse: collapse;">';
        partDetails += '<thead><tr><th>Part</th><th>Name</th><th>Price</th></tr></thead><tbody>';
        parts.forEach((part, index) => {
            const partName = part.querySelector('.part-name').value;
            const price = part.querySelector('.price').value;
            partDetails += `<tr><td>Part ${index + 1}</td><td>${partName}</td><td>₱${price}</td></tr>`;
        });
        partDetails += `</tbody></table><div style="position: absolute; bottom: 20px; right: 20px;"><strong>DIANA JOY SUMEG-ANG</strong><br>SECRETARY</div>`;

        const logoPath = 'vendor/image/autobartsinvoice.jpg';
        const currentDate = new Date().toLocaleDateString();
        const pdfContent = `
            <div style="display: flex; align-items: flex-start;">
                <div style="margin-right: 20px; flex-shrink: 0; align-self: flex-start;">
                    <img src="${logoPath}" alt="AutoBarts Logo" style="width: 350px; height: auto; margin-bottom: 5px;">
                    <div style="font-size: 14px;">
                        <p>#7 Upper P. Burgos Street<br>
                        Baguio City, Philippines<br>
                        0917-553-6089 / 0998-881-7827<br>
                        (074) 442 - 32 - 62</p>
                    </div>
                </div>
                <div style="text-align: center; flex-grow: 1;">
                    <h2>QUOTATION</h2>
                    <p>Date: ${currentDate}</p>
                </div>
            </div>
            <div>
                <strong>Description:</strong><br>
                <p>${description}</p>
            </div>
            <div>
                <strong>Parts:</strong><br>
                ${partDetails}
            </div>
            <div style="margin-top: 20px;">
                <strong>Total Cost:</strong> ${totalCost}
            </div>
            <div style="margin-top: 20px;">
                <strong>Disclaimer:</strong>
                <p>Estimates generated by Autobarts will only have reference to the photo and description
                that you will be submitting. Prices may vary and can change once the issue is properly diagnosed</p>
            </div>
        `;

        const pdfWindow = window.open('', '', 'width=800,height=600');
        pdfWindow.document.write('<html><head><title></title></head><body>' + pdfContent + '</body></html>');
        pdfWindow.document.close();
        pdfWindow.print();

        hasGeneratedPDF[estimateID] = true;
        enableUpload(estimateID);
    }

    function validateUpload(estimateID) {
        if (!hasViewedImage[estimateID] || !hasGeneratedPDF[estimateID]) {
            alert('Please view the image and generate a PDF before uploading.');
            return false;
        }
        return true;
    }

    function enableUpload(estimateID) {
        if (hasViewedImage[estimateID] && hasGeneratedPDF[estimateID]) {
            document.getElementById(`file-${estimateID}`).disabled = false;
            document.getElementById(`upload-button-${estimateID}`).disabled = false;
        }
    }

    function uploadPDF(estimateID) {
        const fileInput = document.getElementById(`file-${estimateID}`);
        if (fileInput.files.length === 0) {
            alert('Please select a PDF file to upload.');
            return;
        }

        const formData = new FormData();
        formData.append('estimate_id', estimateID);
        formData.append('pdf_file', fileInput.files[0]);

        fetch('', {
            method: 'POST',
            body: formData
        })
        .then(response => response.text())
        .then(data => {
            if (data.includes('PDF uploaded successfully')) {
                showSuccessModal(estimateID);
                document.getElementById(`status-${estimateID}`).innerText = 'Done';
            } else {
                alert('Error uploading PDF. Please try again.');
            }
        })
        .catch(error => {
            alert('Error uploading PDF: ' + error.message);
        });
    }

    function showSuccessModal(estimateID) {
        const modal = document.createElement('div');
        modal.style.position = 'fixed';
        modal.style.top = '0';
        modal.style.left = '0';
        modal.style.width = '100%';
        modal.style.height = '100%';
        modal.style.backgroundColor = 'rgba(0, 0, 0, 0.8)';
        modal.style.display = 'flex';
        modal.style.justifyContent = 'center';
        modal.style.alignItems = 'center';
        modal.style.zIndex = '1000';

        const contentContainer = document.createElement('div');
        contentContainer.style.backgroundColor = 'white';
        contentContainer.style.padding = '30px';
        contentContainer.style.borderRadius = '8px';
        contentContainer.style.textAlign = 'center';

        const checkMark = document.createElement('div');
        checkMark.innerHTML = '✔';
        checkMark.style.fontSize = '48px';
        checkMark.style.color = 'green';
        contentContainer.appendChild(checkMark);

        const message = document.createElement('p');
        message.innerText = 'PDF uploaded successfully.';
        message.style.marginTop = '20px';
        contentContainer.appendChild(message);

        const okButton = document.createElement('button');
        okButton.innerText = 'OK';
        okButton.style.marginTop = '20px';
        okButton.style.padding = '10px 20px';
        okButton.style.backgroundColor = '#4CAF50';
        okButton.style.color = 'white';
        okButton.style.border = 'none';
        okButton.style.borderRadius = '5px';
        okButton.style.cursor = 'pointer';
        okButton.onclick = function() {
            document.body.removeChild(modal);
        };

        contentContainer.appendChild(okButton);
        modal.appendChild(contentContainer);
        document.body.appendChild(modal);
    }
</script>

</body>
</html>
