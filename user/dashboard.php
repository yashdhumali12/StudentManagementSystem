<?php
session_start();
include('includes/dbconnection.php');

if (!isset($_SESSION['student_id'])) {
    header("Location: login.php");
    exit();
}

$student_id = $_SESSION['student_id'];
$student_name = $_SESSION['student_name'];
$student_class = $_SESSION['student_class']; // Make sure this is set at login

// Fetch assigned homework for the student's class
$sql = "SELECT * FROM tblhomework WHERE class_id = :class_id ORDER BY assigned_at DESC";
$query = $dbh->prepare($sql);
$query->bindParam(':class_id', $student_class, PDO::PARAM_STR);
$query->execute();
$homeworks = $query->fetchAll(PDO::FETCH_ASSOC);

// Check today's attendance
$today = date('Y-m-d');
$check_attendance_sql = "SELECT * FROM tblattendance WHERE student_id = :sid AND attendance_date = :today";
$att_query = $dbh->prepare($check_attendance_sql);
$att_query->bindParam(':sid', $student_id);
$att_query->bindParam(':today', $today);
$att_query->execute();
$attendance_marked = $att_query->rowCount() > 0;

// Fetch latest notices
$notice_sql = "SELECT * FROM notices ORDER BY created_at DESC LIMIT 5";
$notice_query = $dbh->prepare($notice_sql);
$notice_query->execute();
$notices = $notice_query->fetchAll(PDO::FETCH_ASSOC);

// Fetch leave requests
$leave_sql = "SELECT * FROM leave_requests WHERE student_id = :sid ORDER BY created_at DESC";
$leave_query = $dbh->prepare($leave_sql);
$leave_query->bindParam(':sid', $student_id);
$leave_query->execute();
$leaves = $leave_query->fetchAll(PDO::FETCH_ASSOC);

