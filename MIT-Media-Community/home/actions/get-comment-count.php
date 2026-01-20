<?php
require '../../config.php'; // your db connection

if (isset($_GET['post_id'])) {
    $post_id = $_GET['post_id'];

    $stmt = $conn->prepare("SELECT COUNT(*) as count FROM comments WHERE post_id = ?");
    $stmt->bind_param("s", $post_id);
    $stmt->execute();
    $result = $stmt->get_result()->fetch_assoc();

    echo json_encode([
        'status' => 'success',
        'count' => $result['count']
    ]);
} else {
    echo json_encode([
        'status' => 'error',
        'message' => 'Missing post ID'
    ]);
}
?>
