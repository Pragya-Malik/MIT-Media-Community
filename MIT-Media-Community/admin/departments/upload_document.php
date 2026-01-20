<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

include '../config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['file']) && isset($_POST['dept_id'])) {
    $dept_id = intval($_POST['dept_id']);

    // Optional: Verify department
    $dept_check = $conn->prepare("SELECT full_name FROM departments WHERE id = ?");
    $dept_check->bind_param("i", $dept_id);
    $dept_check->execute();
    $dept_check->bind_result($course_name);
    if (!$dept_check->fetch()) {
        die("Department not found.");
    }
    $dept_check->close();

    $upload_dir = 'uploads/';
    if (!is_dir($upload_dir)) {
        mkdir($upload_dir, 0755, true);
    }

    $filename = basename($_FILES['file']['name']);
    $target_path = $upload_dir . time() . '_' . $filename;

    if (move_uploaded_file($_FILES['file']['tmp_name'], $target_path)) {
        // Store in database
        $stmt = $conn->prepare("INSERT INTO notes (department_id, title, file_path) VALUES (?, ?, ?)");
        $stmt->bind_param("iss", $dept_id, $filename, $target_path);
        $stmt->execute();
        $stmt->close();

        // Redirect with success flag
        header("Location: manage_folder.php?dept_id=$dept_id&success=1");
        exit;
    } else {
        echo "Failed to upload file.";
    }
} else {
    echo "Invalid request.";
}
?>
