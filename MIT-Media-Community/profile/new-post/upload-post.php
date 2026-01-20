<?php
session_start(); // Start session at the top

if (!isset($_SESSION['student_id'])) {
    header("Location: https://dprdigitalinnovations.com/mit-media-community/login/");
    exit();
}

include '../../config.php'; // Database connection

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $student_id = $_SESSION['student_id']; // Fetch the logged-in student's ID from session
    $post_content = isset($_POST["post_content"]) ? trim($_POST["post_content"]) : "";
    $media_type = "text"; // Default to text post
    $media_url = NULL;

    // Handle media upload if a file is provided
    if (!empty($_FILES["media_files"]["name"][0])) {
        $upload_dir = "uploads/"; // Upload folder
        if (!is_dir($upload_dir)) {
            mkdir($upload_dir, 0777, true);
        }

        $file_name = time() . "_" . basename($_FILES["media_files"]["name"][0]); // Unique file name
        $target_file = $upload_dir . $file_name;
        $file_type = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));

        // Allowed media types
        $allowed_images = ["jpg", "jpeg", "png", "gif"];
        $allowed_videos = ["mp4", "avi", "mov"];

        if (in_array($file_type, $allowed_images)) {
            $media_type = "image";
        } elseif (in_array($file_type, $allowed_videos)) {
            $media_type = "video";
        } else {
            die("Invalid file format.");
        }

        if (move_uploaded_file($_FILES["media_files"]["tmp_name"][0], $target_file)) {
            $media_url = "uploads/" . $file_name;
        } else {
            die("Error uploading file.");
        }
    }

    // Insert post into database
    $stmt = $conn->prepare("INSERT INTO posts (student_id, post_content, media_type, media_url) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssss", $student_id, $post_content, $media_type, $media_url);

    if ($stmt->execute()) {
        echo "<script>alert('Post Uploaded Successfully!'); window.location.href='https://dprdigitalinnovations.com/mit-media-community/profile/?success=1';</script>";
    } else {
        echo "Error: " . $stmt->error;
    }

    $stmt->close();
    $conn->close();
}
?>
