<?php
session_start();
include('includes/dbconnection.php');

// Check if student is logged in
if (!isset($_SESSION['student_id'])) {
    header("Location: login.php");
    exit();
}

$student_id = $_SESSION['student_id'];

// Fetch leave requests for this student
$sql = "SELECT * FROM leave_requests WHERE student_id = :student_id ORDER BY created_at DESC";
$stmt = $dbh->prepare($sql);
$stmt->bindParam(':student_id', $student_id);
$stmt->execute();
$leaves = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>My Leave Requests</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body {
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    background: linear-gradient(-45deg, #667eea, #764ba2, #764ba2, #667eea);
    background-size: 400% 400%;
    animation: gradientBG 15s ease infinite;
    min-height: 100vh;
    padding: 20px;
}

@keyframes gradientBG {
    0% { background-position: 0% 50%; }
    50% { background-position: 100% 50%; }
    100% { background-position: 0% 50%; }
}

.container {
    max-width: 900px;
    margin: auto;
    background: rgba(255,255,255,0.95);
    padding: 30px;
    border-radius: 12px;
    box-shadow: 0 8px 25px rgba(0,0,0,0.2);
}

h2 { text-align: center; margin-bottom: 30px; color: #4e54c8; }

.status-pending { background: #ff9800; color: #fff; padding: 4px 8px; border-radius: 5px; font-weight: bold; }
.status-approved { background: #4CAF50; color: #fff; padding: 4px 8px; border-radius: 5px; font-weight: bold; }
.status-rejected { background: #f44336; color: #fff; padding: 4px 8px; border-radius: 5px; font-weight: bold; }

.back-button { text-align: center; margin-top: 20px; }
.back-button a {
    text-decoration: none;
    background: #667eea;
    color: white;
    padding: 10px 20px;
    border-radius: 8px;
    font-weight: 600;
}
.back-button a:hover { background: #5a67d8; }
.alert { font-size: 14px; }
</style>
</head>
<body>

<div class="container">

    <h2>My Leave Requests</h2>

    <!-- Display success/error messages -->
    <?php if (isset($_SESSION['success'])): ?>
        <div class="alert alert-success"><?= $_SESSION['success']; unset($_SESSION['success']); ?></div>
    <?php endif; ?>
    <?php if (isset($_SESSION['error'])): ?>
        <div class="alert alert-danger"><?= $_SESSION['error']; unset($_SESSION['error']); ?></div>
    <?php endif; ?>

    <?php if (count($leaves) > 0): ?>
        <table class="table table-bordered table-striped">
            <thead>
                <tr>
                    <th>Start Date</th>
                    <th>End Date</th>
                    <th>Reason</th>
                    <th>Status</th>
                    <th>Submitted On</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($leaves as $leave): ?>
                <tr>
                    <td><?= htmlspecialchars($leave['start_date']); ?></td>
                    <td><?= htmlspecialchars($leave['end_date']); ?></td>
                    <td><?= htmlspecialchars($leave['reason']); ?></td>
                    <td>
                        <span class="status-<?= strtolower($leave['status']); ?>">
                            <?= htmlspecialchars($leave['status']); ?>
                        </span>
                    </td>
                    <td><?= htmlspecialchars($leave['created_at']); ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php else: ?>
        <p>No leave requests submitted yet.</p>
    <?php endif; ?>

    <div class="back-button">
        <a href="dashboard.php">← Back to Dashboard</a>
    </div>

</div>

</body>
</html>

