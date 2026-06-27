<?php
session_start();
include('includes/dbconnection.php');

if (!isset($_SESSION['adminid'])) {
    header('Location: login.php');
    exit();
}

// Handle homework submission
if (isset($_POST['submit'])) {
    $class_id = $_POST['class_id'];
    $homework_text = trim($_POST['homework_text']);

    if (!empty($class_id) && !empty($homework_text)) {
        $sql = "INSERT INTO tblhomework (class_id, homework_text) 
                VALUES (:class_id, :homework_text)";
        $stmt = $dbh->prepare($sql);
        $stmt->bindParam(':class_id', $class_id, PDO::PARAM_INT);
        $stmt->bindParam(':homework_text', $homework_text, PDO::PARAM_STR);
        $stmt->execute();
        $msg = "Homework assigned successfully to the class!";
    } else {
        $error = "Please select class and enter homework.";
    }
}

// Fetch classes
$classQuery = $dbh->query("SELECT id, class_id FROM classes ORDER BY id ASC");
$classes = $classQuery->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Add Homework</title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/css/bootstrap.min.css">
</head>
<body class="bg-light">

<div class="container mt-5">
    <div class="card shadow">
        <div class="card-header bg-primary text-white">
            <h4 class="mb-0">Add Homework</h4>
        </div>
        <div class="card-body">

            <?php if(!empty($msg)) echo "<div class='alert alert-success'>$msg</div>"; ?>
            <?php if(!empty($error)) echo "<div class='alert alert-danger'>$error</div>"; ?>

            <form method="POST">
                <!-- Class Dropdown -->
                <div class="mb-3">
                    <label class="form-label">Select Class</label>
                    <select name="class_id" class="form-select" required>
                        <option value="">-- Select Class --</option>
                        <?php foreach ($classes as $c): ?>
                            <option value="<?= $c['id'] ?>"><?= htmlspecialchars($c['class_id']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <!-- Homework Text -->
                <div class="mb-3">
                    <label class="form-label">Homework</label>
                    <textarea name="homework_text" class="form-control" rows="4" required></textarea>
                </div>

                <button type="submit" name="submit" class="btn btn-primary w-100">Assign Homework</button>
            </form>
        </div>
    </div>
</div>

</body>
</html>
