<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
session_start();

if (!isset($_SESSION['student_id'])) {
    header("Location: https://dprdigitalinnovations.com/mit-media-community/login/");
    exit();
}

include '../../config.php';

$loggedInStudentId = $_SESSION['student_id'];
$receiverId = $_GET['receiver_id'] ?? ($_GET['friend_id'] ?? null);

if (!$receiverId) {
    die("Receiver ID not specified.");
}

// Fetch receiver details
$stmt = $conn->prepare("SELECT full_name, profile_pic FROM users WHERE student_id = ?");
$stmt->bind_param("s", $receiverId);
$stmt->execute();
$stmt->bind_result($receiverName, $receiverPic);
$userFound = $stmt->fetch();
$stmt->close();

if (!$userFound) {
    die("Receiver not found.");
}

// Fetch messages
$stmt = $conn->prepare("SELECT m.sender_id, m.message, m.media_path, m.media_type, m.created_at, u.profile_pic 
    FROM messages m 
    JOIN users u ON m.sender_id = u.student_id 
    WHERE (m.sender_id = ? AND m.receiver_id = ?) OR (m.sender_id = ? AND m.receiver_id = ?) 
    ORDER BY m.created_at ASC");
$stmt->bind_param("ssss", $loggedInStudentId, $receiverId, $receiverId, $loggedInStudentId);
$stmt->execute();
$result = $stmt->get_result();
$messages = $result->fetch_all(MYSQLI_ASSOC);
$stmt->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Chat with <?= htmlspecialchars($receiverName) ?></title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4">
    <script type="module" src="https://cdn.jsdelivr.net/npm/emoji-picker-element@^1/index.js"></script>
</head>
<body class="bg-gray-100 h-screen flex">

<?php include '../../left-sidebar/index.php'; ?>

<div class="flex flex-col h-full w-full px-2 py-2 sm:px-4 lg:px-6 lg:mr-64 lg:ml-64 pb-24">

    <!-- Header -->
    <div class="flex items-center gap-3 bg-white p-3 sm:p-4 rounded-lg shadow mb-3 sm:mb-4">
        <img src="https://dprdigitalinnovations.com/mit-media-community/sign-up/<?= htmlspecialchars($receiverPic) ?>" class="w-10 h-10 sm:w-12 sm:h-12 rounded-full object-cover">
        <div class="min-w-0">
            <h2 class="text-base sm:text-lg font-bold truncate"><?= htmlspecialchars($receiverName) ?></h2>
            <p class="text-xs sm:text-sm text-gray-500 truncate">@<?= htmlspecialchars($receiverId) ?></p>
        </div>
    </div>

    <!-- Chat Messages -->
    <div class="flex-1 overflow-y-auto bg-white rounded-lg p-3 sm:p-4 space-y-3" id="chatBox">
        <?php foreach ($messages as $msg): ?>
            <?php
            $isMe = $msg['sender_id'] === $loggedInStudentId;
            $align = $isMe ? 'justify-end' : 'justify-start';
            $bg = $isMe ? 'bg-blue-100' : 'bg-gray-100';
            $mediaPath = $msg['media_path'];
            $mediaType = $msg['media_type'];
            ?>
            <div class="flex <?= $align ?>">
                
            </div>
        <?php endforeach; ?>
    </div>

    <!-- Send Box -->
    <div class="pt-3 sm:pt-4">
        <form id="messageForm" enctype="multipart/form-data" class="flex gap-1 sm:gap-2 items-center bg-white p-2 sm:p-3 rounded-full shadow border">
            <input type="file" id="fileInput" name="file" class="hidden">
            <button type="button" onclick="document.getElementById('fileInput').click()" title="Attach file" class="text-lg sm:text-xl">📎</button>
            <input type="text" name="message" id="messageInput" placeholder="Type a message..." class="flex-1 px-3 py-2 text-sm sm:text-base border border-gray-300 rounded-full focus:outline-none focus:ring-2 focus:ring-blue-400">
            <button type="button" id="toggleEmojiBtn" class="text-lg sm:text-xl">😊</button>
            <button type="submit" class="bg-blue-500 text-white text-sm sm:text-base px-3 sm:px-4 py-2 rounded-full">Send</button>
            <input type="hidden" name="receiver_id" value="<?= htmlspecialchars($receiverId) ?>">
        </form>
        <emoji-picker id="emojiPicker" class="absolute bottom-24 right-4 hidden z-50 max-w-full sm:max-w-xs"></emoji-picker>
    </div>

</div>

<?php include '../../right-sidebar/index.php'; ?>
<?php include '../../bottom-navbar/index.php'; ?>

<script>

const messageForm = document.getElementById('messageForm');
const chatBox = document.getElementById('chatBox');
const emojiPicker = document.getElementById('emojiPicker');
const toggleEmojiBtn = document.getElementById('toggleEmojiBtn');
const messageInput = document.getElementById('messageInput');
const fileInput = document.getElementById('fileInput');
const receiverId = "<?= htmlspecialchars($receiverId) ?>";

// Show/hide emoji picker
toggleEmojiBtn.addEventListener('click', () => {
    emojiPicker.classList.toggle('hidden');
});

emojiPicker.addEventListener('emoji-click', event => {
    messageInput.value += event.detail.unicode;
    messageInput.focus();
});

// Send message via AJAX
messageForm.addEventListener('submit', async e => {
    e.preventDefault();

    const formData = new FormData(messageForm);
    const response = await fetch('send_message.php', {
        method: 'POST',
        body: formData
    });

    const result = await response.text();
    if (result.trim() === 'success') {
        messageInput.value = '';
        fileInput.value = '';
        fetchMessages(true); // force scroll to bottom
    } else {
        alert("Error sending message: " + result);
    }
});

// Track if user is at the bottom
let shouldAutoScroll = true;

chatBox.addEventListener('scroll', () => {
    const threshold = 100; // pixels from bottom to count as "at bottom"
    const atBottom = chatBox.scrollHeight - chatBox.scrollTop - chatBox.clientHeight < threshold;
    shouldAutoScroll = atBottom;
});

// Fetch messages
function fetchMessages(forceScroll = false) {
    fetch(`fetch_messages.php?receiver_id=${encodeURIComponent(receiverId)}`)
        .then(res => res.text())
        .then(html => {
            const oldScroll = chatBox.scrollTop;
            const wasEmpty = chatBox.innerHTML.trim() === '';
            chatBox.innerHTML = html;

            // Scroll only if user is at bottom or it’s the first load or forced
            if (forceScroll || wasEmpty || shouldAutoScroll) {
                chatBox.scrollTop = chatBox.scrollHeight;
            } else {
                // Optional: preserve scroll if you don’t want jumpiness
                chatBox.scrollTop = oldScroll;
            }
        });
}

// Initial load and polling every 5 seconds
fetchMessages(true);
setInterval(fetchMessages, 5000);

</script>

</body>
</html>
