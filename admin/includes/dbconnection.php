<?php
// DB credentials.
$host = 'localhost';
$dbname = 'sms_db';
$username = 'root';      // default XAMPP username
$password = '';          // default XAMPP password (usually empty)

// Establish database connection using PDO
try {
    $dbh = new PDO("mysql:host=localhost;dbname=sms_db", "root", "");
    $dbh->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    exit("Error: " . $e->getMessage());
}
?>
