<?php
include('../includes/dbconnection.php'); // Database connection
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Classes - Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(to right, #a64ca6, #7d3bb1);
            font-family: 'Segoe UI', sans-serif;
            min-height: 100vh;
            padding: 30px 0;
        }
        .container {
            max-width: 700px;
            background: #fff;
            padding: 30px 40px;
            border-radius: 12px;
            box-shadow: 0px 8px 20px rgba(0,0,0,0.2);
        }
        h3 { color: #6a1b9a; text-align: center; margin-bottom: 25px; }
        .table th, .table td { vertical-align: middle; text-align: center; }
        .btn-primary { background-color: #7d3bb1; border: none; }
        .btn-primary:hover { background-color: #6a1b9a; transform: scale(1.03); }
        .btn-danger:hover { transform: scale(1.03); }
        .back-btn { display: block; margin-top: 20px; text-align: center; color: #7d3bb1; text-decoration: none; font-weight: bold; }
        .back-btn:hover { text-decoration: underline; }
    </style>
</head>
<body>

<div class="container">
    <h3>📚 Class Management (8th, 9th, 10th)</h3>

    <?php
    // Add class handler
    if (isset($_POST['add_class'])) {
        $class_name = trim($_POST['class_name']);

        if (!empty($class_name) && in_array($class_name, ['8th','9th','10th'])) {
            // Check if class already exists
            $check_stmt = $conn->prepare("SELECT * FROM classes WHERE class_name = ?");
            $check_stmt->bind_param("s", $class_name);
            $check_stmt->execute();
            $check_res = $check_stmt->get_result();
            
            if ($check_res->num_rows == 0) {
                $stmt = $conn->prepare("INSERT INTO classes (class_name) VALUES (?)");
                $stmt->bind_param("s", $class_name);
                if ($stmt->execute()) {
                    echo '<div class="alert alert-success text-center">Class added successfully!</div>';
                } else {
                    echo '<div class="alert alert-danger text-center">Failed to add class. Try again.</div>';
                }
            } else {
                echo '<div class="alert alert-warning text-center">Class already exists!</div>';
            }
        } else {
            echo '<div class="alert alert-warning text-center">Please select only 8th, 9th, or 10th class.</div>';
        }
    }

    // Delete handler
    if (isset($_GET['delete'])) {
        $delete_id = intval($_GET['delete']);
        $stmt = $conn->prepare("DELETE FROM classes WHERE id = ?");
        $stmt->bind_param("i", $delete_id);
        if ($stmt->execute()) {
            echo '<div class="alert alert-danger text-center">Class deleted successfully!</div>';
        } else {
            echo '<div class="alert alert-danger text-center">Failed to delete class.</div>';
        }
    }
    ?>

    <!-- Add Class Form -->
    <form method="POST" class="mb-4">
        <div class="row g-3">
            <div class="col-md-12">
                <label for="class_name" class="form-label">Select Class</label>
                <select name="class_name" class="form-control" required>
                    <option value="">-- Select Class --</option>
                    <?php
                    $all_classes = ['8th','9th','10th'];
                    $classes_result = $conn->query("SELECT class_name FROM classes");
                    $existing_classes = [];
                    while ($c = $classes_result->fetch_assoc()) {
                        $existing_classes[] = $c['class_name'];
                    }
                    foreach ($all_classes as $class) {
                        if (!in_array($class, $existing_classes)) {
                            echo "<option value='$class'>$class</option>";
                        }
                    }
                    ?>
                </select>
            </div>
        </div>
        <div class="mt-3 text-end">
            <button type="submit" name="add_class" class="btn btn-primary"><i class="fa fa-plus"></i> Add Class</button>
        </div>
    </form>

    <!-- Class List -->
    <h5>Existing Classes</h5>
    <table class="table table-bordered table-hover mt-3">
        <thead class="table-primary">
            <tr>
                <th>Class Name</th>
                <th>Total Students</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $result = $conn->query("SELECT * FROM classes ORDER BY id ASC");
            if ($result->num_rows > 0):
                while ($row = $result->fetch_assoc()):
                    $class_id = $row['id'];
                    $class_name = $row['class_name'];

                    // Count students linked to this class
                    $stmt = $conn->prepare("SELECT COUNT(*) AS total FROM tblstudents WHERE class_id = ?");
                    $stmt->bind_param("i", $class_id);
                    $stmt->execute();
                    $res = $stmt->get_result()->fetch_assoc();
            ?>
            <tr>
                <td><?= htmlspecialchars($class_name) ?></td>
                <td><?= $res['total'] ?></td>
                <td>
                    <a href="?delete=<?= $row['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure you want to delete this class?')">
                        <i class="fa fa-trash"></i> Delete
                    </a>
                </td>
            </tr>
            <?php
                endwhile;
            else:
                echo '<tr><td colspan="3" class="text-center">No classes found.</td></tr>';
            endif;
            ?>
        </tbody>
    </table>

    <a href="dashboard.php" class="back-btn">⬅ Back to Dashboard</a>
</div>

</body>
</html>
