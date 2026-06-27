<?php
session_start();
include('includes/dbconnection.php');

// ✅ Get student ID from URL
if (!isset($_GET['id']) || empty($_GET['id'])) {
    echo "<script>alert('❌ No student ID provided');</script>";
    echo "<script>window.location.href='manage-students.php';</script>";
    exit;
}

$id = intval($_GET['id']);

// ✅ Fetch student details
$sql = "SELECT * FROM tblstudents WHERE id = :id";
$query = $dbh->prepare($sql);
$query->bindParam(':id', $id, PDO::PARAM_INT);
$query->execute();
$student = $query->fetch(PDO::FETCH_ASSOC);

if (!$student) {
    echo "<script>alert('❌ Student not found');</script>";
    echo "<script>window.location.href='manage-students.php';</script>";
    exit;
}

// ✅ Update student on form submission
if (isset($_POST['submit'])) {
    $name = $_POST['name'];
    $roll = $_POST['roll_no'];
    $class_id = $_POST['class_id'];
    $username = $_POST['username'];
    $password = !empty($_POST['password']) ? md5($_POST['password']) : $student['password']; // keep old password if empty

    $allowed_classes = ['8th', '9th', '10th'];
    if (!in_array($class_id, $allowed_classes)) {
        echo "<script>alert('❌ Invalid class selected!');</script>";
    } else {
        $sql = "UPDATE tblstudents 
                SET name=:name, roll_no=:roll, class_id=:class_id, username=:username, password=:password
                WHERE id=:id";
        $query = $dbh->prepare($sql);
        $query->bindParam(':name', $name);
        $query->bindParam(':roll', $roll);
        $query->bindParam(':class_id', $class_id);
        $query->bindParam(':username', $username);
        $query->bindParam(':password', $password);
        $query->bindParam(':id', $id, PDO::PARAM_INT);

        if ($query->execute()) {
            echo "<script>alert('✅ Student updated successfully!');</script>";
            echo "<script>window.location.href='manage-students.php';</script>";
        } else {
            echo "<script>alert('❌ Error updating student.');</script>";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Student</title>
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
            width: 420px;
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

        input[type="text"], input[type="password"], select {
            width: 90%;
            padding: 12px;
            margin: 10px 0;
            border: 1px solid #ccc;
            border-radius: 10px;
            font-size: 16px;
            outline: none;
            transition: 0.2s ease;
        }

        input[type="text"]:focus, input[type="password"]:focus, select:focus {
            border-color: #764ba2;
            box-shadow: 0 0 5px rgba(118, 75, 162, 0.4);
        }

        button {
            width: 90%;
            padding: 12px;
            background: linear-gradient(90deg, #667eea, #764ba2);
            color: #fff;
            font-size: 18px;
            font-weight: bold;
            border: none;
            border-radius: 10px;
            cursor: pointer;
            margin-top: 15px;
            transition: 0.3s ease;
        }

        button:hover {
            background: linear-gradient(90deg, #764ba2, #5a4bb0);
            transform: scale(1.03);
        }

        .back-btn {
            display: inline-block;
            margin-top: 15px;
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
        <h2><i class="fas fa-edit"></i> Edit Student</h2>
        <form method="POST">
            <input type="text" name="name" placeholder="Student Name" value="<?php echo htmlentities($student['name']); ?>" required>
            <input type="text" name="roll_no" placeholder="Roll Number" value="<?php echo htmlentities($student['roll_no']); ?>" required>

            <select name="class_id" required>
                <option value="" disabled>Select Class</option>
                <option value="8th" <?php if($student['class_id']=="8th") echo "selected"; ?>>8th</option>
                <option value="9th" <?php if($student['class_id']=="9th") echo "selected"; ?>>9th</option>
                <option value="10th" <?php if($student['class_id']=="10th") echo "selected"; ?>>10th</option>
            </select>

            <input type="text" name="username" placeholder="Username" value="<?php echo htmlentities($student['username']); ?>" required>
            <input type="password" name="password" placeholder="Password (leave blank to keep old)">

            <button type="submit" name="submit"><i class="fas fa-save"></i> Update Student</button>
        </form>
        <a class="back-btn" href="dashboard.php"><i class="fas fa-arrow-left"></i> Back to Dashboard</a>
    </div>
</body>
</html>
