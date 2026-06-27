<?php
session_start();
include('includes/dbconnection.php');

// Check student login
if (!isset($_SESSION['student_id'])) {
    header("Location: login.php");
    exit();
}

$student_class = $_SESSION['student_class'];

// Fetch lectures for the student's class
$sql = "SELECT * FROM tbllectures WHERE class_name = :class ORDER BY created_at DESC";
$query = $dbh->prepare($sql);
$query->bindParam(':class', $student_class, PDO::PARAM_STR);
$query->execute();
$lectures = $query->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Lecture Library</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body {
    font-family: Arial, sans-serif;
    background: #f2f2f2;
    padding: 30px;
}
.container {
    max-width: 900px;
    margin: auto;
    background: #fff;
    padding: 30px;
    border-radius: 15px;
    box-shadow: 0 6px 15px rgba(0,0,0,0.1);
}
h2 { color: #764ba2; text-align: center; margin-bottom: 30px; }
.lecture-item {
    margin-bottom: 25px;
    padding: 15px;
    border: 1px solid #ddd;
    border-radius: 12px;
    background-color: #f9f9f9;
}
.lecture-item h5 { margin-bottom: 10px; }
.lecture-item a {
    color: #667eea;
    text-decoration: none;
}
.lecture-item a:hover { text-decoration: underline; }
.back-btn {
    display: inline-block;
    margin-top: 20px;
    text-decoration: none;
    color: #764ba2;
    font-weight: bold;
}
.back-btn:hover { text-decoration: underline; }
</style>
</head>
<body>
<div class="container">
    <h2>📚 Lecture Library - Class <?= htmlspecialchars($student_class); ?></h2>

    <?php if(count($lectures) > 0): ?>
        <?php foreach($lectures as $lec): ?>
            <div class="lecture-item">
                <h5><?= htmlspecialchars($lec['subject_name']); ?> - <?= htmlspecialchars($lec['chapter_name']); ?></h5>
                <p>Uploaded on: <?= htmlspecialchars($lec['created_at']); ?></p>
                <?php
                    // Embed YouTube if URL contains "youtube"
                    if (strpos($lec['video_url'], 'youtube') !== false || strpos($lec['video_url'], 'youtu.be') !== false):
                        // Extract video ID
                        if(preg_match("/(?:youtu\.be\/|v=)([a-zA-Z0-9_-]+)/", $lec['video_url'], $matches)) {
                            $video_id = $matches[1];
                            echo "<iframe width='100%' height='315' src='https://www.youtube.com/embed/$video_id' frameborder='0' allowfullscreen></iframe>";
                        } else {
                            echo "<a href='" . htmlspecialchars($lec['video_url']) . "' target='_blank'>Watch Video</a>";
                        }
                    else:
                        echo "<a href='" . htmlspecialchars($lec['video_url']) . "' target='_blank'>Watch Video</a>";
                    endif;
                ?>
            </div>
        <?php endforeach; ?>
    <?php else: ?>
        <p>No lectures uploaded yet for your class.</p>
    <?php endif; ?>

    <a class="back-btn" href="dashboard.php"><i class="fas fa-arrow-left"></i> Back to Dashboard</a>
</div>
</body>
</html>
