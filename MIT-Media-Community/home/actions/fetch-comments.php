<?php
include '../../config.php';

$post_id = $_GET['post_id'] ?? '';

if (!$post_id) {
    echo json_encode(['status' => 'error', 'message' => 'Missing post ID']);
    exit();
}

$sql = "SELECT c.comment_text, c.created_at, u.full_name, u.profile_pic
        FROM comments c
        JOIN users u ON c.student_id = u.student_id
        WHERE c.post_id = ?
        ORDER BY c.created_at DESC";

$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $post_id);
$stmt->execute();
$result = $stmt->get_result();

$comments = [];
while ($row = $result->fetch_assoc()) {
    $comments[] = [
        'full_name' => $row['full_name'],
        'profile_pic' => $row['profile_pic'],
        'comment_text' => $row['comment_text'],
        'created_at' => $row['created_at']
    ];
}

echo json_encode(['status' => 'success', 'comments' => $comments]);
?>
