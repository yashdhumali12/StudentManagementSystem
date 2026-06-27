<?php
session_start();
include('includes/dbconnection.php'); // Make sure $dbh is defined

// Check if admin is logged in
if (!isset($_SESSION['adminid'])) {
    header('Location: login.php');
    exit();
}

// Validate GET parameters
if (!isset($_GET['id'], $_GET['action'])) {
    exit("Invalid request.");
}

$id = (int)$_GET['id'];
$action = strtolower($_GET['action']); // ensure lowercase

if (!in_array($action, ['approve', 'reject'])) {
    exit("Invalid action.");
}

$status = ($action === 'approve') ? 'Approved' : 'Rejected';

// Fetch the leave request
$sql = "SELECT * FROM leave_requests WHERE id=:id";
$stmt = $dbh->prepare($sql);
$stmt->bindParam(':id', $id, PDO::PARAM_INT);
$stmt->execute();
$leave = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$leave) {
    exit("Leave request not found.");
}

// Update leave status
$sql = "UPDATE leave_requests SET status=:status WHERE id=:id";
$stmt = $dbh->prepare($sql);
$stmt->bindParam(':status', $status);
$stmt->bindParam(':id', $id, PDO::PARAM_INT);
$stmt->execute();

// If approved, update attendance
if ($status === 'Approved') {
    $student_id = $leave['student_id'];
    $start_date = $leave['start_date'];
    $end_date = $leave['end_date'];

    if (!$student_id || !$start_date || !$end_date) {
        exit("Cannot process attendance: missing data.");
    }

    $period = new DatePeriod(
        new DateTime($start_date),
        new DateInterval('P1D'),
        (new DateTime($end_date))->modify('+1 day') // include end date
    );

    $insert_sql = "INSERT INTO tblattendance (student_id, attendance_date, attendance_status)
                   VALUES (:student_id, :attendance_date, 'Leave')
                   ON DUPLICATE KEY UPDATE attendance_status='Leave'";
    $insert_stmt = $dbh->prepare($insert_sql);

    foreach ($period as $date) {
        $attendance_date = $date->format('Y-m-d');
        $insert_stmt->bindParam(':student_id', $student_id, PDO::PARAM_INT);
        $insert_stmt->bindParam(':attendance_date', $attendance_date);
        $insert_stmt->execute();
    }
}

// Redirect back to leave requests page
header("Location: leave_requests.php");
exit();
?>
