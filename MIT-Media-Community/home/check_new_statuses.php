<?php
include '../config.php';

// Replace this with actual logged-in student ID from session or auth
$loggedInStudentId = $_SESSION['student_id'] ?? null;

if ($loggedInStudentId) {
    // Get logged-in user's friends list
    $friends = [];
    $friendResult = mysqli_query($conn, "SELECT friends FROM users WHERE student_id = '$loggedInStudentId'");
    if ($row = mysqli_fetch_assoc($friendResult)) {
        $friends = json_decode($row['friends'], true) ?? [];
    }

    // Include self in the friends list for story visibility
    $friends[] = $loggedInStudentId;

    // Get last checked time from the session (or database, if you want a persistent time)
    $lastCheckedTime = $_SESSION['last_checked'] ?? 0;

    $placeholders = implode(',', array_map(fn($id) => "'" . mysqli_real_escape_string($conn, $id) . "'", $friends));

    // Get new statuses uploaded after the last checked time
    $result = mysqli_query($conn, "
        SELECT s.status_id FROM status s
        WHERE s.student_id IN ($placeholders)
          AND s.created_at > FROM_UNIXTIME($lastCheckedTime)
    ");

    // If new statuses found
    if (mysqli_num_rows($result) > 0) {
        // Update the last checked time
        $_SESSION['last_checked'] = time();
        echo json_encode(['new_status' => true]);
    } else {
        echo json_encode(['new_status' => false]);
    }
} else {
    echo json_encode(['new_status' => false]);
}
?>
