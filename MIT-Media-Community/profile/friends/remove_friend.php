<?php
include '../../config.php';
session_start();

header('Content-Type: application/json');

$loggedInStudentId = $_SESSION['student_id'] ?? null;

if (!$loggedInStudentId) {
    echo json_encode(['success' => false, 'message' => 'User not logged in.']);
    exit;
}

$friendId = $_POST['friend_id'] ?? null;

if (!$friendId) {
    echo json_encode(['success' => false, 'message' => 'Friend ID not provided.']);
    exit;
}

// Get current user's friends list
function getFriendList($conn, $studentId) {
    $query = "SELECT friends FROM users WHERE student_id = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("s", $studentId);
    $stmt->execute();
    $stmt->bind_result($friendsJson);
    $stmt->fetch();
    $stmt->close();

    $friends = json_decode($friendsJson, true);
    return is_array($friends) ? $friends : [];
}

// Update friend list for user
function updateFriendList($conn, $studentId, $updatedList) {
    $friendsJson = json_encode($updatedList);
    $query = "UPDATE users SET friends = ? WHERE student_id = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("ss", $friendsJson, $studentId);
    $success = $stmt->execute();
    $stmt->close();
    return $success;
}

// Step 1: Remove friend from both users' friend lists
$currentUserFriends = getFriendList($conn, $loggedInStudentId);
$updatedUserFriends = array_values(array_diff($currentUserFriends, [$friendId]));

$friendUserFriends = getFriendList($conn, $friendId);
$updatedFriendFriends = array_values(array_diff($friendUserFriends, [$loggedInStudentId]));

$userUpdated = updateFriendList($conn, $loggedInStudentId, $updatedUserFriends);
$friendUpdated = updateFriendList($conn, $friendId, $updatedFriendFriends);

if ($userUpdated && $friendUpdated) {
    // Step 2: Delete from friend_requests table if status is accepted
    $deleteQuery = "DELETE FROM friend_requests 
                    WHERE status = 'accepted' AND 
                    ((sender_id = ? AND receiver_id = ?) OR (sender_id = ? AND receiver_id = ?))";
    $stmt = $conn->prepare($deleteQuery);
    $stmt->bind_param("ssss", $loggedInStudentId, $friendId, $friendId, $loggedInStudentId);
    $stmt->execute();
    $stmt->close();

    echo json_encode(['success' => true]);
} else {
    echo json_encode(['success' => false, 'message' => 'Failed to update friend lists.']);
}


?>