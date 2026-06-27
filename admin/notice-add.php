<?php
session_start();
include('includes/dbconnection.php'); // PDO connection

// Check admin session
if (!isset($_SESSION['adminid'])) {
    header('Location: login.php');
    exit();
}

// Handle form submission
if (isset($_POST['submit'])) {
    $title = trim($_POST['title']);
    $description = trim($_POST['description']);

    if (!empty($title) && !empty($description)) {
        $sql = "INSERT INTO notices (title, description, created_at) 
                VALUES (:title, :description, NOW())";
        $query = $dbh->prepare($sql);
        $query->bindParam(':title', $title, PDO::PARAM_STR);
        $query->bindParam(':description', $description, PDO::PARAM_STR);

        if ($query->execute()) {
            $success = "✅ Notice added successfully!";
        } else {
            $error = "❌ Something went wrong. Please try again.";
        }
    } else {
        $error = "❌ Please fill in all fields.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Add Notice</title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<style>
body {
    font-family: Arial, sans-serif;
    margin:0;
    display:flex;
    justify-content:center;
    align-items:center;
    min-height:100vh;
    background: linear-gradient(-45deg, #667eea, #764ba2, #764ba2, #667eea);
    background-size: 400% 400%;
    animation: gradientBG 15s ease infinite;
}

@keyframes gradientBG {
    0% {background-position:0% 50%;}
    50% {background-position:100% 50%;}
    100% {background-position:0% 50%;}
}

.form-container {
    background:#fff;
    padding:40px;
    border-radius:20px;
    width:450px;
    text-align:center;
    box-shadow:0 6px 20px rgba(0,0,0,0.15);
}

h2 { color:#764ba2; margin-bottom:25px; }

input[type="text"], textarea {
    width:90%;
    padding:12px;
    margin:10px 0;
    border:1px solid #ccc;
    border-radius:10px;
    font-size:16px;
    outline:none;
}

textarea { min-height:120px; }

button {
    width:90%;
    padding:12px;
    background:#764ba2;
    color:#fff;
    font-size:18px;
    border:none;
    border-radius:10px;
    cursor:pointer;
    margin-top:15px;
    transition:0.3s;
}

button:hover { background:#5e3ea0; }

.message { padding:10px; margin-bottom:10px; border-radius:5px; font-weight:bold; }
.success { background:#e6ffe6; color:#2e7d32; }
.error { background:#ffe6e6; color:#c62828; }

.back-btn {
    display:inline-block;
    margin-top:15px;
    text-decoration:none;
    color:#fff;
    background:#764ba2;
    padding:10px 20px;
    border-radius:6px;
    font-weight:bold;
    transition:0.3s;
}

.back-btn:hover { background:#5e3ea0; }
</style>
</head>
<body>

<div class="form-container">
    <h2><i class="fas fa-bullhorn"></i> Add New Notice</h2>

    <?php if (!empty($success)) echo "<div class='message success'>$success</div>"; ?>
    <?php if (!empty($error)) echo "<div class='message error'>$error</div>"; ?>

    <form method="post">
        <input type="text" name="title" placeholder="Enter Notice Title" required>
        <textarea name="description" placeholder="Write notice details here..." required></textarea>
        <button type="submit" name="submit"><i class="fas fa-plus-circle"></i> Add Notice</button>
    </form>

    <a class="back-btn" href="dashboard.php"><i class="fas fa-arrow-left"></i> Back to Dashboard</a>
</div>

</body>
</html>
