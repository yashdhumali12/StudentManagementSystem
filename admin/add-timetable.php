<?php
session_start();
include('includes/dbconnection.php'); // PDO connection

if (!isset($_SESSION['adminid'])) {
    header('Location: login.php');
    exit();
}

$days = ['Monday','Tuesday','Wednesday','Thursday','Friday','Saturday','Sunday'];
$message = '';

// Handle form submission
if (isset($_POST['submit'])) {
    $standard = $_POST['standard'];
    $timetable = $_POST['timetable']; // day => subject

    try {
        $timetable_json = json_encode($timetable);
        $sql = "INSERT INTO timetables (standard, timetable_text, created_at) VALUES (:standard, :timetable, NOW())";
        $stmt = $dbh->prepare($sql);
        $stmt->bindParam(':standard', $standard);
        $stmt->bindParam(':timetable', $timetable_json);
        $stmt->execute();

        $message = "✅ Timetable added successfully!";
    } catch (PDOException $e) {
        $message = "❌ Error: " . $e->getMessage();
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Add Weekly Timetable</title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<style>
body {
    font-family: Arial, sans-serif;
    background: linear-gradient(to right, #7d3bb1, #a64ca6);
    margin:0;
    display:flex;
    justify-content:center;
    align-items:center;
    min-height:100vh;
}
.container {
    background:#fff;
    padding:20px 25px;
    border-radius:12px;
    box-shadow:0 6px 15px rgba(0,0,0,0.2);
    width:500px;
}
h2 { text-align:center; color:#6a1b9a; margin-bottom:15px; font-size:22px; }
table { width:100%; border-collapse:collapse; margin-top:10px; font-size:13px; }
th, td { border:1px solid #764ba2; padding:5px; text-align:center; }
th { background:#764ba2; color:white; font-size:13px; }
input[type="text"] { width:90%; padding:4px; font-size:12px; border-radius:4px; border:1px solid #ccc; box-sizing:border-box; }
select, button { padding:6px 10px; border-radius:5px; font-size:13px; }
button { background:#7d3bb1; color:#fff; font-weight:bold; border:none; cursor:pointer; margin-top:10px; }
button:hover { background:#6a1b9a; }
.message { text-align:center; padding:6px; border-radius:4px; margin-bottom:8px; font-size:13px; }
.success { background-color:#e6ffe6; color:#2e7d32; border:1px solid #81c784; }
.error { background-color:#ffe6e6; color:#c62828; border:1px solid #ef9a9a; }
.back-btn { display:block; margin-top:10px; text-align:center; text-decoration:none; color:#764ba2; font-weight:bold; font-size:13px; }
.back-btn:hover { text-decoration:underline; }
</style>
</head>
<body>

<div class="container">
    <h2>📅 Add Weekly Timetable</h2>

    <?php if(!empty($message)) echo "<div class='message ".(str_contains($message,'✅')?'success':'error')."'>$message</div>"; ?>

    <form method="POST">
        <label>Select Standard:</label>
        <select name="standard" required>
            <option value="" disabled selected>-- Select Standard --</option>
            <option value="8th">8th Standard</option>
            <option value="9th">9th Standard</option>
            <option value="10th">10th Standard</option>
        </select>

        <table>
            <thead>
                <tr>
                    <th>Day</th>
                    <th>Subject / Activity</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($days as $day): ?>
                    <tr>
                        <td><?= $day ?></td>
                        <td><input type="text" name="timetable[<?= $day ?>]" placeholder="Enter subject/activity" required></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

        <button type="submit" name="submit"><i class="fas fa-plus-circle"></i> Add Timetable</button>
    </form>

    <a class="back-btn" href="dashboard.php"><i class="fas fa-arrow-left"></i> Back to Dashboard</a>
</div>

</body>
</html>
