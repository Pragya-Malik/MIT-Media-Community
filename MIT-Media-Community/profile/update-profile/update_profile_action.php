<?php
session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);

include '../../config.php';

// Ensure user is logged in
if (!isset($_SESSION['student_id'])) {
    die("Error: User is not logged in.");
}

$student_id = $_SESSION['student_id'];

// Ensure database connection is working
if (!$conn) {
    die("Database connection failed: " . mysqli_connect_error());
}

// Sanitize input
$full_name = isset($_POST['full_name']) ? mysqli_real_escape_string($conn, $_POST['full_name']) : '';
$course = isset($_POST['course']) ? mysqli_real_escape_string($conn, $_POST['course']) : '';
$year = isset($_POST['year']) ? mysqli_real_escape_string($conn, $_POST['year']) : '';
$portfolio = isset($_POST['portfolio']) ? mysqli_real_escape_string($conn, $_POST['portfolio']) : '';
$bio = isset($_POST['bio']) ? mysqli_real_escape_string($conn, $_POST['bio']) : '';

// Get old profile pic and cover photo
$query = "SELECT profile_pic, cover_photo FROM users WHERE student_id='$student_id'";
$result = mysqli_query($conn, $query);
$user = mysqli_fetch_assoc($result);

$profile_pic = $user['profile_pic'];
$cover_photo = $user['cover_photo'];

// Define upload directories
$profile_upload_dir = $_SERVER['DOCUMENT_ROOT'] . '/mit-media-community/sign-up/profile/';
$cover_upload_dir = $_SERVER['DOCUMENT_ROOT'] . '/mit-media-community/sign-up/cover-photo/';

// Ensure directories exist
if (!is_dir($profile_upload_dir)) {
    mkdir($profile_upload_dir, 0775, true);
}
if (!is_dir($cover_upload_dir)) {
    mkdir($cover_upload_dir, 0775, true);
}

// Handle profile picture upload
if (!empty($_FILES['profile_picture']['name'])) {
    if ($_FILES['profile_picture']['error'] === UPLOAD_ERR_OK) {
        $profile_pic_name = time() . "_" . basename($_FILES['profile_picture']['name']);
        $profile_pic_path = $profile_upload_dir . $profile_pic_name;

        if (move_uploaded_file($_FILES['profile_picture']['tmp_name'], $profile_pic_path)) {
            $profile_pic = 'profile/' . $profile_pic_name; // Save relative path
        }
    }
}

// Handle cover photo upload
if (!empty($_FILES['cover_photo']['name'])) {
    if ($_FILES['cover_photo']['error'] === UPLOAD_ERR_OK) {
        $cover_photo_name = time() . "_" . basename($_FILES['cover_photo']['name']);
        $cover_photo_path = $cover_upload_dir . $cover_photo_name;

        if (move_uploaded_file($_FILES['cover_photo']['tmp_name'], $cover_photo_path)) {
            $cover_photo = 'cover-photo/' . $cover_photo_name; // Save relative path
        }
    }
}

// Construct update query dynamically
$update_fields = [];

if (!empty($full_name)) $update_fields[] = "full_name='$full_name'";
if (!empty($course)) $update_fields[] = "course='$course'";
if (!empty($year)) $update_fields[] = "year='$year'";
if (!empty($portfolio)) $update_fields[] = "portfolio='$portfolio'";
if (!empty($bio)) $update_fields[] = "bio='$bio'";
if (!empty($_FILES['profile_picture']['name'])) $update_fields[] = "profile_pic='$profile_pic'";
if (!empty($_FILES['cover_photo']['name'])) $update_fields[] = "cover_photo='$cover_photo'";

// If no fields were updated, do nothing
if (!empty($update_fields)) {
    $update_query = "UPDATE users SET " . implode(', ', $update_fields) . " WHERE student_id='$student_id'";
    
    if (mysqli_query($conn, $update_query)) {
        echo "<script>alert('Profile updated successfully!'); window.location.href='https://dprdigitalinnovations.com/mit-media-community/profile/?success=1';</script>";
    } else {
        echo "<script>alert('Error updating profile: " . mysqli_error($conn) . "'); window.location.href='https://dprdigitalinnovations.com/mit-media-community/profile/?error=1';</script>";
    }
}

exit();
?>
