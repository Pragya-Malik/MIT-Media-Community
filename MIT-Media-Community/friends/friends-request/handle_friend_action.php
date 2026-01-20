<?php
session_start();
include '../../config.php';

if (!isset($_SESSION['student_id'])) {
    header("Location: https://dprdigitalinnovations.com/mit-media-community/login/");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['request_id'], $_POST['action'])) {
    $requestId = $_POST['request_id'];
    $action = $_POST['action'];
    $currentStudentId = $_SESSION['student_id'];

    // Fetch sender and receiver from friend_requests
    $stmt = $conn->prepare("SELECT sender_id, receiver_id FROM friend_requests WHERE id = ?");
    $stmt->bind_param("i", $requestId);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($result->num_rows !== 1) {
        $_SESSION['alert'] = "Invalid request.";
        header("Location: index.php");
        exit();
    }

    $row = $result->fetch_assoc();
    $senderId = $row['sender_id'];
    $receiverId = $row['receiver_id'];

    if ($action === 'accept') {
        // Update request to accepted
        $update = $conn->prepare("UPDATE friend_requests SET status = 'accepted' WHERE id = ?");
        $update->bind_param("i", $requestId);
        $update->execute();

        // Update both users' friends list
        $userIds = [$senderId, $receiverId];
        foreach ($userIds as $userId) {
            $otherId = ($userId === $senderId) ? $receiverId : $senderId;

            $getFriends = $conn->prepare("SELECT friends FROM users WHERE student_id = ?");
            $getFriends->bind_param("s", $userId);
            $getFriends->execute();
            $friendsResult = $getFriends->get_result()->fetch_assoc();
            $friendsList = json_decode($friendsResult['friends'] ?? '[]', true);

            if (!in_array($otherId, $friendsList)) {
                $friendsList[] = $otherId;
            }

            $updatedFriendsJson = json_encode($friendsList);
            $updateFriends = $conn->prepare("UPDATE users SET friends = ? WHERE student_id = ?");
            $updateFriends->bind_param("ss", $updatedFriendsJson, $userId);
            $updateFriends->execute();
        }

        $_SESSION['alert'] = "Friend request accepted!";
    } elseif ($action === 'reject') {
        $update = $conn->prepare("UPDATE friend_requests SET status = 'rejected' WHERE id = ?");
        $update->bind_param("i", $requestId);
        $update->execute();

        $_SESSION['alert'] = "Friend request rejected.";
    }
}

header("Location: index.php");
exit();
?>
