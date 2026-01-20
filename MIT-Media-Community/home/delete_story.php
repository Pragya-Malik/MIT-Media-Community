<?php
session_start();

include '../config.php';
header('Content-Type: application/json');

$data = json_decode(file_get_contents('php://input'), true);
$mediaUrl = $data['mediaUrl'] ?? null;
$baseUrl = "https://dprdigitalinnovations.com/mit-media-community/profile/add-story/";

if (!$mediaUrl) {
    echo json_encode(['success' => false, 'message' => 'Media URL is required']);
    exit;
}

// Convert full URL to relative path
$relativePath = str_replace($baseUrl, '', $mediaUrl);

// Get logged-in student
$student_id = $_SESSION['student_id'] ?? null;
if (!$student_id) {
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit;
}

// Find the exact row that contains this media
$sql = "SELECT id, media_path FROM status WHERE student_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $student_id);
$stmt->execute();
$result = $stmt->get_result();

$found = false;

while ($row = $result->fetch_assoc()) {
    $id = $row['id'];
    $mediaPaths = json_decode($row['media_path'], true);

    if (!is_array($mediaPaths)) continue;

    if (in_array($relativePath, $mediaPaths)) {
        $found = true;

        // Remove just this media
        $updatedPaths = array_filter($mediaPaths, fn($item) => $item !== $relativePath);

        if (empty($updatedPaths)) {
            // Delete entire row if no media left
            $delStmt = $conn->prepare("DELETE FROM status WHERE id = ?");
            $delStmt->bind_param("i", $id);
            $delStmt->execute();
        } else {
            // Update media_path column
            $json = json_encode(array_values($updatedPaths));
            $updStmt = $conn->prepare("UPDATE status SET media_path = ? WHERE id = ?");
            $updStmt->bind_param("si", $json, $id);
            $updStmt->execute();
        }

        echo json_encode(['success' => true, 'message' => 'Story deleted']);
        exit;
    }
}

if (!$found) {
    echo json_encode(['success' => false, 'message' => 'Story not found']);
}
