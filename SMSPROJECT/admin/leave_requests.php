<?php
session_start();
include('includes/dbconnection.php');

// Redirect if admin not logged in
if (!isset($_SESSION['adminid']) || strlen($_SESSION['adminid']) == 0) {
    header('Location: login.php');
    exit();
}

// Fetch all leave requests with student name
$sql = "SELECT lr.*, s.name AS StudentName 
        FROM leave_requests lr
        JOIN tblstudents s ON lr.student_id = s.id
        ORDER BY lr.created_at DESC";

$query = $dbh->prepare($sql);
$query->execute();
$results = $query->fetchAll(PDO::FETCH_OBJ);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Leave Requests</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            margin: 0;
            padding: 0;
            min-height: 100vh;
            background: linear-gradient(-45deg, #667eea, #764ba2, #764ba2, #667eea);
            background-size: 400% 400%;
            animation: gradientBG 15s ease infinite;
        }

        @keyframes gradientBG {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }

        h2 {
            text-align: center;
            color: #fff;
            margin: 30px 0;
            text-shadow: 1px 1px 4px rgba(0,0,0,0.3);
        }

        .table-container {
            max-width: 1000px;
            margin: 20px auto 50px auto;
            padding: 30px;
            background: rgba(255, 255, 255, 0.95);
            border-radius: 15px;
            box-shadow: 0 8px 25px rgba(0,0,0,0.2);
            overflow-x: auto;
        }

        table {
            border-collapse: collapse;
            width: 100%;
        }

        th, td {
            border: 1px solid #ddd;
            padding: 12px 15px;
            text-align: center;
        }

        th {
            background: #764ba2;
            color: #fff;
            font-weight: 600;
        }

        tr:nth-child(even) {
            background: #f9f9f9;
        }

        .action-links a {
            padding: 6px 12px;
            border-radius: 5px;
            margin: 0 3px;
            text-decoration: none;
            font-size: 14px;
            color: #fff;
            transition: 0.3s;
        }

        .approve-btn { background: #4CAF50; }
        .approve-btn:hover { background: #45a049; }

        .reject-btn { background: #f44336; }
        .reject-btn:hover { background: #e53935; }

        .status-pending {
            color: #fff;
            background: #ff9800;
            padding: 4px 8px;
            border-radius: 5px;
            font-weight: bold;
            display: inline-block;
        }

        .status-approved {
            color: #fff;
            background: #4CAF50;
            padding: 4px 8px;
            border-radius: 5px;
            font-weight: bold;
            display: inline-block;
        }

        .status-rejected {
            color: #fff;
            background: #f44336;
            padding: 4px 8px;
            border-radius: 5px;
            font-weight: bold;
            display: inline-block;
        }

        .back-button {
            display: block;
            text-align: center;
            margin: 20px 0 50px 0;
        }

        .back-button a {
            text-decoration: none;
            background: #667eea;
            color: white;
            padding: 10px 20px;
            border-radius: 8px;
            font-weight: 600;
            transition: all 0.3s;
        }

        .back-button a:hover {
            background: #5a67d8;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(0,0,0,0.3);
        }

        @media(max-width:768px){
            table, th, td { font-size: 12px; padding: 10px; }
            .table-container { padding: 20px; }
        }
    </style>
</head>
<body>

    <h2>Leave Requests</h2>

    <div class="table-container">
        <table class="table table-striped">
            <thead>
                <tr>
                    <th>Student Name</th>
                    <th>Start Date</th>
                    <th>End Date</th>
                    <th>Reason</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($query->rowCount() > 0): ?>
                    <?php foreach ($results as $row): ?>
                        <tr>
                            <td><?= htmlspecialchars($row->StudentName) ?></td>
                            <td><?= htmlspecialchars($row->start_date) ?></td>
                            <td><?= htmlspecialchars($row->end_date) ?></td>
                            <td><?= htmlspecialchars($row->reason) ?></td>
                            <td class="status-<?= strtolower($row->status) ?>">
                                <?= htmlspecialchars($row->status) ?>
                            </td>
                            <td class="action-links">
                                <?php if ($row->status === 'Pending'): ?>
                                    <a href="process_leave.php?id=<?= $row->id ?>&action=approve" class="approve-btn">Approve</a>
                                    <a href="process_leave.php?id=<?= $row->id ?>&action=reject" class="reject-btn">Reject</a>
                                <?php else: ?>
                                    ✅ Action Completed
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr><td colspan="6">No leave requests found.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <div class="back-button">
        <a href="dashboard.php">← Back to Dashboard</a>
    </div>

</body>
</html>
