<?php
include_once('includes/dbconnection.php');

if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    $id = $_GET['id'];

    $sql = "DELETE FROM tblstudents WHERE id = :id";
    $query = $dbh->prepare($sql);
    $query->bindParam(':id', $id, PDO::PARAM_INT);

    if ($query->execute()) {
        header("Location: view-students.php");
        exit;
    } else {
        echo "Error deleting student.";
    }
} else {
    echo "Invalid request.";
}
?>
