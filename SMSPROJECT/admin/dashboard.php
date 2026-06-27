
<?php
session_start();
include('includes/dbconnection.php'); // PDO Connection

if (!isset($_SESSION['adminid'])) {
    header('Location: login.php');
    exit();
}


// Total Fees
try {
    $stmtFees = $dbh->query("SELECT SUM(amount) AS total FROM fees");
    $resultFees = $stmtFees->fetch(PDO::FETCH_ASSOC);
    $totalFees = $resultFees['total'] ?? 0; // Default 0 if no fees
} catch (PDOException $e) {
    $totalFees = 0;
}
function getCount($dbh, $table) {
    try {
        $sql = "SELECT COUNT(*) AS total FROM $table";
        $stmt = $dbh->prepare($sql);
        $stmt->execute();
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        return $result['total'];
    } catch (PDOException $e) {
        return "N/A";
    }
}

$totalStudents = getCount($dbh, 'tblstudents');
$totalHomework = getCount($dbh, 'tblhomework');
$totalNotices = getCount($dbh, 'notices');
$totalAttendance = getCount($dbh, 'tblattendance');
$totalLectures = getCount($dbh, 'tbllectures'); // <-- New table for lectures

$pendingLeaves = $dbh->query("SELECT COUNT(*) FROM leave_requests WHERE status='Pending'")->fetchColumn();
$approvedLeaves = $dbh->query("SELECT COUNT(*) FROM leave_requests WHERE status='Approved'")->fetchColumn();
$rejectedLeaves = $dbh->query("SELECT COUNT(*) FROM leave_requests WHERE status='Rejected'")->fetchColumn();
$totalLeaves = $pendingLeaves + $approvedLeaves + $rejectedLeaves;
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Admin Dashboard</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <style>
    body {
        margin: 0;
        font-family: Arial, sans-serif;
        display: flex;
        min-height: 100vh;
        background: linear-gradient(-45deg, #667eea, #764ba2, #764ba2, #667eea);
        background-size: 400% 400%;
        animation: gradientBG 15s ease infinite;
    }

    @keyframes gradientBG {
        0% {background-position:0% 50%;}
        50% {background-position:100% 50%;}
        100% {background-position:0% 50%;}
    }

    /* Sidebar */
    .sidebar {
    width: 250px;
    height: 100vh; /* full viewport height */
    position: fixed;
    overflow-y: auto; /* allow vertical scroll */
    overflow-x: hidden; /* prevent horizontal scroll */
    background: linear-gradient(180deg, #667eea, #764ba2);
    color: #fff;
    display: flex;
    flex-direction: column;
}


    .sidebar h2 {
        text-align: center;
        padding: 25px 0;
        margin: 0;
        font-size: 24px;
        border-bottom: 1px solid rgba(255,255,255,0.3);
        letter-spacing: 1px;
    }
    .sidebar ul {
        list-style: none;
        padding: 0;
        margin: 0;
        flex: 1;
    }
    .sidebar ul li {
        padding: 15px 20px;
        border-bottom: 1px solid rgba(255,255,255,0.2);
        transition: background 0.3s ease;
    }
    .sidebar ul li:hover {
        background: rgba(255,255,255,0.2);
        cursor: pointer;
    }
    .sidebar ul li a {
        text-decoration: none;
        color: #fff;
        font-size: 16px;
        display: flex;
        align-items: center;
        gap: 10px;
    }

    /* Main Content */
    .main-content {
        flex: 1;
        margin-left: 250px;
        padding: 40px;
    }

    .top-bar {
        background: rgba(255,255,255,0.9);
        padding: 15px 25px;
        margin-bottom: 30px;
        border-radius: 12px;
        box-shadow: 0 4px 10px rgba(0,0,0,0.1);
        display: flex;
        justify-content: space-between;
        align-items: center;
    }
    .top-bar h1 {
        margin: 0;
        font-size: 28px;
        color: #333;
    }
    .top-bar span {
        font-size: 16px;
        color: #666;
    }

    /* Cards */
    .cards-container {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
        gap: 25px;
    }
    .card {
        background: rgba(255,255,255,0.95);
        padding: 30px 20px;
        border-radius: 20px;
        box-shadow: 0 6px 16px rgba(0,0,0,0.1);
        text-align: center;
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }
    .card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 25px rgba(0,0,0,0.15);
    }
    .card i {
        font-size: 40px;
        color: #667eea;
        margin-bottom: 15px;
    }
    .card h3 {
        margin-bottom: 10px;
        font-size: 20px;
        color: #764ba2;
    }
    .card p {
        font-size: 34px;
        font-weight: bold;
        color: #333;
        margin: 0;
    }
    .card a {
        display: inline-block;
        margin-top: 12px;
        text-decoration: none;
        background: linear-gradient(90deg, #667eea, #764ba2);
        color: #fff;
        padding: 8px 16px;
        border-radius: 6px;
        font-size: 15px;
        transition: background 0.3s ease;
    }
    .card a:hover {
        background: linear-gradient(90deg, #764ba2, #5a4bb0);
    }

    @media (max-width: 768px) {
      .main-content {
        margin-left: 0;
      }
    }
  </style>
</head>
<body>

  <!-- Sidebar -->
  <div class="sidebar">
    <h2><i class="fas fa-user-shield"></i> Admin</h2>
    <ul>
      <li><a href="dashboard.php"><i class="fas fa-home"></i> Dashboard</a></li>
      <li><a href="add-student.php"><i class="fas fa-user-plus"></i> Add Student</a></li>
      <li><a href="manage-students.php"><i class="fas fa-users-cog"></i> Manage Students</a></li>
      <li><a href="view-students.php"><i class="fas fa-eye"></i> View Students</a></li>
      <li><a href="add-homework.php"><i class="fas fa-book"></i> Add Homework</a></li>
      <li><a href="view-homework.php"><i class="fas fa-book-open"></i> View Homework</a></li>
      <li><a href="view-attendance.php"><i class="fas fa-clipboard-list"></i> View Attendance</a></li>
      <li><a href="add-fees.php"><i class="fas fa-plus-circle"></i> Add Fee</a></li>
      <li><a href="manage-fees.php"><i class="fas fa-wallet"></i> Manage Fees</a></li>
      <li><a href="notice-add.php"><i class="fas fa-bullhorn"></i> Add Notice</a></li>
      <li><a href="add-timetable.php"><i class="fas fa-calendar-alt"></i> Add Timetable</a></li>
      <li><a href="admin-upload-lecture.php"><i class="fas fa-video"></i> Upload Lectures</a></li>
      <li><a href="classes.php"><i class="fas fa-chalkboard-teacher"></i> Classes</a></li>
      <li><a href="leave_requests.php"><i class="fas fa-file-alt"></i> Manage Leaves</a></li>
      <li><a href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
    </ul>
  </div>

  <!-- Main Content -->
  <div class="main-content">
    <div class="top-bar">
      <h1>Admin Dashboard</h1>
      <span>Welcome, <?php echo $_SESSION['adminname'] ?? 'Admin'; ?> 👋</span>
    </div>

    <!-- Dashboard Cards -->
    <div class="cards-container">
      <div class="card">
        <i class="fas fa-user-graduate"></i>
        <h3>Total Students</h3>
        <p><?php echo $totalStudents; ?></p>
        <a href="manage-students.php">Manage</a>
      </div>
      <div class="card">
        <i class="fas fa-book"></i>
        <h3>Total Homework</h3>
        <p><?php echo $totalHomework; ?></p>
        <a href="view-homework.php">View</a>
      </div>
      <div class="card">
        <i class="fas fa-bullhorn"></i>
        <h3>Total Notices</h3>
        <p><?php echo $totalNotices; ?></p>
        <a href="notice-add.php">Add New</a>
      </div>
      <div class="card">
        <i class="fas fa-clipboard-list"></i>
        <h3>Attendance Records</h3>
        <p><?php echo $totalAttendance; ?></p>
        <a href="view-attendance.php">View Attendance</a>
      </div>

      <div class="card">
       <i class="fas fa-wallet"></i>
       <h3>Total Fees</h3>
       <p><?php echo $totalFees; ?></p>
       <a href="manage-fees.php">Manage Fees</a>
      </div>


      <div class="card">
       <i class="fas fa-wallet"></i>
       <h3>add fees</h3>
       <p><?php echo $totalFees; ?></p>
       <a href="add-fees.php">Add Fees</a>
      </div>
      
      <div class="card">
        <i class="fas fa-video"></i>
        <h3>Total Lectures</h3>
        <p><?php echo $totalLectures; ?></p>
        <a href="admin-upload-lecture.php">Upload</a>
      </div>
      <div class="card">
        <i class="fas fa-hourglass-half"></i>
        <h3>Pending Leaves</h3>
        <p><?php echo $pendingLeaves; ?></p>
        <a href="leave_requests.php?status=Pending">View</a>
      </div>
      <div class="card">
        <i class="fas fa-check-circle"></i>
        <h3>Approved Leaves</h3>
        <p><?php echo $approvedLeaves; ?></p>
        <a href="leave_requests.php?status=Approved">View</a>
      </div>
      <div class="card">
        <i class="fas fa-times-circle"></i>
        <h3>Rejected Leaves</h3>
        <p><?php echo $rejectedLeaves; ?></p>
        <a href="leave_requests.php?status=Rejected">View</a>
      </div>
      <div class="card">
        <i class="fas fa-layer-group"></i>
        <h3>Total Leave Requests</h3>
        <p><?php echo $totalLeaves; ?></p>
        <a href="leave_requests.php">Manage Leaves</a>
      </div>
    </div>
  </div>

</body>
</html>
