<?php
session_start();
include('includes/dbconnection.php'); // ✅ same path as Add Student

// ✅ Delete functionality
if (isset($_GET['del'])) {
    $id = intval($_GET['del']);
    $sql = "DELETE FROM tblstudents WHERE id = :id";
    $query = $dbh->prepare($sql);
    $query->bindParam(':id', $id, PDO::PARAM_INT);
    if ($query->execute()) {
        echo "<script>alert('✅ Student deleted successfully');</script>";
        echo "<script>window.location.href='manage-students.php';</script>";
    } else {
        echo "<script>alert('❌ Error deleting student');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Students</title>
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
            width: 90%;
            max-width: 1000px;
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

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }

        th, td {
            border: 1px solid #ddd;
            padding: 12px;
            text-align: center;
            font-size: 16px;
        }

        th {
            background-color: #764ba2;
            color: #fff;
            font-weight: bold;
        }

        tr:nth-child(even) {
            background-color: #f2e6ff;
        }

        tr:hover {
            background-color: #e0ccff;
        }

        .action-links a {
            text-decoration: none;
            color: #764ba2;
            font-weight: bold;
            margin: 0 5px;
            transition: 0.2s;
        }

        .action-links a.view:hover {
            color: #00bfff; /* View button color */
        }

        .action-links a.edit:hover {
            color: #ff8c00; /* Edit button color */
        }

        .action-links a.delete:hover {
            color: #ff00ff; /* Delete button color */
        }

        .back-btn {
            display: inline-block;
            margin-top: 20px;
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
        <h2><i class="fas fa-users"></i> Manage Students</h2>
        <table>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Roll No</th>
                <th>Class</th>
                <th>Created At</th>
                <th>Actions</th>
            </tr>
            <?php
            $sql = "SELECT * FROM tblstudents ORDER BY id DESC";
            $query = $dbh->prepare($sql);
            $query->execute();
            $results = $query->fetchAll(PDO::FETCH_ASSOC);

            if ($query->rowCount() > 0) {
                foreach ($results as $row) {
                    echo "<tr>
                            <td>{$row['id']}</td>
                            <td>{$row['name']}</td>
                            <td>{$row['roll_no']}</td>
                            <td>{$row['class_id']}</td>
                            <td>{$row['created_at']}</td>
                            <td class='action-links'>
                                <a class='view' href='view-students.php?id={$row['id']}'><i class='fas fa-eye'></i> View</a> |
                                <a class='edit' href='edit-student.php?id={$row['id']}'><i class='fas fa-edit'></i> Edit</a> |
                                <a class='delete' href='manage-students.php?del={$row['id']}' onclick='return confirm(\"Are you sure you want to delete this student?\")'><i class='fas fa-trash-alt'></i> Delete</a>
                            </td>
                          </tr>";
                }
            } else {
                echo "<tr><td colspan='6'>No students found</td></tr>";
            }
            ?>
        </table>
        <!-- Back to Dashboard -->
        <a class="back-btn" href="dashboard.php"><i class="fas fa-arrow-left"></i> Back to Dashboard</a>
    </div>
</body>
</html>
