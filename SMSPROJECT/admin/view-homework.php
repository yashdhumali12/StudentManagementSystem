<?php
session_start();
include('includes/dbconnection.php'); // PDO connection

if (!isset($_SESSION['adminid'])) {
    header('Location: login.php');
    exit();
}

// Handle delete request
if (isset($_GET['delete_id'])) {
    $deleteId = intval($_GET['delete_id']);
    try {
        $sql = "DELETE FROM tblhomework WHERE id = :id";
        $stmt = $dbh->prepare($sql);
        $stmt->bindParam(':id', $deleteId, PDO::PARAM_INT);
        $stmt->execute();
        header('Location: view-homework.php');
        exit();
    } catch (PDOException $e) {
        echo "Error deleting homework: " . $e->getMessage();
    }
}

// Fetch all homework
try {
    // Column name changed to 'class'
    $sql = "SELECT id, class_id, homework_text, assigned_at FROM tblhomework ORDER BY assigned_at DESC";
    $stmt = $dbh->prepare($sql);
    $stmt->execute();
    $homeworks = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $homeworks = [];
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>View Homework</title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<style>
/* Keep your existing styles */
body { font-family: 'Segoe UI', sans-serif; background: linear-gradient(to right, #7d3bb1, #a64ca6); display: flex; justify-content: center; align-items: center; min-height: 100vh; margin: 0; }
.container { background: #fff; padding: 30px 40px; border-radius: 12px; box-shadow: 0 8px 20px rgba(0,0,0,0.2); width: 800px; }
h2 { text-align: center; color: #6a1b9a; margin-bottom: 20px; }
table { width: 100%; border-collapse: collapse; }
th, td { padding: 12px; border: 1px solid #764ba2; text-align: left; }
th { background-color: #764ba2; color: #fff; }
tr:nth-child(even) { background-color: #f3e6ff; }
.delete-btn { color: #fff; background-color: #e53935; padding: 6px 10px; border-radius: 5px; text-decoration: none; font-size: 14px; }
.delete-btn:hover { background-color: #c62828; }
.back-btn { display: block; margin-top: 15px; text-align: center; text-decoration: none; color: #764ba2; font-weight: bold; }
.back-btn:hover { text-decoration: underline; }
</style>
</head>
<body>

<div class="container">
    <h2><i class="fas fa-eye"></i> View Homework</h2>

    <table>
        <thead>
            <tr>
                <th>Class</th>
                <th>Homework</th>
                <th>Assigned At</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php if (!empty($homeworks)) : ?>
                <?php foreach ($homeworks as $hw) : ?>
                    <tr>
                        <!-- Use 'class' instead of 'student_class' -->
                        <td><?= htmlspecialchars($hw['class_id'] ?: 'N/A') ?></td>
                        <td><?= htmlspecialchars($hw['homework_text']) ?></td>
                        <td><?= htmlspecialchars($hw['assigned_at']) ?></td>
                        <td>
                            <a class="delete-btn" href="view-homework.php?delete_id=<?= $hw['id'] ?>" onclick="return confirm('Are you sure you want to delete this homework?');">
                                <i class="fas fa-trash"></i> Delete
                            </a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php else : ?>
                <tr>
                    <td colspan="4" style="text-align:center;">No homework assigned yet.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>

    <a class="back-btn" href="dashboard.php"><i class="fas fa-arrow-left"></i> Back to Dashboard</a>
</div>

</body>
</html>
