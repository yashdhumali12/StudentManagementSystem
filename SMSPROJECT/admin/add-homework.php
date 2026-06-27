<?php
session_start();
include('includes/dbconnection.php'); // PDO connection

if (!isset($_SESSION['adminid'])) {
    header('Location: login.php');
    exit();
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $class = $_POST['class_id']; // 8th, 9th, 10th
    $homework_text = trim($_POST['homework_text']);

    if (!empty($class) && !empty($homework_text)) {
        $sql = "INSERT INTO tblhomework (class_id, homework_text, assigned_at) 
                VALUES (:class_id, :homework_text, NOW())";
        $stmt = $dbh->prepare($sql);
        $stmt->bindParam(':class_id', $class_id);
        $stmt->bindParam(':homework_text', $homework_text);

        if ($stmt->execute()) {
            $success = "✅ Homework assigned successfully for '$class' class!";
        } else {
            $error = "❌ Something went wrong. Please try again.";
        }
    } else {
        $error = "❌ Please fill in all fields.";
    }
}

// Classes for dropdown
$classes = ['8th', '9th', '10th'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Assign Homework</title>
<style>
body {
    font-family:'Segoe UI', sans-serif;
    display:flex;
    justify-content:center;
    align-items:center;
    min-height:100vh;
    margin:0;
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
    background:#fff;
    padding:30px;
    border-radius:12px;
    width:400px;
    box-shadow:0 5px 15px rgba(0,0,0,0.2);
    text-align:center;
}

select, textarea, button {
    width:100%;
    padding:10px;
    margin:10px 0;
    border-radius:6px;
    border:1px solid #ccc;
    font-size:15px;
}

button {
    background:#6a1b9a;
    color:#fff;
    font-weight:bold;
    border:none;
    cursor:pointer;
    transition: 0.3s;
}

button:hover {
    background:#4b0d7a;
}

.message {
    text-align:center;
    padding:10px;
    border-radius:5px;
    margin-bottom:10px;
    font-weight:bold;
}

.success { background:#e6ffe6; color:#2e7d32; }
.error { background:#ffe6e6; color:#c62828; }

h2 {
    color:#764ba2;
    margin-bottom:20px;
}

.back-btn {
    display:inline-block;
    margin-top:15px;
    text-decoration:none;
    background:#764ba2;
    color:#fff;
    padding:10px 20px;
    border-radius:6px;
    font-weight:bold;
    transition:0.3s;
}

.back-btn:hover {
    background:#5e3ea0;
}
</style>
</head>
<body>
<div class="container">
    <h2>📚 Assign Homework</h2>

    <?php if (!empty($success)) echo "<div class='message success'>$success</div>"; ?>
    <?php if (!empty($error)) echo "<div class='message error'>$error</div>"; ?>

    <form method="post">
        <label>Select Class:</label>
        <select name="class_id" required>
            <option value="" disabled selected>-- Select Class --</option>
            <?php foreach($classes as $c): ?>
                <option value="<?= $c ?>"><?= $c ?></option>
            <?php endforeach; ?>
        </select>

        <label>Homework Details:</label>
        <textarea name="homework_text" placeholder="Enter homework here..." required></textarea>

        <button type="submit">Assign Homework</button>
    </form>

    <a class="back-btn" href="dashboard.php">← Back to Dashboard</a>
</div>
</body>
</html>
