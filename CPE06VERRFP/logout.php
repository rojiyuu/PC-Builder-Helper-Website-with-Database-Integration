<?php
session_start(); // Start the session
session_unset(); // Unset all session variables
session_destroy(); // Destroy the session

header('Location: login.html'); // Redirect to the login page after logout
exit; // Always exit after a header redirect
?>