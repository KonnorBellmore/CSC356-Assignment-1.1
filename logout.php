<?php
// Start the session to access the stored login information.
session_start();

// Clear all session variables.
$_SESSION = array();

// Destroy the session to log the employee out.
session_destroy();

// Redirect the employee back to the login page.
header("Location: login.php");
exit();
?>