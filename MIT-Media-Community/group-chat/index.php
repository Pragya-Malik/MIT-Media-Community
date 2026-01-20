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

$sql = "SELECT gm.message, gm.created_at AS timestamp, u.full_name, u.profile_pic, gm.media_path, gm.message_type, gm.student_id, gm.id
        FROM group_messages gm 
        JOIN users u ON gm.student_id = u.student_id 
        WHERE gm.deleted = 0
        ORDER BY gm.created_at ASC";



$result = $conn->query($sql);
$messages = [];

if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $messages[] = $row;
    }
}

if (isset($_GET['json']) && $_GET['json'] == 1) {
    header('Content-Type: application/json');
    echo json_encode(['status' => 'success', 'messages' => $messages]);
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Group Chat - MIT Media Community</title>
    <link rel="icon" href="https://dprdigitalinnovations.com/mit-media-community/home/assets/logo.png">
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <style>
        .loader {
            width: 24px;
            height: 24px;
            border: 4px solid #f3f3f3;
            border-top: 4px solid #3b82f6;
            border-radius: 50%;
            animation: spin 1s linear infinite;
        }
        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }
    </style>
</head>
<body class="bg-gray-100 h-screen flex">

<?php include '../left-sidebar/index.php'; ?>
<div class="flex-1 p-2 lg:p-6 mr-0 lg:mr-64 ml-0 lg:ml-64 overflow-y-auto h-full pb-20" id="main_section">
    
    <!-- Group Chat Header -->
    <div class="bg-blue-500 text-white p-4 flex flex-col sm:flex-row justify-between items-start sm:items-center rounded-lg shadow-lg space-y-2 sm:space-y-0">
        <h2 class="text-xl font-bold">💬 Group Chat</h2>
        <div class="flex space-x-2 flex-wrap">
            <button onclick="startVideoCall()" class="bg-white text-blue-500 px-4 py-2 rounded-lg shadow-md hover:bg-gray-200 transition text-sm sm:text-base">
                📹 Video Call
            </button>
            <button onclick="startVoiceCall()" class="bg-white text-blue-500 px-4 py-2 rounded-lg shadow-md hover:bg-gray-200 transition text-sm sm:text-base">
                🎧 Voice Call
            </button>
        </div>
    </div>

    <!-- Chat Messages -->
    <div id="chat-box" class="p-4 overflow-y-auto space-y-4 bg-white rounded-lg shadow mt-4 max-h-[60vh] sm:max-h-[65vh]">
        <!-- Messages will be loaded dynamically -->
    </div>

    <div class="p-4 bg-white border-t flex flex-row items-center space-x-2 rounded-lg shadow-lg mt-4">
    <input type="file" id="fileInput" class="hidden">
    
    <!-- Attachment Button -->
    <button onclick="document.getElementById('fileInput').click();" class="p-2 bg-gray-300 rounded">📎</button>
    
    <!-- Resizable Textarea -->
    <textarea 
        id="messageInput" 
        rows="1"
        oninput="this.style.height = ''; this.style.height = this.scrollHeight + 'px'" 
        class="flex-1 p-2 border rounded resize-none overflow-hidden" 
        placeholder="Type a message..."></textarea>

    <!-- Emoji Button -->
  <button 
    class="p-2 bg-yellow-500 text-white rounded" 
    onclick="sendEmoji('😀')">😀</button>

<script>
function sendEmoji(emoji) {
    const input = document.getElementById('messageInput');
    input.value = emoji;
    document.querySelector('.send-button').click(); // Trigger send
}
</script>


    
    <!-- Send Button -->
    <button class="p-2 bg-blue-500 text-white rounded send-button">Send</button>
</div>

</div>

<script>
function startVideoCall() {
    const roomId = 'room-' + Math.random().toString(36).substr(2, 9); // generate unique room
    const url = 'https://dprdigitalinnovations.com/mit-media-community/group-chat/video-call/index.php?room=' + roomId;
    window.open(url, '_blank');
}
</script>


<?php include '../right-sidebar/index.php'; ?>
<!-- Bottom Navbar  -->
     <?php include '../bottom-navbar/index.php'; ?>

<script>

const chatBox = document.getElementById('chat-box');
let lastMessageCount = 0;

// These are injected from PHP session
const myStudentId = <?= json_encode($_SESSION['student_id']) ?>;
const myProfilePic = <?= json_encode($_SESSION['profile_pic'] ?? 'default.jpg') ?>;

