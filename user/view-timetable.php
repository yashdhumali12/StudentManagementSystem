<?php
session_start();
include('includes/dbconnection.php'); // PDO connection

// Check student session
if (!isset($_SESSION['student_id'])) {
    header("Location: login.php");
    exit();
}

// Get student standard
$student_standard = $_SESSION['standard'];

// Fetch the latest timetable for student's standard
try {
    $sql = "SELECT timetable_text, created_at 
            FROM timetables 
            WHERE standard = :standard 
            ORDER BY created_at DESC 
            LIMIT 1";
    $stmt = $dbh->prepare($sql);
    $stmt->bindParam(':standard', $student_standard);
    $stmt->execute();
    $result = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($result) {
        $timetable = json_decode($result['timetable_text'], true);
        $uploaded_at = $result['created_at'];
    } else {
        $timetable = [];
    }
} catch (PDOException $e) {
    $timetable = [];
}
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Your Timetable</title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<style>
body {
    font-family: Arial, sans-serif;
    background: linear-gradient(to right, #6a11cb, #2575fc);
    margin: 0;
    display: flex;
    justify-content: center;
    align-items: center;
    min-height: 100vh;
}
.container {
    background: #fff;
    padding: 20px 25px;
    border-radius: 12px;
    box-shadow: 0 8px 20px rgba(0,0,0,0.2);
    width: 450px;
}
h2 { text-align: center; color: #6a1b9a; margin-bottom: 15px; font-size: 20px; }
table { width: 100%; border-collapse: collapse; font-size: 13px; }
th, td { border: 1px solid #764ba2; padding: 6px; text-align: center; }
th { background: #764ba2; color: #fff; }
.back-btn { display: block; margin-top: 15px; text-align: center; text-decoration: none; color: #764ba2; font-weight: bold; }
.back-btn:hover { text-decoration: underline; }
.no-timetable { text-align: center; font-size: 14px; color: #c62828; margin-top: 10px; }
</style>
</head>
<body>
<div class="container">
    <h2>📅 Timetable - Standard <?= htmlspecialchars($student_standard) ?></h2>

    <?php if (!empty($timetable)) : ?>
        <p style="text-align:center; font-size:12px; color:#555;">Uploaded on: <?= htmlspecialchars($uploaded_at) ?></p>
        <table>
            <thead>
                <tr>
                    <th>Day</th>
                    <th>Subject / Activity</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($timetable as $day => $subject): ?>
                    <tr>
                        <td><?= htmlspecialchars($day) ?></td>
                        <td><?= htmlspecialchars($subject) ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php else: ?>
        <p class="no-timetable">No timetable uploaded yet for your standard.</p>
    <?php endif; ?>

    <a class="back-btn" href="dashboard.php"><i class="fas fa-arrow-left"></i> Back to Dashboard</a>
</div>
</body>
</html>
