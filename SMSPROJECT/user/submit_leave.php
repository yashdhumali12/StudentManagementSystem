<?php
session_start();
include('includes/dbconnection.php'); // PDO connection

// Check if student is logged in
if (!isset($_SESSION['student_id'])) {
    header("Location: login.php");
    exit();
}

// Get student ID from session
$student_id = $_SESSION['student_id'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    // Get and sanitize form inputs
    $start_date = $_POST['start_date'];
    $end_date = $_POST['end_date'];
    $reason = trim($_POST['reason']);

    // Basic validation
    if (empty($start_date) || empty($end_date) || empty($reason)) {
        $_SESSION['error'] = "All fields are required!";
        header("Location: apply_leave.php");
        exit();
    }

    try {
        // Insert leave request
        $sql = "INSERT INTO leave_requests (student_id, start_date, end_date, reason, status, created_at) 
                VALUES (:student_id, :start_date, :end_date, :reason, 'Pending', NOW())";
        $stmt = $dbh->prepare($sql);
        $stmt->bindParam(':student_id', $student_id);
        $stmt->bindParam(':start_date', $start_date);
        $stmt->bindParam(':end_date', $end_date);
        $stmt->bindParam(':reason', $reason);
        $stmt->execute();

        $_SESSION['success'] = "Leave request submitted successfully!";
        header("Location: view_leave.php"); // Redirect to view page
        exit();

    } catch (PDOException $e) {
        $_SESSION['error'] = "Error submitting leave request: " . $e->getMessage();
        header("Location: apply_leave.php");
        exit();
    }

} else {
    // Redirect if accessed directly
    header("Location: apply_leave.php");
    exit();
}
