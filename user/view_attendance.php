<?php
session_start();
include('includes/dbconnection.php');

if (!isset($_SESSION['student_id'])) {
    header("Location: login.php");
    exit();
}

$studentId = $_SESSION['student_id'];

// Total attendance records
$sql = "SELECT COUNT(*) as total
        FROM tblattendance
        WHERE student_id = :studentId";

$query = $dbh->prepare($sql);
$query->bindParam(':studentId', $studentId, PDO::PARAM_INT);
$query->execute();
$result = $query->fetch(PDO::FETCH_OBJ);

$total = $result ? $result->total : 0;

// Present count
$sql2 = "SELECT COUNT(*) as present
         FROM tblattendance
         WHERE student_id = :studentId
         AND attendance_status = 'Present'";

$query2 = $dbh->prepare($sql2);
$query2->bindParam(':studentId', $studentId, PDO::PARAM_INT);
$query2->execute();
$result2 = $query2->fetch(PDO::FETCH_OBJ);

$present = $result2 ? $result2->present : 0;

$absent = $total - $present;

$percentage = 0;
if ($total > 0) {
    $percentage = round(($present / $total) * 100, 2);
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>My Attendance</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>

<div class="container mt-5">

    <h2 class="text-center mb-4">📊 My Attendance Report</h2>

    <?php if($total > 0): ?>

        <div class="card p-4">

            <p><strong>Total Classes:</strong> <?php echo $total; ?></p>

            <p><strong>Present:</strong> <?php echo $present; ?></p>

            <p><strong>Absent:</strong> <?php echo $absent; ?></p>

            <p><strong>Attendance Percentage:</strong> <?php echo $percentage; ?>%</p>

            <?php if($percentage < 75): ?>
                <div class="alert alert-danger">
                    ⚠ Your attendance is below 75%! Please attend more classes.
                </div>
            <?php endif; ?>

            <canvas id="attendanceChart"></canvas>

        </div>

        <script>
        const ctx = document.getElementById('attendanceChart');

        new Chart(ctx, {
            type: 'doughnut',
            data: {
                labels: ['Present', 'Absent'],
                datasets: [{
                    data: [<?php echo $present; ?>, <?php echo $absent; ?>]
                }]
            }
        });
        </script>

    <?php else: ?>

        <div class="alert alert-warning">
            No attendance records found.
        </div>

    <?php endif; ?>

    <a href="dashboard-user.php" class="btn btn-primary mt-3">
        ⬅ Back to Dashboard
    </a>

</div>

</body>
</html>