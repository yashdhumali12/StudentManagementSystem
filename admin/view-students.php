<?php
session_start();
include('includes/dbconnection.php');

if (!isset($_GET['id'])) {
    echo "<script>alert('❌ No student selected');</script>";
    echo "<script>window.location.href='manage-students.php';</script>";
    exit();
}

$id = intval($_GET['id']);
$sql = "SELECT * FROM tblstudents WHERE id = :id";
$query = $dbh->prepare($sql);
$query->bindParam(':id', $id, PDO::PARAM_INT);
$query->execute();
$student = $query->fetch(PDO::FETCH_ASSOC);

if (!$student) {
    echo "<script>alert('❌ Student not found');</script>";
    echo "<script>window.location.href='manage-students.php';</script>";
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>View Student</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body {
            font-family: Arial, sans-serif;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            margin: 0;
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
            background: rgba(255, 255, 255, 0.95);
            width: 450px;
            padding: 35px;
            border-radius: 20px;
            box-shadow: 0 6px 20px rgba(0, 0, 0, 0.15);
            text-align: center;
        }

        h2 {
            color: #764ba2;
            font-size: 28px;
            margin-bottom: 25px;
        }

        .student-info {
            text-align: left;
            font-size: 16px;
            margin-top: 20px;
        }

        .student-info p {
            margin: 10px 0;
        }

        .back-btn {
            display: inline-block;
            margin-top: 25px;
            text-decoration: none;
            color: #667eea;
            font-weight: bold;
        }

        .back-btn:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2><i class="fas fa-user"></i> View Student</h2>
        <div class="student-info">
            <p><strong>ID:</strong> <?php echo $student['id']; ?></p>
            <p><strong>Name:</strong> <?php echo $student['name']; ?></p>
            <p><strong>Roll No:</strong> <?php echo $student['roll_no']; ?></p>
            <p><strong>Class:</strong> <?php echo $student['class_id']; ?></p>
            <p><strong>Username:</strong> <?php echo $student['username']; ?></p>
            <p><strong>Created At:</strong> <?php echo $student['created_at']; ?></p>
        </div>
        <a class="back-btn" href="manage-students.php"><i class="fas fa-arrow-left"></i> Back to Manage Students</a>
        <br>
        <a class="back-btn" href="dashboard.php"><i class="fas fa-home"></i> Back to Dashboard</a>
    </div>
</body>
</html>
