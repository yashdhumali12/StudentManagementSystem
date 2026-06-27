<?php
session_start();
include('includes/dbconnection.php'); // ✅ Ensure this path is correct

// Check if student is logged in
if (!isset($_SESSION['student_id'])) {
    header('Location: login.php');
    exit();
}

$student_id = $_SESSION['student_id'];
$attendance_date = date('Y-m-d');

// ✅ Check if attendance is already marked today
$sql = "SELECT * FROM tblattendance WHERE student_id = :student_id AND attendance_date = :attendance_date";
$query = $dbh->prepare($sql);
$query->bindParam(':student_id', $student_id, PDO::PARAM_INT);
$query->bindParam(':attendance_date', $attendance_date, PDO::PARAM_STR);
$query->execute();

if ($query->rowCount() > 0) {
    echo "<p>⚠️ Attendance already marked today.</p>";
} else {
    // ✅ Mark attendance as 'Present'
    $insert = "INSERT INTO tblattendance (student_id, attendance_status, attendance_date) 
               VALUES (:student_id, 'Present', :attendance_date)";
    $stmt = $dbh->prepare($insert);
    $stmt->bindParam(':student_id', $student_id, PDO::PARAM_INT);
    $stmt->bindParam(':attendance_date', $attendance_date, PDO::PARAM_STR);

    if ($stmt->execute()) {
        echo "<p>✅ Attendance marked successfully for " . $attendance_date . ".</p>";
    } else {
        echo "<p>❌ Failed to mark attendance. Please try again.</p>";
    }
}
?>