function addMessage(msg) {
    const baseMediaUrl = "https://dprdigitalinnovations.com/mit-media-community/";
    let mediaHTML = '';

    if (msg.media_path && msg.message_type) {
        if (msg.message_type === 'image') {
            mediaHTML = `<img src="${baseMediaUrl + msg.media_path}" class="mt-2 w-full max-w-[200px] sm:max-w-[300px] rounded shadow">`;
        } else if (msg.message_type === 'video') {
            mediaHTML = `<video src="${baseMediaUrl + msg.media_path}" controls class="mt-2 w-full max-w-[250px] sm:max-w-[400px] rounded shadow"></video>`;
        } else if (msg.message_type === 'audio') {
            mediaHTML = `<audio controls class="mt-2"><source src="${baseMediaUrl + msg.media_path}"></audio>`;
        }
    }

    const isMyMessage = msg.student_id === myStudentId;

   const msgHTML = `
    <div class="flex items-start space-x-3 relative group" data-id="${msg.id}">
        <a href="https://dprdigitalinnovations.com/mit-media-community/home/user-profile/index.php?student_id=${msg.student_id}" target="_blank">
            <img src="${baseMediaUrl}sign-up/${msg.profile_pic}" class="w-10 h-10 rounded-full hover:opacity-80 transition">
        </a>
        <div class="bg-gray-200 p-3 rounded-lg shadow relative max-w-[80%]">
            <p class="text-gray-700 font-semibold">
                <a href="https://dprdigitalinnovations.com/mit-media-community/home/user-profile/index.php?student_id=${msg.student_id}" target="_blank" class="text-blue-600 hover:underline">
                    ${msg.full_name}
                </a>
            </p>
            <p class="text-gray-700 whitespace-pre-line">${msg.message}</p>
            ${mediaHTML}
            <p class="text-gray-500 text-sm mt-1">${formatTime(msg.timestamp)}</p>
            ${isMyMessage ? `<button class="absolute top-1 right-1 text-xs text-red-500 hover:underline delete-button">🗑️</button>` : ''}
        </div>
    </div>`;


    

    chatBox.insertAdjacentHTML('beforeend', msgHTML);
    chatBox.scrollTop = chatBox.scrollHeight;
}

function formatTime(datetime) {
    const date = new Date(datetime);
    return date.toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' });
}

function fetchMessages() {
    fetch('index.php?json=1')
        .then(res => res.json())
        .then(data => {
            if (data.status === 'success') {
                if (data.messages.length > lastMessageCount) {
                    const newMessages = data.messages.slice(lastMessageCount);
                    newMessages.forEach(addMessage);
                    lastMessageCount = data.messages.length;
                }
            }
        })
        .catch(error => {
            console.error('Error fetching messages:', error);
        });
}

setInterval(fetchMessages, 2000);
window.onload = fetchMessages;

document.querySelector('.send-button').addEventListener('click', () => {
    const messageInput = document.getElementById('messageInput');
    const fileInput = document.getElementById('fileInput');
    const message = messageInput.value.trim();
    const file = fileInput.files[0];

    if (!message && !file) return;

    const formData = new FormData();
    formData.append('message', message);
    if (file) formData.append('file', file);

    const loader = document.createElement('div');
    loader.className = 'flex items-start space-x-3 relative';
    loader.innerHTML = `
        <img src="https://dprdigitalinnovations.com/mit-media-community/sign-up/${myProfilePic}" class="w-10 h-10 rounded-full">
        <div class="bg-blue-100 p-3 rounded-lg shadow relative max-w-[80%]">
            <div class="loader border-blue-500"></div>
        </div>`;
    chatBox.appendChild(loader);
    chatBox.scrollTop = chatBox.scrollHeight;

    fetch('send_message.php', {
        method: 'POST',
        body: formData
    })
    .then(res => res.text())
    .then(text => {
        loader.remove();
        try {
            const json = JSON.parse(text);
            if (json.status === 'success') {
                messageInput.value = '';
                fileInput.value = '';
                fetchMessages();
            } else {
                alert(json.message || 'Failed to send message.');
            }
        } catch (e) {
            console.error('Invalid response:', text);
            alert('Unexpected error.');
        }
    })
    .catch(err => {
        loader.remove();
        console.error('Error:', err);
        alert('Network error.');
    });
});

document.getElementById('messageInput').addEventListener('keydown', function (event) {
    if (event.key === 'Enter' && !event.shiftKey) {
        event.preventDefault();
        document.querySelector('.send-button').click();
    }
});

chatBox.addEventListener('click', function (e) {
    if (e.target.classList.contains('delete-button')) {
        const messageDiv = e.target.closest('[data-id]');
        const messageId = messageDiv.dataset.id;

        if (confirm('Delete this message for everyone?')) {
            fetch('delete_message.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ id: messageId })
            })
            .then(res => res.json())
            .then(data => {
                if (data.status === 'success') {
                    // Remove the deleted message from the chat window
                    messageDiv.remove();
                    // Re-fetch messages to ensure chat is updated for all users
                    fetchMessages();  
                } else {
                    alert('Could not delete the message.');
                }
            })
            .catch(error => {
                console.error('Error deleting message:', error);
            });
        }
    }
});



</script>


</body>
</html>
