<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Car Register</title>
    <link rel="stylesheet" href="../assets/css/styles.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css"> 
</head>
<body class="carModel-body">
    <div class="model-header">
        <button onclick="window.history.back();">
            <i class="fas fa-arrow-left"></i>
        </button>
        <h1>Which Vehicle Model?</h1>
        <button onclick="window.location.href='homepage.php'">Cancel</button>
    </div>

    <div class="model-search-bar">
        <i class="fas fa-search"></i>
        <input type="text" id="search-bar" placeholder="Search Model" onkeyup="filterModels()">
    </div>

    <ul id="model-list" class="model-list">
    </ul>

    <script src="..\assets\js\carModel.js"></script> 
    <script src="https://kit.fontawesome.com/a076d05399.js"></script> 
</body>
</html>
