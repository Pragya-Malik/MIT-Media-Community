<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

include '../../config.php';

if (!isset($_GET['post_id'])) {
    echo json_encode([]);
    exit;
}

$post_id = intval($_GET['post_id']);

$query = "
    SELECT u.student_id, u.full_name, u.profile_pic
    FROM likes l
    JOIN users u ON l.student_id = u.student_id
    WHERE l.post_id = $post_id
    ORDER BY l.created_at DESC
";


$result = mysqli_query($conn, $query);

if (!$result) {
    echo json_encode(["error" => "Query failed: " . mysqli_error($conn)]);
    exit;
}

$users = [];
while ($row = mysqli_fetch_assoc($result)) {
    $users[] = [
        'student_id' => $row['student_id'],
        'full_name' => $row['full_name'],
        'profile_pic' => $row['profile_pic']
    ];
}

header('Content-Type: application/json');
echo json_encode($users);
?>
