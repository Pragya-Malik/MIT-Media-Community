<?php
session_start();

$user = $_POST['user'];
$pass = $_POST['pass'];

if ($user == "mitmediacommunity" && $pass == "mit@2004") {
    $_SESSION["mitmediacommunity"] = "project";
    
    header("Location: https://dprdigitalinnovations.com/mit-media-community/admin/departments");
    exit(); 
} else {
    // Set an error message
    $_SESSION['error'] = "Invalid username or password.";
    
    // Redirect back to the login page
    header("Location: index.php");
    exit(); 
}
?>
