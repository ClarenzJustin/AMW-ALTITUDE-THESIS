<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Car Register</title>
    <style>
        /* Basic styling */
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            background-color: #f9f9f9;
        }

        /* Header and title */
        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 15px;
            background-color: white;
            box-shadow: 0 4px 2px -2px gray;
        }

        .header h1 {
            font-size: 20px;
            color: #007bff;
        }

        .header button {
            background: none;
            border: none;
            font-size: 18px;
            color: #f00;
            cursor: pointer;
        }

        /* Search bar */
        .search-bar {
            display: flex;
            align-items: center;
            margin: 15px;
            background-color: #fff;
            border-radius: 10px;
            padding: 10px;
            box-shadow: 0px 2px 5px rgba(0, 0, 0, 0.1);
        }

        .search-bar input {
            border: none;
            width: 100%;
            font-size: 16px;
            padding: 10px;
            outline: none;
        }

        .search-bar i {
            font-size: 18px;
            color: #ccc;
            margin-right: 10px;
        }

        /* Car model list */
        .model-list {
            list-style-type: none;
            padding: 0;
            margin: 0;
        }

        .model-list li {
            background-color: white;
            padding: 15px;
            border-bottom: 1px solid #eee;
            font-size: 16px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .model-list li:hover {
            background-color: #f1f1f1;
        }

        .model-list li i {
            font-size: 16px;
            color: #007bff;
        }
    </style>
</head>
<body>

    <!-- Header section with back and cancel buttons -->
    <div class="header">
        <button onclick="window.history.back();">
            <i class="fas fa-arrow-left"></i>
        </button>
        <h1>Which Vehicle Model?</h1>
        <button onclick="window.location.href='homepage.php'">Cancel</button>
    </div>

    <!-- Search bar -->
    <div class="search-bar">
        <i class="fas fa-search"></i>
        <input type="text" id="search-bar" placeholder="Search Model" onkeyup="filterModels()">
    </div>

    <!-- Car model list -->
    <ul id="model-list" class="model-list">
        <!-- Dynamic vehicle model list -->
    </ul>

    <script>
        // API URL
        const apiUrl = "https://public.opendatasoft.com/api/records/1.0/search/?dataset=all-vehicles-model&q=&rows=50";

        // Fetch data from the API
        function fetchCarModels() {
            fetch(apiUrl)
                .then(response => response.json())
                .then(data => {
                    displayCarModels(data.records);
                })
                .catch(error => console.error('Error fetching data:', error));
        }

        // Display vehicle models in the list
        function displayCarModels(models) {
            const modelList = document.getElementById('model-list');
            modelList.innerHTML = "";  // Clear the list

            models.forEach(record => {
                const model = record.fields.model || "Unknown Model"; // Check if model exists in the record
                const li = document.createElement('li');
                li.innerHTML = ${model} <i class="fas fa-chevron-right"></i>;
                modelList.appendChild(li);
            });
        }

        // Filter vehicle models based on the search input
        function filterModels() {
            const searchInput = document.getElementById('search-bar').value.toLowerCase();
            const modelList = document.getElementById('model-list');
            const models = modelList.getElementsByTagName('li');

            for (let i = 0; i < models.length; i++) {
                const model = models[i].innerText.toLowerCase();
                if (model.includes(searchInput)) {
                    models[i].style.display = "";
                } else {
                    models[i].style.display = "none";
                }
            }
        }

        // Initialize vehicle model list on page load
        window.onload = function() {
            fetchCarModels();  // Fetch and display car models from the API
        };
    </script>

    <!-- Add Font Awesome for icons (optional) -->
    <script src="https://kit.fontawesome.com/a076d05399.js"></script>

</body>
</html>