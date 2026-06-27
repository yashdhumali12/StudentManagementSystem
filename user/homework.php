<?php
session_start();
include_once('../includes/dbconnection.php');

if (!isset($_SESSION['uid'])) {
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>View Homework</title>
</head>
<body>
    <h2>📘 Homework List</h2>
    <a href="dashboard.php">⬅ Back to Dashboard</a><br><br>

    <table border="1" cellpadding="10">
        <tr>
            <th>#</th>
            <th>Subject</th>
            <th>Homework</th>
            <th>Given On</th>
        </tr>

        <?php
        $sql = "SELECT * FROM homework ORDER BY given_on DESC";
        $query = $dbh->prepare($sql);
        $query->execute();
        $results = $query->fetchAll(PDO::FETCH_OBJ);
        $cnt = 1;

        foreach ($results as $row) {
            echo "<tr>
                    <td>" . $cnt++ . "</td>
                    <td>" . htmlspecialchars($row->subject) . "</td>
                    <td>" . htmlspecialchars($row->description) . "</td>
                    <td>" . htmlspecialchars($row->given_on) . "</td>
                  </tr>";
        }
        ?>
    </table>
</body>
</html>