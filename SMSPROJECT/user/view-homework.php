<?php
session_start();
include('includes/dbconnection.php');

if (!isset($_SESSION['student_id'])) {
    header("Location: login.php");
    exit();
}

$class = $_SESSION['student_class']; // e.g., 8th, 9th, 10th
$student_name = $_SESSION['student_name'];

// Fetch homework for this student's class
$sql = "SELECT homework_text, assigned_at FROM tblhomework 
        WHERE class = :class ORDER BY assigned_at DESC";
$query = $dbh->prepare($sql);
$query->bindParam(':class', $class, PDO::PARAM_STR);
$query->execute();
$homeworks = $query->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Your Homework</title>
<style>
body { font-family:'Segoe UI', sans-serif; display:flex; justify-content:center; align-items:center; min-height:100vh; background:#f4f4f4; margin:0; }
.container { width:600px; background:#fff; padding:30px; border-radius:12px; box-shadow:0 5px 15px rgba(0,0,0,0.1);}
h2,h3 { text-align:center; color:#333; }
ul { list-style:none; padding:0; }
li { background:#eaf4fc; margin:10px 0; padding:12px; border-radius:6px; }
.logout { display:block; width:150px; margin:20px auto; text-align:center; background:#e53935; color:#fff; padding:10px; border-radius:6px; text-decoration:none; }
.logout:hover { background:#c62828; }
.no-homework { text-align:center; color:#555; margin-top:15px; }
</style>
</head>
<body>
<div class="container">
    <h2>Welcome, <?= htmlspecialchars($student_name) ?>!</h2>
    <h3>Your Assigned Homework (Class: <?= htmlspecialchars($class) ?>)</h3>

    <?php if (!empty($homeworks)): ?>
        <ul>
            <?php foreach($homeworks as $hw): ?>
                <li>
                    <?= htmlspecialchars($hw['homework_text']) ?>
                    <small>Assigned At: <?= htmlspecialchars($hw['assigned_at']) ?></small>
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
