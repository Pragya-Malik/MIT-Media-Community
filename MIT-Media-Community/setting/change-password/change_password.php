<?php
session_start();
include '../../config.php';

if (!isset($_SESSION['student_id'])) {
    echo "not_logged_in";
    exit;
}

$studentId = $_SESSION['student_id'];
$oldPassword = $_POST['old_password'] ?? '';
$newPassword = $_POST['new_password'] ?? '';
$confirmPassword = $_POST['confirm_password'] ?? '';

if (empty($oldPassword) || empty($newPassword) || empty($confirmPassword)) {
    echo "empty_fields";
    exit;
}

if ($newPassword !== $confirmPassword) {
    echo "password_mismatch";
    exit;
}

// Fetch current password from DB (plain text)
$stmt = $conn->prepare("SELECT password FROM users WHERE student_id = ?");
$stmt->bind_param("s", $studentId);
$stmt->execute();
$stmt->bind_result($currentPassword);
$stmt->fetch();
$stmt->close();

if ($oldPassword !== $currentPassword) {
    echo "incorrect_old_password";
    exit;
}

// Update with new password (still plain text)
$updateStmt = $conn->prepare("UPDATE users SET password = ? WHERE student_id = ?");
$updateStmt->bind_param("ss", $newPassword, $studentId);

if ($updateStmt->execute()) {
    echo "success";
} else {
    echo "update_failed";
}
$updateStmt->close();
$conn->close();
?>
