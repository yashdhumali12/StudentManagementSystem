<?php
session_start();
include('includes/dbconnection.php');

if (!isset($_SESSION['student_id'])) {
    header("Location: login.php");
    exit();
}

// Fetch all notices
try {
    $sql = "SELECT title, description, created_at FROM notices ORDER BY created_at DESC";
    $query = $dbh->prepare($sql);
    $query->execute();
    $notices = $query->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $notices = [];
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Notices</title>
<style>
    body { font-family: 'Segoe UI', sans-serif; background:#f4f4f4; margin:0; padding:0; }
    .container { width:600px; margin:50px auto; padding:25px; background:#fff; border-radius:10px; box-shadow:0 0 10px rgba(0,0,0,0.1);}
    h2 { text-align:center; color:#333; }
    ul { list-style:none; padding:0; }
    li { background:#eaf4fc; margin:10px 0; padding:12px; border-radius:5px; font-size:16px; }
    .logout { display:block; margin:20px auto 0; text-align:center; background:#007bff; color:#fff; padding:10px; border-radius:5px; text-decoration:none; width:150px; }
    .logout:hover { background:#0056b3; }
</style>
</head>
<body>
<div class="container">
    <h2>📢 Notices</h2>

    <?php if (!empty($notices)): ?>
        <ul>
            <?php foreach($notices as $notice): ?>
                <li>
                    <strong><?= htmlspecialchars($notice['title']); ?></strong>
                    <p><?= nl2br(htmlspecialchars($notice['description'])); ?></p>
                    <small>Posted on: <?= htmlspecialchars($notice['created_at']); ?></small>
                </li>
            <?php endforeach; ?>
        </ul>
    <?php else: ?>
        <p style="text-align:center;">No notices available.</p>
    <?php endif; ?>

    <a class="logout" href="logout.php">Logout</a>
</div>
</body>
</html>
