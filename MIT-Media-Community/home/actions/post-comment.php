<?php
session_start();
include '../../config.php';
header('Content-Type: application/json');

if (!isset($_SESSION['student_id'])) {
    echo json_encode(['status' => 'error', 'message' => 'Not logged in']);
    exit();
}

$student_id = $_SESSION['student_id'];
$post_id = $_POST['post_id'] ?? '';
$comment = trim($_POST['comment'] ?? '');

if (!$post_id || !$comment) {
    echo json_encode(['status' => 'error', 'message' => 'Missing post ID or comment']);
    exit();
}

// Insert into comments table
$stmt = $conn->prepare("INSERT INTO comments (post_id, student_id, comment_text, created_at) VALUES (?, ?, ?, NOW())");
$stmt->bind_param("sss", $post_id, $student_id, $comment);

if ($stmt->execute()) {
    // Update post's comment count and comments_json
    $result = $conn->query("SELECT comments_json, comments FROM posts WHERE id = '$post_id'");
    $row = $result->fetch_assoc();

    $comments_json = json_decode($row['comments_json'], true);
    if (!is_array($comments_json)) $comments_json = [];

    $comments_json[] = [
        "student_id" => $student_id,
        "comment" => $comment,
        "created_at" => date("Y-m-d H:i:s")
    ];

    $new_json = $conn->real_escape_string(json_encode($comments_json));
    $new_count = (int)$row['comments'] + 1;

    $conn->query("UPDATE posts SET comments = $new_count, comments_json = '$new_json' WHERE id = '$post_id'");

    echo json_encode(['status' => 'success', 'message' => 'Comment posted']);
} else {
    echo json_encode(['status' => 'error', 'message' => 'Database error: ' . $conn->error]);
}
?>