// Fetch latest timetable for student's class
$timetable_sql = "SELECT timetable_text, created_at FROM timetables WHERE standard = :class ORDER BY created_at DESC LIMIT 1";
$timetable_query = $dbh->prepare($timetable_sql);
$timetable_query->bindParam(':class', $student_class, PDO::PARAM_STR);
$timetable_query->execute();
$timetable_data = $timetable_query->fetch(PDO::FETCH_ASSOC);
$timetable = $timetable_data ? json_decode($timetable_data['timetable_text'], true) : [];
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Student Dashboard</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body {
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    min-height: 100vh;
    margin: 0;
    padding: 0;
    background: linear-gradient(-45deg, #667eea, #764ba2, #764ba2, #667eea);
    background-size: 400% 400%;
    animation: gradientBG 15s ease infinite;
}
@keyframes gradientBG {0%{background-position:0% 50%}50%{background-position:100% 50%}100%{background-position:0% 50%;}}

.dashboard-container {
    max-width: 1000px;
    margin: 50px auto;
    padding: 40px;
    background-color: rgba(255,255,255,0.95);
    box-shadow: 0 0 20px rgba(0,0,0,0.15);
    border-radius: 12px;
}

.homework-item, .notice-item, .leave-item {
    background-color: #f0f0f0;
    padding: 12px 18px;
    margin-bottom: 12px;
    border-radius: 8px;
}

hr { margin: 30px 0; }
h2, h4, h5 { color: #4e54c8; }
.btn-primary, .btn-success, .btn-outline-primary { border-radius: 8px; }

@media (max-width:768px) {
    .dashboard-container { margin: 20px; padding: 20px; }
}
</style>
</head>
<body>

<div class="dashboard-container">
    <h2 class="mb-4 text-center">Welcome, <?= htmlspecialchars($student_name); ?>!</h2>

    <!-- Homework Section -->
    <h4>Your Assigned Homework (Class: <?= htmlspecialchars($student_class); ?>):</h4>
    <?php if (count($homeworks) > 0): ?>
        <?php foreach ($homeworks as $hw): ?>
            <div class="homework-item">
                <strong><?= htmlspecialchars($hw['homework_text']); ?></strong>
                <br><small>Assigned on: <?= htmlspecialchars($hw['assigned_at']); ?></small>
            </div>
        <?php endforeach; ?>
    <?php else: ?>
        <p>No homework assigned yet.</p>
    <?php endif; ?>

    <!-- Upload Homework -->
    <hr>
    <h5 class="mt-4">Upload Completed Homework</h5>
    <form action="upload_homework.php" method="POST" enctype="multipart/form-data">
        <div class="mb-3">
            <label for="homework_file" class="form-label">Select File</label>
            <input type="file" class="form-control" name="homework_file" id="homework_file" required>
        </div>
        <button type="submit" class="btn btn-primary">Upload</button>
    </form>

    <!-- Attendance Section -->
    <hr>
    <h5 class="mt-4">Mark Attendance</h5>
    <?php if ($attendance_marked): ?>
        <div class="alert alert-success">You have already marked your attendance for today (<?= $today; ?>).</div>
    <?php else: ?>
        <form action="attendance.php" method="POST">
            <input type="hidden" name="attendance_date" value="<?= $today; ?>">
            <input type="hidden" name="status" value="Present">
            <button type="submit" class="btn btn-success">Mark as Present</button>
        </form>
    <?php endif; ?>

    <!-- View Attendance Section -->
    <hr>
    <h5 class="mt-4">📊 Your Attendance Report</h5>
    <a href="view_attendance.php" class="btn btn-outline-primary">View My Attendance</a>

    <!-- Leave Application Section -->
    <hr>
    <h5 class="mt-4">📝 Apply for Leave</h5>
    <form action="submit_leave.php" method="POST">
        <div class="mb-3">
            <label>Start Date:</label>
            <input type="date" name="start_date" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>End Date:</label>
            <input type="date" name="end_date" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Reason:</label>
            <textarea name="reason" class="form-control" required></textarea>
        </div>
        <button type="submit" class="btn btn-primary">Submit Leave Request</button>
    </form>

    <!-- Leave Status Section -->
    <hr>
    <h5 class="mt-4">📄 My Leave Requests</h5>
    <?php if(count($leaves) > 0): ?>
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Start Date</th>
                <th>End Date</th>
                <th>Reason</th>
                <th>Status</th>
                <th>Submitted On</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach($leaves as $leave): ?>
            <tr>
                <td><?= htmlspecialchars($leave['start_date']) ?></td>
                <td><?= htmlspecialchars($leave['end_date']) ?></td>
                <td><?= htmlspecialchars($leave['reason']) ?></td>
                <td><?= htmlspecialchars($leave['status']) ?></td>
                <td><?= htmlspecialchars($leave['created_at']) ?></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
    <?php else: ?>
    <p>No leave requests submitted yet.</p>
    <?php endif; ?>

    <!-- Notice Board Section -->
    <hr>
    <h5 class="mt-4">📌 Latest Notices</h5>
    <?php if (count($notices) > 0): ?>
        <?php foreach ($notices as $notice): ?>
            <div class="notice-item">
                <strong><?= htmlspecialchars($notice['title']); ?></strong>
                <br><small>Posted on: <?= htmlspecialchars($notice['created_at']); ?></small>
                <p><?= htmlspecialchars($notice['description']); ?></p>
            </div>
        <?php endforeach; ?>
        <a href="noticeboard.php" class="btn btn-link">View All Notices</a>
    <?php else: ?>
        <p>No notices available.</p>
    <?php endif; ?>

    <!-- Timetable Section -->
    <hr>
    <h5 class="mt-4">📅 My Timetable (Class: <?= htmlspecialchars($student_class); ?>)</h5>
    <?php if (!empty($timetable)): ?>
        <p><small>Uploaded on: <?= htmlspecialchars($timetable_data['created_at']); ?></small></p>
        <table class="table table-bordered table-sm">
            <thead>
                <tr><th>Day</th><th>Subject / Activity</th></tr>
            </thead>
            <tbody>
                <?php foreach ($timetable as $day => $subject): ?>
                <tr>
                    <td><?= htmlspecialchars($day); ?></td>
                    <td><?= htmlspecialchars($subject); ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php else: ?>
        <p>No timetable uploaded yet for your class.</p>
    <?php endif; ?>

    <!-- Lectures Section -->
    <hr>
    <h5 class="mt-4">🎥 View Lectures for Your Class (<?= htmlspecialchars($student_class); ?>)</h5>
    <?php
    $lec_sql = "SELECT * FROM tbllectures WHERE class_id = :class_id ORDER BY id DESC";
    $lec_query = $dbh->prepare($lec_sql);
    $lec_query->bindParam(':class_id', $student_class, PDO::PARAM_STR);
    $lec_query->execute();
    $lectures = $lec_query->fetchAll(PDO::FETCH_ASSOC);
    ?>

    <?php if(count($lectures) > 0): ?>
        <?php foreach($lectures as $lec): ?>
            <div class="lecture-item" style="background-color:#f0f0f0; padding:12px 18px; margin-bottom:12px; border-radius:8px;">
                <strong>Subject:</strong> <?= htmlspecialchars($lec['subject_name']); ?> <br>
                <strong>Chapter:</strong> <?= htmlspecialchars($lec['chapter_name']); ?> <br>
                <strong>Video:</strong> 
                <a href="<?= htmlspecialchars($lec['video_url']); ?>" target="_blank" style="color:#667eea; font-weight:bold;">Watch Lecture</a>
            </div>
        <?php endforeach; ?>
    <?php else: ?>
        <p>No lectures uploaded for your class yet.</p>
    <?php endif; ?>

    <!-- Fees Section -->
// Fetch fees for the student
<!-- Fees Section -->
<h5 class="mt-4">💰 My Fees</h5>
<?php
// Fetch fees for the student
$fee_stmt = $dbh->prepare("
    SELECT f.id AS fee_id, f.amount, f.description, f.due_date, sf.payment_status, sf.payment_date
    FROM fees f
    LEFT JOIN student_fees sf ON sf.fee_id = f.id AND sf.student_id = :student_id
    WHERE f.class_id = :class_id
");
$fee_stmt->bindParam(':student_id', $student_id);
$fee_stmt->bindParam(':class_id', $student_class, PDO::PARAM_STR);
$fee_stmt->execute();
$fees = $fee_stmt->fetchAll(PDO::FETCH_ASSOC);

// Include QR code library (PHP QR Code)
require_once('../phpqrcode/qrlib.php'); // Make sure phpqrcode library is included
?>
<?php if(count($fees) > 0): ?>
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Amount</th>
                <th>Description</th>
                <th>Due Date</th>
                <th>Status</th>
                <th>QR Code</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach($fees as $fee): ?>
            <tr>
                <td><?= htmlspecialchars($fee['amount']); ?></td>
                <td><?= htmlspecialchars($fee['description']); ?></td>
                <td><?= htmlspecialchars($fee['due_date']); ?></td>
                <td class="<?= ($fee['payment_status'] === 'Paid') ? 'text-success' : 'text-warning'; ?>">
                    <?= $fee['payment_status'] ?? 'Pending'; ?>
                </td>
                <td>
                    <?php if($fee['payment_status'] !== 'Paid'): ?>
                        <?php
                        // Generate QR code for the fee payment URL
                        $paymentUrl = "pay_fee.php?fee_id=" . $fee['fee_id'];
                        $tempDir = "temp_qr/";
                        if (!is_dir($tempDir)) mkdir($tempDir, 0777, true);
                        $fileName = $tempDir . 'fee_'.$fee['fee_id'].'.png';
                        QRcode::png($paymentUrl, $fileName, QR_ECLEVEL_L, 4);
                        ?>
                        <img src="<?= $fileName; ?>" alt="QR Code" style="width:80px; height:80px;">
                    <?php else: ?>
                        <span>✔ Paid</span>
                    <?php endif; ?>
                </td>
                <td>
                    <?php if($fee['payment_status'] !== 'Paid'): ?>
                        <a href="<?= $paymentUrl; ?>" class="btn btn-sm btn-primary">Pay Now</a>
                    <?php else: ?>
                        <span class="text-success">Paid</span>
                    <?php endif; ?>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
<?php else: ?>
    <p>No fees assigned yet.</p>
<?php endif; ?>
