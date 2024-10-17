<?php
require('../core/sessionValidation.php');
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Request a Service</title>
    <style>
        /* General styles */
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            background-color: #f5f5f5;
        }

        h1 {
            text-align: center;
            color: #fff;
            background-color: #0052cc;
            padding: 20px 0;
            margin: 0;
        }

        .subtitle {
            text-align: center;
            color: #333;
            margin: 10px 0;
            font-size: 16px;
        }

        .container {
            padding: 20px;
        }

        .services-grid {
            display: flex;
            flex-wrap: wrap;
            justify-content: space-around;
        }

        .service-card {
            background-color: #0052cc;
            color: #fff;
            text-align: center;
            border-radius: 8px;
            width: 45%;
            margin: 10px 0;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
            border: none;
            cursor: pointer;
            transition: background-color 0.3s ease;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            padding: 10px;
        }

        .service-card:hover {
            background-color: #003d99;
        }

        .service-card img {
            width: 100%;
            height: 150px;
            object-fit: cover;
            border-top-left-radius: 8px;
            border-top-right-radius: 8px;
        }

        .service-content {
            flex-grow: 1;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .service-title {
            font-size: 18px;
            margin: 10px 0;
            font-weight: bold;
        }

        .service-price {
            font-size: 14px;
            margin-bottom: 10px;
        }

        /* Modal Styles */
        .modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.5);
            justify-content: center;
            align-items: center;
        }

        .modal-content {
            background-color: #ffcc00;
            padding: 20px;
            border-radius: 10px;
            width: 90%;
            max-width: 400px;
            text-align: center;
        }

        .modal-content button {
            margin: 10px;
            padding: 10px 20px;
            border: none;
            background-color: #0052cc;
            color: white;
            border-radius: 5px;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }

        .modal-content button:hover {
            background-color: #003d99;
        }

        /* Footer Styles */
        .footer {
            position: fixed;
            bottom: 0;
            width: 100%;
            background-color: #fff;
            display: flex;
            justify-content: space-around;
            padding: 10px 0;
            box-shadow: 0 -2px 5px rgba(0, 0, 0, 0.1);
        }

        .footer-button {
            display: flex;
            flex-direction: column;
            align-items: center;
            color: #333;
            text-decoration: none;
            border: none;
            background: none;
        }

        .footer-button img {
            width: 24px;
            height: 24px;
        }

        .footer-button span {
            font-size: 12px;
            margin-top: 5px;
        }
    </style>
</head>
<body>

    <!-- Header Section -->
    <h1>Request a Service</h1>
    <div class="subtitle" id="service-subtitle" style="display:none;">List of Services by AutoBarts</div>

    <!-- Services Grid -->
    <div class="container" id="service-container" style="display:none;">
        <div class="services-grid">
            <button class="service-card" onclick="proceedToService('pms')">
                <img src="https://via.placeholder.com/150" alt="PMS">
                <div class="service-content">
                    <div class="service-title">PMS</div>
                    <div class="service-price">PHP</div>
                </div>
            </button>
            <button class="service-card" onclick="proceedToService('general_overhaul')">
                <img src="https://via.placeholder.com/150" alt="General Overhaul Engine">
                <div class="service-content">
                    <div class="service-title">GENERAL OVERHAUL ENGINE</div>
                    <div class="service-price">PHP</div>
                </div>
            </button>
            <button class="service-card" onclick="proceedToService('engine_check')">
                <img src="https://via.placeholder.com/150" alt="Engine Check">
                <div class="service-content">
                    <div class="service-title">ENGINE CHECK</div>
                    <div class="service-price">PHP</div>
                </div>
            </button>
            <button class="service-card" onclick="proceedToService('car_paint_scanning')">
                <img src="https://via.placeholder.com/150" alt="Car Paint Scanning">
                <div class="service-content">
                    <div class="service-title">CAR PAINT SCANNING</div>
                    <div class="service-price">PHP</div>
                </div>
            </button>
        </div>
    </div>

    <!-- Modal for Service Mode Selection (Home or Shop) -->
    <div id="serviceModal" class="modal">
        <div class="modal-content">
            <h2>ARE YOU BOOKING FOR</h2>
            <button id="homeServiceBtn">Home Service</button>
            <button id="shopServiceBtn">shop Appointment</button>
        </div>
    </div>

    <!-- Footer Section -->
    <div class="footer">
        <button class="footer-button" onclick="window.location.href='home.php';">
            <img src="../assets/images/home.png" alt="Home">
            <span>Home</span>
        </button>
        <button class="footer-button" onclick="window.location.href='views/servRequest.php';">
            <img src="../assets/images/request.png" alt="Request">
            <span>Request</span>
        </button>
        <button class="footer-button" onclick="window.location.href='logout.php';">
            <img src="../assets/images/logout.png" alt="Logout">
            <span>Logout</span>
        </button>
    </div>

    <script>
        let selectedMode = ''; // Home or In-Shop
        let selectedService = ''; // Service type (PMS, General Overhaul, etc.)

        // Function to open the initial modal to choose Home or In-Shop service
        function openModal() {
            document.getElementById('serviceModal').style.display = 'flex';
        }

        // Close modal on outside click
        window.onclick = function(event) {
            if (event.target == document.getElementById('serviceModal')) {
                document.getElementById('serviceModal').style.display = 'none';
            }
        };

        // Service mode selection
        document.getElementById('homeServiceBtn').onclick = function() {
            selectedMode = 'home_service';
            document.getElementById('serviceModal').style.display = 'none';
            showServices();
        };

        document.getElementById('shopServiceBtn').onclick = function() {
            selectedMode = 'shop_service';
            document.getElementById('serviceModal').style.display = 'none';
            showServices();
        };

        // Show services after selecting service mode
        function showServices() {
            document.getElementById('service-container').style.display = 'block';
            document.getElementById('service-subtitle').style.display = 'block';
        }

        // Proceed to selected service page
        function proceedToService(service) {
            selectedService = service;
            window.location.href = `${selectedService}_${selectedMode}.php`;
        }

        // Trigger modal on page load
        window.onload = function() {
            openModal();
        };
    </script>

</body>
</html>
