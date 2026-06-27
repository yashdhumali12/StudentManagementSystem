<?php
session_start();
include('includes/dbconnection.php');

// Fetch attendance data grouped by student
$sql = "SELECT s.id, s.name, s.roll_no,
        COUNT(*) AS total_classes,
        SUM(CASE WHEN a.attendance_status = 'Present' THEN 1 ELSE 0 END) AS present_count
        FROM tblattendance a 
        JOIN tblstudents s ON a.student_id = s.id
        GROUP BY s.id, s.name, s.roll_no
        ORDER BY s.name ASC";

$query = $dbh->prepare($sql);
$query->execute();
$students = $query->fetchAll(PDO::FETCH_ASSOC);

// Prepare data for chart
$names = [];
$percentages = [];
foreach ($students as $stu) {
    $percentage = ($stu['total_classes'] > 0) ? round(($stu['present_count'] / $stu['total_classes']) * 100, 2) : 0;
    $names[] = $stu['name'];
    $percentages[] = $percentage;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Attendance Report</title>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            background: linear-gradient(to right, #a64ca6, #7d3bb1);
            margin: 0;
            padding: 0;
        }

        .container {
            text-align: center;
            padding: 20px;
        }

        h2 {
            color: white;
            margin: 20px 0;
            font-size: 28px;
            letter-spacing: 1px;
        }

        table {
            border-collapse: collapse;
            width: 85%;
            margin: 20px auto;
            background: white;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0px 8px 20px rgba(0, 0, 0, 0.15);
            animation: fadeIn 0.6s ease-in-out;
        }

        th {
            background-color: #7d3bb1;
            color: white;
            font-size: 14px;
            padding: 12px;
            text-transform: uppercase;
        }

        td {
            padding: 10px;
            border-bottom: 1px solid #ddd;
            text-align: center;
            font-size: 15px;
        }

        tr.low-attendance {
            background-color: #ffe5e5; /* light red */
        }

        tr.good-attendance {
            background-color: #eaf9ea; /* light green */
        }

        tr:hover {
            background-color: #f1e6fa;
            transform: scale(1.01);
            transition: 0.2s ease-in-out;
        }

        canvas {
            display: block;
            margin: 20px auto;
            max-width: 900px;
            background: white;
            padding: 15px;
            border-radius: 12px;
            box-shadow: 0px 8px 20px rgba(0, 0, 0, 0.15);
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(-20px); }
            to { opacity: 1; transform: translateY(0); }
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>📊 Student Attendance Report</h2>
        <table>
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Roll No</th>
                    <th>Total Classes</th>
                    <th>Present</th>
                    <th>Attendance %</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($students as $stu): ?>
                    <?php 
                        $percentage = ($stu['total_classes'] > 0) ? round(($stu['present_count'] / $stu['total_classes']) * 100, 2) : 0;
                        $rowClass = ($percentage < 75) ? 'low-attendance' : 'good-attendance';
                    ?>
                    <tr class="<?= $rowClass ?>">
                        <td><?= htmlentities($stu['name']) ?></td>
                        <td><?= htmlentities($stu['roll_no']) ?></td>
                        <td><?= $stu['total_classes'] ?></td>
                        <td><?= $stu['present_count'] ?></td>
                        <td><strong><?= $percentage ?>%</strong></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

        <h3 style="color:white; margin-top:30px;">Attendance Percentage Chart</h3>
        <canvas id="attendanceChart"></canvas>
    </div>

    <script>
        const ctx = document.getElementById('attendanceChart');
        new Chart(ctx, {
            type: 'bar',
            data: {
                labels: <?= json_encode($names) ?>,
                datasets: [{
                    label: 'Attendance %',
                    data: <?= json_encode($percentages) ?>,
                    backgroundColor: <?= json_encode(array_map(fn($p) => $p < 75 ? '#ff4d4d' : '#4CAF50', $percentages)) ?>
                }]
            },
            options: {
                responsive: true,
                scales: {
                    y: {
                        beginAtZero: true,
                        max: 100,
                        title: {
                            display: true,
                            text: 'Attendance Percentage (%)'
                        }
                    }
                },
                plugins: {
                    legend: {
                        display: false
                    }
                }
            }
        });
    </script>
</body>
</html>
