<?php
session_start();
include('includes/dbconnection.php');

if (!isset($_SESSION['adminid'])) {
    header('Location: login.php');
    exit();
}

// Fetch all classes first
try {
    $stmt = $dbh->query("SELECT * FROM classes");
    $classes = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("Error fetching classes: " . $e->getMessage());
}

// Handle form submission
if (isset($_POST['submit'])) {
    $class_id = $_POST['class_id'] ?? null;
    $subject_name = $_POST['subject_name'] ?? '';
    $chapter_name = $_POST['chapter_name'] ?? '';
    $video_url = $_POST['video_url'] ?? '';

    if (!in_array($class_id, array_column($classes, 'id'))) {
        die("<script>alert('❌ Invalid class selected.');</script>");
    }

    try {
        $sql = "INSERT INTO tbllectures (class_id, subject_name, chapter_name, video_url)
                VALUES (:class_id, :subject_name, :chapter_name, :video_url)";
        $stmt = $dbh->prepare($sql);
        $stmt->bindParam(':class_id', $class_id, PDO::PARAM_INT);
        $stmt->bindParam(':subject_name', $subject_name);
        $stmt->bindParam(':chapter_name', $chapter_name);
        $stmt->bindParam(':video_url', $video_url);
        $stmt->execute();

        echo "<script>alert('✅ Lecture uploaded successfully!');</script>";
    } catch (PDOException $e) {
        die("Error inserting lecture: " . $e->getMessage());
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Upload Lecture</title>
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
    width: 450px;
    padding: 35px;
    border-radius: 20px;
    box-shadow: 0 6px 20px rgba(0,0,0,0.15);
    text-align: center;
}

h2 {
    color: #764ba2;
    font-size: 28px;
    margin-bottom: 20px;
}

input[type="text"], select {
    width: 90%;
    padding: 12px;
    margin: 10px 0;
    border: 1px solid #ccc;
    border-radius: 10px;
    font-size: 16px;
    outline: none;
    transition: 0.2s ease;
}

input[type="text"]:focus, select:focus {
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
    <h2><i class="fas fa-upload"></i> Upload Lecture</h2>
    <form method="post">
        <select name="class_id" required>
            <option value="" disabled selected>-- Select Class --</option>
            <?php foreach ($classes as $c): ?>
                <option value="<?= $c['id'] ?>"><?= htmlspecialchars($c['class_name']) ?></option>
            <?php endforeach; ?>
        </select>
        <input type="text" name="subject_name" placeholder="Subject Name" required>
        <input type="text" name="chapter_name" placeholder="Chapter Name" required>
        <input type="text" name="video_url" placeholder="Video URL" required>
        <button type="submit" name="submit"><i class="fas fa-upload"></i> Upload Lecture</button>
    </form>
    <a class="back-btn" href="dashboard.php"><i class="fas fa-arrow-left"></i> Back to Dashboard</a>
</div>
</body>
</html>
