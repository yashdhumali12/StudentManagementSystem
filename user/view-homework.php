<?php
session_start();
include('includes/dbconnection.php');

if (!isset($_SESSION['student_id'])) {
    header("Location: login.php");
    exit();
}

$class_id = $_SESSION['student_class_id'];  // Make sure you set this during login
$student_name = $_SESSION['student_name'];

// Fetch homework for this student's class
$sql = "SELECT h.homework_text, h.assigned_at, c.class_name
        FROM tblhomework h
        JOIN classes c ON h.class_id = c.id
        WHERE h.class_id = :class_id
        ORDER BY h.assigned_at DESC";
$query = $dbh->prepare($sql);
$query->bindParam(':class_id', $class_id, PDO::PARAM_INT);
$query->execute();
$homeworks = $query->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Your Homework</title>
<style>
body {
    font-family:'Segoe UI', sans-serif;
    display:flex;
    justify-content:center;
    align-items:center;
    min-height:100vh;
    margin:0;
    background: linear-gradient(-45deg, #667eea, #764ba2, #764ba2, #667eea);
    background-size: 400% 400%;
    animation: gradientBG 15s ease infinite;
}
@keyframes gradientBG {
    0% {background-position:0% 50%;}
    50% {background-position:100% 50%;}
    100% {background-position:0% 50%;}
}
.container {
    width:600px;
    background:#fff;
    padding:30px;
    border-radius:12px;
    box-shadow:0 5px 15px rgba(0,0,0,0.1);
}
h2,h3 { text-align:center; color:#333; }
ul { list-style:none; padding:0; }
li { background:#eaf4fc; margin:10px 0; padding:12px; border-radius:6px; }
.logout {
    display:block;
    width:150px;
    margin:20px auto;
    text-align:center;
    background:#e53935;
    color:#fff;
    padding:10px;
    border-radius:6px;
    text-decoration:none;
}
.logout:hover { background:#c62828; }
.no-homework { text-align:center; color:#555; margin-top:15px; }
</style>
</head>
<body>
<div class="container">
    <h2>Welcome, <?= htmlspecialchars($student_name) ?>!</h2>
    <h3>Your Assigned Homework (Class: <?= htmlspecialchars($homeworks[0]['class_name'] ?? '') ?>)</h3>

    <?php if (!empty($homeworks)): ?>
        <ul>
            <?php foreach($homeworks as $hw): ?>
                <li>
                    <?= htmlspecialchars($hw['homework_text']) ?><br>
                    <small>📅 <?= htmlspecialchars($hw['assigned_at']) ?></small>
                </li>
            <?php endforeach; ?>
        </ul>
    <?php else: ?>
        <p class="no-homework">No homework assigned yet for your class.</p>
    <?php endif; ?>

    <a class="logout" href="logout.php">Logout</a>
</div>
</body>
</html>
