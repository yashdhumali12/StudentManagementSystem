<?php
session_start();
include('includes/dbconnection.php');

if (!isset($_SESSION['adminid'])) {
    header("Location: login.php");
    exit();
}

if (isset($_POST['submit'])) {
    $class_id = $_POST['class'];
    $amount = $_POST['amount'];
    $due_date = $_POST['due_date'];
    $description = $_POST['description'];

    $sql = "INSERT INTO fees (class_id, amount, due_date, description) 
            VALUES (:class_id, :amount, :due_date, :description)";
    $query = $dbh->prepare($sql);
    $query->bindParam(':class_id', $class_id, PDO::PARAM_INT);
    $query->bindParam(':amount', $amount);
    $query->bindParam(':due_date', $due_date);
    $query->bindParam(':description', $description);

    if ($query->execute()) {
        echo "<script>alert('✅ Fee added successfully!');</script>";
    } else {
        echo "<script>alert('❌ Error adding fee.');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Add Fee</title>
<style>
body { font-family: Arial; background: #f2f2f2; }
.container { max-width: 500px; margin: 50px auto; background: #fff; padding: 30px; border-radius: 10px; box-shadow: 0 0 10px rgba(0,0,0,0.1); }
input, select, textarea, button { width: 100%; padding: 10px; margin: 10px 0; border-radius: 6px; border: 1px solid #ccc; }
button { background-color: #764ba2; color: #fff; border: none; cursor: pointer; }
button:hover { background-color: #5e3ea0; }
</style>
</head>
<body>
<div class="container">
<h2>Add Fee</h2>
<form method="POST">
    <label>Select Class</label>
    <select name="class" required>
        <option value="" disabled selected>Select Class</option>
        <?php
        $stmt = $dbh->query("SELECT id, class_id FROM classes ORDER BY id ASC");
        $classes = $stmt->fetchAll(PDO::FETCH_ASSOC);
        foreach ($classes as $c) {
            echo '<option value="'.$c['id'].'">'.$c['class_id'].'</option>';
        }
        ?>
    </select>

    <label>Amount</label>
    <input type="number" name="amount" required placeholder="Enter fee amount">

    <label>Due Date</label>
    <input type="date" name="due_date" required>

    <label>Description</label>
    <textarea name="description" placeholder="Optional description"></textarea>

    <button type="submit" name="submit">Add Fee</button>
</form>
<a href="dashboard.php">← Back to Dashboard</a>
</div>
</body>
</html>
