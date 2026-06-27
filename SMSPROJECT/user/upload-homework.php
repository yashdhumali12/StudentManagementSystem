<?php
session_start();
include('includes/dbconnection.php');

if (!isset($_SESSION['student_id'])) {
    header("Location: login.php");
    exit();
}

$student_id = $_SESSION['student_id'];

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_FILES['homework_file'])) {
    $targetDir = "uploads/";
    if (!file_exists($targetDir)) {
        mkdir($targetDir, 0777, true); // Create uploads folder if not exists
    }

    $fileName = basename($_FILES["homework_file"]["name"]);
    $targetFile = $targetDir . time() . "_" . $fileName;
    $fileType = strtolower(pathinfo($targetFile, PATHINFO_EXTENSION));

    $allowedTypes = array("pdf", "doc", "docx", "txt", "jpg", "png");

    if (in_array($fileType, $allowedTypes)) {
        if (move_uploaded_file($_FILES["homework_file"]["tmp_name"], $targetFile)) {
            $sql = "INSERT INTO tblhomework_submissions (student_id, file_path, submitted_at) VALUES (:sid, :file, NOW())";
            $query = $dbh->prepare($sql);
            $query->bindParam(':sid', $student_id);
            $query->bindParam(':file', $targetFile);
            $query->execute();

            header("Location: dashboard.php?upload=success");
            exit();
        } else {
            echo "Error uploading file.";
        }
    } else {
        echo "Invalid file type.";
    }
} else {
    echo "No file uploaded.";
}
?>
