<?php
session_start();
include('includes/dbconnection.php');

if (!isset($_SESSION['student_id'])) {
    header("Location: login.php");
    exit();
}

$class_id = $_SESSION['student_class'];

// Fetch all notices for the student's class
$sql = "SELECT * FROM notices WHERE class_id = :class_id ORDER BY created_at DESC";
$query = $dbh->prepare($sql);
$query->bindParam(':class_id', $class_id, PDO::PARAM_INT);
$query->execute();
$notices = $query->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Notice Board</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body {
    font-family: 'Segoe UI', Tahoma, sans-serif;
    background: linear-gradient(-45deg, #667eea, #764ba2, #764ba2, #667eea);
    background-size: 400% 400%;
    animation: gradientBG 15s ease infinite;
    min-height: 100vh;
    padding: 20px;
}

@keyframes gradientBG {
    0%{background-position:0% 50%}
    50%{background-position:100% 50%}
    100%{background-position:0% 50%}
}

.container {
    background-color: rgba(255,255,255,0.95);
    padding: 30px;
    border-radius: 12px;
    max-width: 900px;
    margin: auto;
    box-shadow: 0 0 20px rgba(0,0,0,0.15);
}

h2 {
    color: #4e54c8;
    text-align: center;
    margin-bottom: 30px;
}

table {
    width: 100%;
    border-collapse: collapse;
}

table th, table td {
    padding: 12px;
    border: 1px solid #ccc;
    text-align: left;
}

table th {
    background-color: #764ba2;
    color: white;
}

.back-btn {
    display: inline-block;
    margin-top: 20px;
    text-decoration: none;
    color: #667eea;
    font-weight: bold;
}
.back-btn:hover { text-decoration: underline; }
</style>
</head>
<body>

<div class="container">
    <h2>📌 Notice Board - Your Class</h2>

    <?php if(count($notices) > 0): ?>
    <table>
        <thead>
            <tr>
                <th>Title</th>
                <th>Description</th>
                <th>Posted On</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach($notices as $notice): ?>
            <tr>
                <td><?= htmlspecialchars($notice['title']) ?></td>
                <td><?= htmlspecialchars($notice['description']) ?></td>
                <td><?= htmlspecialchars($notice['created_at']) ?></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
    <?php else: ?>
        <p style="text-align:center; font-size:16px;">No notices available for your class.</p>
    <?php endif; ?>

    <a class="back-btn" href="dashboard.php">&larr; Back to Dashboard</a>
</div>

</body>
</html>
