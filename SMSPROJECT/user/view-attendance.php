<?php
session_start();
include('includes/dbconnection.php');

$studentId = $_SESSION['sturecmsuid'];

// Total attendance
$sql = "SELECT COUNT(*) as total FROM tblattendance WHERE studentId = :studentId";
$query = $dbh->prepare($sql);
$query->bindParam(':studentId', $studentId, PDO::PARAM_INT);
$query->execute();
$total = $query->fetch(PDO::FETCH_OBJ)->total;

// Present count
$sql2 = "SELECT COUNT(*) as present FROM tblattendance WHERE studentId = :studentId AND attendanceStatus = 'Present'";
$query2 = $dbh->prepare($sql2);
$query2->bindParam(':studentId', $studentId, PDO::PARAM_INT);
$query2->execute();
$present = $query2->fetch(PDO::FETCH_OBJ)->present;

$absent = $total - $present;

$percentage = 0;
if ($total > 0) {
    $percentage = round(($present / $total) * 100, 2);
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>View Attendance</title>
    <link rel="stylesheet" href="css/style.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>
    <div class="container">
        <h2>My Attendance</h2>

        <?php if($total > 0): ?>
            <p><strong>Total Classes:</strong> <?php echo $total; ?></p>
            <p><strong>Present:</strong> <?php echo $present; ?></p>
            <p><strong>Absent:</strong> <?php echo $absent; ?></p>
            <p><strong>Attendance Percentage:</strong> <?php echo $percentage; ?>%</p>

            <?php if($percentage < 75): ?>
                <p style="color:red; font-weight:bold;">⚠ Your attendance is below 75%! Please attend more classes.</p>
            <?php endif; ?>

            <!-- Attendance Chart -->
            <canvas id="attendanceChart" style="max-width: 400px; margin-top:20px;"></canvas>
            <script>
                const ctx = document.getElementById('attendanceChart');
                new Chart(ctx, {
                    type: 'doughnut',
                    data: {
                        labels: ['Present', 'Absent'],
                        datasets: [{
                            data: [<?php echo $present; ?>, <?php echo $absent; ?>],
                            backgroundColor: ['#4CAF50', '#F44336'],
                            borderWidth: 1
                        }]
                    },
                    options: {
                        plugins: {
                            legend: {
                                position: 'bottom',
                            }
                        }
                    }
                });
            </script>
        <?php else: ?>
            <p>No attendance records found yet.</p>
        <?php endif; ?>
    </div>
</body>
</html>
