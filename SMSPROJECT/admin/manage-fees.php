<?php
session_start();
include('includes/dbconnection.php');

if (!isset($_SESSION['adminid'])) {
    header("Location: login.php");
    exit();
}

// Delete fee
if (isset($_GET['del'])) {
    $id = intval($_GET['del']);
    $del_sql = "DELETE FROM fees WHERE id = :id";
    $del_query = $dbh->prepare($del_sql);
    $del_query->bindParam(':id', $id, PDO::PARAM_INT);
    $del_query->execute();
    echo "<script>alert('✅ Fee deleted successfully!'); window.location='manage-fees.php';</script>";
}

// Fetch all fees
$sql = "SELECT f.id, f.amount, f.description, f.due_date, c.class_id 
        FROM fees f
        JOIN classes c ON f.class_id = c.id
        ORDER BY f.id DESC";
$query = $dbh->prepare($sql);
$query->execute();
$fees = $query->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Manage Fees</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
@import url('https://fonts.googleapis.com/css2?family=Montserrat:wght@400;600&display=swap');

* { margin:0; padding:0; box-sizing:border-box; font-family:'Montserrat', sans-serif; }

body {
  min-height:100vh;
  display:flex;
  justify-content:center;
  align-items:flex-start;
  background: linear-gradient(-45deg, #667eea, #764ba2, #ff758c, #ff7eb3);
  background-size: 400% 400%;
  animation: gradientBG 15s ease infinite;
  padding: 50px 0;
}

@keyframes gradientBG {
  0%{background-position:0% 50%}
  50%{background-position:100% 50%}
  100%{background-position:0% 50%}
}

.container {
  background: rgba(255,255,255,0.95);
  padding: 30px 40px;
  border-radius: 20px;
  max-width: 1000px;
  width: 95%;
  box-shadow: 0 20px 40px rgba(0,0,0,0.25);
  border-top: 6px solid #764ba2;
}

h2 {
  color: #764ba2;
  margin-bottom: 25px;
  text-align:center;
}

.table th, .table td {
  vertical-align: middle !important;
}

a.delete-btn { color: #fff; background-color: #e74c3c; padding: 5px 12px; border-radius: 6px; text-decoration: none; }
a.delete-btn:hover { background-color: #c0392b; }
a.edit-btn { color: #fff; background-color: #5e3ea0; padding: 5px 12px; border-radius: 6px; text-decoration: none; }
a.edit-btn:hover { background-color: #4b338a; }

.btn-primary { background-color: #764ba2; border:none; }
.btn-primary:hover { background-color: #5e3ea0; }
.btn-secondary { background-color: #667eea; border:none; }
.btn-secondary:hover { background-color: #5563c1; }

p { text-align:center; margin-top:20px; font-size:16px; color:#333; }
</style>
</head>
<body>
<div class="container">
<h2>Manage Fees</h2>
<a href="add-fees.php" class="btn btn-primary mb-3">➕ Add New Fee</a>

<?php if(count($fees) > 0): ?>
<table class="table table-bordered">
    <thead>
        <tr>
            <th>ID</th>
            <th>Class</th>
            <th>Amount</th>
            <th>Description</th>
            <th>Due Date</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach($fees as $fee): ?>
        <tr>
            <td><?= htmlspecialchars($fee['id']); ?></td>
            <td><?= htmlspecialchars($fee['class_id']); ?></td>
            <td><?= htmlspecialchars($fee['amount']); ?></td>
            <td><?= htmlspecialchars($fee['description']); ?></td>
            <td><?= htmlspecialchars($fee['due_date']); ?></td>
            <td>
                <a href="edit-fees.php?id=<?= $fee['id']; ?>" class="edit-btn">✏️ Edit</a>
                <a href="manage-fees.php?del=<?= $fee['id']; ?>" class="delete-btn" onclick="return confirm('Are you sure you want to delete this fee?');">🗑 Delete</a>
            </td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>
<?php else: ?>
<p>No fees added yet.</p>
<?php endif; ?>

<a href="dashboard.php" class="btn btn-secondary mt-3">← Back to Dashboard</a>
</div>
</body>
</html>
