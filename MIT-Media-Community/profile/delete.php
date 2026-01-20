<?php
header('Content-Type: application/json');
include '../config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['post_id'])) {
    $post_id = $_POST['post_id'];

    // Get the media URL to delete the file
    $media_result = $conn->query("SELECT media_url FROM posts WHERE id = $post_id");
    if ($media_result && $media_result->num_rows > 0) {
        $media = $media_result->fetch_assoc();
        $media_url = $media['media_url'];

        if (!empty($media_url)) {
            $file_path = "new-post/uploads/" . $media_url;
            if (file_exists($file_path)) {
                unlink($file_path); // delete the file
            }
        }

        // Now delete the post
        $delete = $conn->query("DELETE FROM posts WHERE id = $post_id");
        if ($delete) {
            echo json_encode(['status' => 'success', 'message' => 'Post deleted successfully.']);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Failed to delete post from DB.']);
        }
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Post not found.']);
    }
} else {
    echo json_encode(['status' => 'error', 'message' => 'Invalid request.']);
}
?>
