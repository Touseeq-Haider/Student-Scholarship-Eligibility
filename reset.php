<?php
session_start();

// Clear all session data
session_unset();

// Destroy the session
session_destroy();

// Redirect back to the main page
header("Location: index.php");
exit();
?>