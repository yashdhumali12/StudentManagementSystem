<?php
session_start();
include('includes/dbconnection.php');

if (!isset($_SESSION['student_id'])) {
    header("Location: login.php");
    exit();
}

$student_id = $_SESSION['student_id'];
$student_name = $_SESSION['student_name'];

// Handle file upload
if (isset($_POST['submit'])) {
    if (isset($_FILES['submission_file']) && $_FILES['submission_file']['error'] == 0) {

        $file_name = $_FILES['submission_file']['name'];
        $file_type = $_FILES['submission_file']['type'];
        $file_tmp  = $_FILES['submission_file']['tmp_name'];

        if (!file_exists($file_tmp)) {
            $error = "❌ Temporary file not found!";
        } else {
            $file_data = file_get_contents($file_tmp);

            $allowed_types = [
                'image/jpeg','image/png','application/pdf',
                'application/msword',
                'application/vnd.openxmlformats-officedocument.wordprocessingml.document'
            ];

            if (!in_array($file_type, $allowed_types)) {
                $error = "❌ Invalid file type!";
            } else {
                $stmt = $dbh->prepare("INSERT INTO tblhomework_submissions 
                    (student_id, file_name, file_type, file_data) 
                    VALUES (:student_id, :file_name, :file_type, :file_data)");
                
                $stmt->bindParam(':student_id', $student_id);
                $stmt->bindParam(':file_name', $file_name);
                $stmt->bindParam(':file_type', $file_type);
                $stmt->bindParam(':file_data', $file_data, PDO::PARAM_LOB);

                try {
                    $stmt->execute();
                    $msg = "✅ Homework uploaded successfully!";
                } catch (PDOException $e) {
                    $error = "❌ Database error: " . $e->getMessage();
                }
            }
        }
    } else {
        $error = "❌ Please select a file to upload. Error code: " . $_FILES['submission_file']['error'];
    }
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Upload Homework</title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/css/bootstrap.min.css">
</head>
<body>
<div class="container mt-5">
    <h2>Welcome, <?= htmlspecialchars($student_name) ?>!</h2>

    <?php if(!empty($msg)) echo "<div class='alert alert-success'>$msg</div>"; ?>
    <?php if(!empty($error)) echo "<div class='alert alert-danger'>$error</div>"; ?>

    <form method="POST" enctype="multipart/form-data">
        <div class="mb-3">
            <label>Select File:</label>
            <input type="file" name="submission_file" class="form-control" required>
        </div>
        <button type="submit" name="submit" class="btn btn-primary">Upload Homework</button>
    </form>
</div>
</body>
</html>
