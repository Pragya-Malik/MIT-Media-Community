<?php
include '../../config.php';
session_start();

header('Content-Type: application/json');

if (!isset($_SESSION['student_id'])) {
    echo json_encode(['status' => 'error', 'message' => 'Not logged in']);
    exit;
}

$student_id = $_SESSION['student_id'];
$post_id = intval($_POST['post_id']); // Sanitized

// Check if already liked
$check_stmt = $conn->prepare("SELECT * FROM likes WHERE post_id = ? AND student_id = ?");
$check_stmt->bind_param("is", $post_id, $student_id);
$check_stmt->execute();
$result = $check_stmt->get_result();

if ($result->num_rows > 0) {
    // UNLIKE
    $delete_stmt = $conn->prepare("DELETE FROM likes WHERE post_id = ? AND student_id = ?");
    $delete_stmt->bind_param("is", $post_id, $student_id);
    $delete_stmt->execute();
    $liked = false;
} else {
    // LIKE
    $insert_stmt = $conn->prepare("INSERT INTO likes (post_id, student_id) VALUES (?, ?)");
    $insert_stmt->bind_param("is", $post_id, $student_id);
    $insert_stmt->execute();
    $liked = true;
}

// Get updated like count
$count_stmt = $conn->prepare("SELECT COUNT(*) AS total FROM likes WHERE post_id = ?");
$count_stmt->bind_param("i", $post_id);
$count_stmt->execute();
$count_result = $count_stmt->get_result();
$total_likes = $count_result->fetch_assoc()['total'];

// Update likes_json field
$likers_result = $conn->prepare("SELECT student_id FROM likes WHERE post_id = ?");
$likers_result->bind_param("i", $post_id);
$likers_result->execute();
$likers_data = $likers_result->get_result();

$likers = [];
while ($row = $likers_data->fetch_assoc()) {
    $likers[] = $row['student_id'];
}
$likers_json = json_encode($likers);

$update_json_stmt = $conn->prepare("UPDATE posts SET likes_json = ?, likes = ? WHERE id = ?");
$update_json_stmt->bind_param("sii", $likers_json, $total_likes, $post_id);
$update_json_stmt->execute();

// Respond with data
echo json_encode([
    'status' => 'success',
    'liked' => $liked,
    'total_likes' => $total_likes,
    'liked_by' => $likers
]);
?>
