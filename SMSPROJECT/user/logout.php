<?php
session_start();

// Add a flash message before destroying session
$_SESSION['logout_message'] = "You have been logged out successfully.";

// Destroy all session data
session_unset();
session_destroy();

// Redirect to the main website home page
header("Location: index.php");
exit;
?>
