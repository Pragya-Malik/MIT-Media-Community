<?php
session_start();
ini_set('display_errors', 1);
error_reporting(E_ALL);

include '../../config.php';

// Check if user is logged in
if (!isset($_SESSION['student_id'])) {
    echo "Not logged in";
    exit();
}

$senderId = $_SESSION['student_id'];
$receiverId = $_POST['receiver_id'] ?? null;
$message = trim($_POST['message'] ?? '');
$mediaPath = null;
$mediaType = null;

// Validation
if (!$receiverId) {
    echo "Missing receiver_id";
    exit();
}

// Handle file upload if present
if (isset($_FILES['file']) && $_FILES['file']['error'] === UPLOAD_ERR_OK) {
    $relativeDir = "uploads/messages/";
    $uploadDir = __DIR__ . "/" . $relativeDir;

    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0755, true);
    }

    $fileTmp = $_FILES['file']['tmp_name'];
    $fileName = basename($_FILES['file']['name']);
    $safeName = uniqid() . "_" . preg_replace('/[^a-zA-Z0-9._-]/', '_', $fileName);
    $uploadPath = $uploadDir . $safeName;
    $mediaPath = $safeName;

    if (move_uploaded_file($fileTmp, $uploadPath)) {
        // Try to detect MIME type
        $mediaType = mime_content_type($uploadPath);

        // Fallback: use extension if mime_content_type fails
        if (!$mediaType) {
            $ext = strtolower(pathinfo($safeName, PATHINFO_EXTENSION));
            $mimeMap = [
                'jpg' => 'image/jpeg',
                'jpeg' => 'image/jpeg',
                'png' => 'image/png',
                'gif' => 'image/gif',
                'webp' => 'image/webp',
                'mp4' => 'video/mp4',
                'webm' => 'video/webm',
                'ogg' => 'video/ogg',
                'mp3' => 'audio/mpeg',
                'wav' => 'audio/wav',
                'pdf' => 'application/pdf',
                'doc' => 'application/msword',
                'docx' => 'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
                'xls' => 'application/vnd.ms-excel',
                'xlsx' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet'
            ];
            $mediaType = $mimeMap[$ext] ?? 'application/octet-stream';
        }
    } else {
        echo "File upload failed";
        exit();
    }
}

// Insert message with media_type
$stmt = $conn->prepare("INSERT INTO messages (sender_id, receiver_id, message, media_path, media_type, created_at) VALUES (?, ?, ?, ?, ?, NOW())");
$stmt->bind_param("sssss", $senderId, $receiverId, $message, $mediaPath, $mediaType);

if ($stmt->execute()) {
    echo "success";
} else {
    echo "DB error: " . $stmt->error;
}

$stmt->close();
$conn->close();
