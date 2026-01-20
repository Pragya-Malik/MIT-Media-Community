<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['student_id'])) {
    header("Location: https://dprdigitalinnovations.com/mit-media-community/login/");
    exit();
}

include '../config.php';
$loggedInStudentId = $_SESSION['student_id'];

// Get users you've chatted with
$stmt = $conn->prepare("
    SELECT u.student_id, u.full_name, u.profile_pic,
        (SELECT m1.message FROM messages m1 
         WHERE ((m1.sender_id = ? AND m1.receiver_id = u.student_id) OR 
                (m1.sender_id = u.student_id AND m1.receiver_id = ?)) 
         ORDER BY m1.created_at DESC LIMIT 1) AS last_message,
        (SELECT m2.created_at FROM messages m2 
         WHERE ((m2.sender_id = ? AND m2.receiver_id = u.student_id) OR 
                (m2.sender_id = u.student_id AND m2.receiver_id = ?)) 
         ORDER BY m2.created_at DESC LIMIT 1) AS last_time
    FROM users u
    WHERE u.student_id != ? 
      AND EXISTS (
        SELECT 1 FROM messages 
        WHERE (sender_id = u.student_id AND receiver_id = ?) OR 
              (sender_id = ? AND receiver_id = u.student_id)
    )
    ORDER BY last_time DESC
");

$stmt->bind_param("sssssss", 
    $loggedInStudentId, $loggedInStudentId, 
    $loggedInStudentId, $loggedInStudentId, 
    $loggedInStudentId, 
    $loggedInStudentId, $loggedInStudentId);

$stmt->execute();
$result = $stmt->get_result();
$users = $result->fetch_all(MYSQLI_ASSOC);
$stmt->close();

// Fetch unread counts
$unreadStmt = $conn->prepare("SELECT sender_id, COUNT(*) as unread_count FROM messages WHERE receiver_id = ? AND is_read = 0 GROUP BY sender_id");
$unreadStmt->bind_param("s", $loggedInStudentId);
$unreadStmt->execute();
$unreadResult = $unreadStmt->get_result();
$unreadCounts = [];
while ($row = $unreadResult->fetch_assoc()) {
    $unreadCounts[$row['sender_id']] = $row['unread_count'];
}
$unreadStmt->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Message - MIT Media Community</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4">
    <link rel="icon" type="image/x-icon" href="https://dprdigitalinnovations.com/mit-media-community/home/assets/logo.png">
</head>
<body class="bg-gray-100 h-screen flex">

<!-- Left Sidebar -->
<?php include '../left-sidebar/index.php'; ?>

<div class="flex-1 px-2 py-4 sm:px-4 lg:px-6 mr-0 lg:mr-64 ml-0 lg:ml-64 overflow-y-auto h-full pb-24" id="main_section">
    <h2 class="text-2xl sm:text-3xl font-bold text-white bg-blue-500 px-3 py-2 sm:py-3 rounded-lg text-center sm:text-left">📧 Messages</h2>

    <div class="w-full mx-auto bg-white rounded-2xl shadow-xl overflow-hidden border border-gray-200 mt-4">
        <!-- Header with title and search box -->
        <div class="p-4 sm:p-6 border-b border-gray-100">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                <h3 class="text-xl sm:text-2xl font-semibold text-gray-800 text-center sm:text-left">Inbox</h3>
                <input type="text" id="searchBox" placeholder="🔍 Search messages..." class="w-full sm:w-72 px-4 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-400"/>
            </div>
        </div>

        <!-- Chat list section -->
        <div class="divide-y overflow-y-auto max-h-[70vh] bg-gray-50" id="chatList">
            <?php foreach ($users as $user): 
                $fullName = htmlspecialchars($user['full_name']);
                $profile = 'https://dprdigitalinnovations.com/mit-media-community/sign-up/' . htmlspecialchars($user['profile_pic']);
                $lastMessage = htmlspecialchars($user['last_message'] ?? '');
                $time = $user['last_time'] ? date("g:i A, d M", strtotime($user['last_time'])) : "";
                $unread = $unreadCounts[$user['student_id']] ?? 0;
            ?>
            <a href="#" 
                class="chat-link" 
                data-id="<?= $user['student_id'] ?>" 
                data-href="message-bot/?receiver_id=<?= $user['student_id'] ?>">
                <div class="flex items-center px-4 py-3 hover:bg-white transition-colors cursor-pointer">
                    <img src="<?= $profile ?>" class="w-10 h-10 sm:w-12 sm:h-12 rounded-full object-cover shadow-sm" alt="Profile">
                    <div class="ml-3 sm:ml-4 flex-1">
                        <div class="flex flex-col sm:flex-row sm:justify-between sm:items-center">
                            <h4 class="text-sm sm:text-base font-semibold text-gray-900"><?= $fullName ?></h4>
                            <span class="text-xs sm:text-sm text-gray-400 mt-1 sm:mt-0"><?= $time ?></span>
                        </div>
                        <div class="flex items-center text-sm text-gray-700 mt-1">
                            <p class="text-xs sm:text-sm truncate"><?= $lastMessage ?></p>
                            <?php if ($unread > 0): ?>
                                <span class="ml-2 bg-red-500 text-white text-xs font-bold px-2 py-1 rounded-full">
                                    <?= $unread ?>
                                </span>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </a>
            <?php endforeach; ?>
        </div>
    </div>
</div>

<!-- Right Sidebar -->
<?php include '../right-sidebar/index.php'; ?>
<?php include '../bottom-navbar/index.php'; ?>

<!-- Scripts -->
<script>
    const searchBox = document.getElementById('searchBox');
    const chatList = document.getElementById('chatList');

    searchBox.addEventListener('input', function() {
        const filter = searchBox.value.toLowerCase();
        const chats = chatList.querySelectorAll('a');

        chats.forEach(chat => {
            const name = chat.querySelector('h4').textContent.toLowerCase();
            chat.style.display = name.includes(filter) ? 'flex' : 'none';
        });
    });

    // AJAX to mark messages as read
    document.querySelectorAll('.chat-link').forEach(link => {
        link.addEventListener('click', function(e) {
            e.preventDefault();
            const receiverId = this.getAttribute('data-id');
            const redirectUrl = this.getAttribute('data-href');

            fetch('mark-as-read.php', {
                method: 'POST',
                headers: {'Content-Type': 'application/x-www-form-urlencoded'},
                body: 'receiver_id=' + encodeURIComponent(receiverId)
            }).then(res => res.json()).then(data => {
                if (data.status === 'success') {
                    window.location.href = redirectUrl;
                } else {
                    alert('Failed to mark messages as read.');
                }
            });
        });
    });
</script>
</body>
</html>
