<?php
session_start(); // Start session

// Unset all session variables
$_SESSION = array();

// Destroy the session
session_destroy();

// Redirect to login page or homepage
header("Location: https://dprdigitalinnovations.com/mit-media-community/login/");
exit();
?>
