<!DOCTYPE html>
<html>
<head>
    <title>Student Dashboard</title>
    <link rel="stylesheet" href="../css/style.css"> <!-- Link to your CSS file -->
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f9f9f9;
            margin: 0;
            padding: 0;
        }
        .topbar {
            background: #f0f0f0;
            padding: 10px 20px;
            overflow: hidden;
        }
        .topbar .left {
            float: left;
            font-weight: bold;
        }
        .topbar .right {
            float: right;
        }
        .topbar .right a {
            padding: 8px 12px;
            background: red;
            color: white;
            text-decoration: none;
            border-radius: 4px;
        }
        .container {
            padding: 20px;
        }
    </style>

   <script src="../js/script.js" defer></script> 
</head>
<body>
    <!-- Top navigation bar -->
    <div class="topbar">
        <div class="left">Student Dashboard</div>
        <div class="right">
            <a href="../logout.php">Logout</a>
        </div>
        <div style="clear: both;"></div>
    </div>

    <div class="container">
