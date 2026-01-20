<?php
session_start();
include '../../config.php';

if (!isset($_SESSION['student_id'])) {
    exit("Not logged in.");
}

$loggedInStudentId = $_SESSION['student_id'];
$receiverId = $_GET['receiver_id'] ?? null;

if (!$receiverId) {
    exit("Receiver ID missing.");
}

$stmt = $conn->prepare("
    SELECT m.id, m.sender_id, m.message, m.media_path, m.media_type, m.created_at, u.profile_pic 
    FROM messages m 
    JOIN users u ON m.sender_id = u.student_id 
    WHERE (m.sender_id = ? AND m.receiver_id = ?) OR (m.sender_id = ? AND m.receiver_id = ?) 
    ORDER BY m.created_at ASC
");
$stmt->bind_param("ssss", $loggedInStudentId, $receiverId, $receiverId, $loggedInStudentId);
$stmt->execute();
$result = $stmt->get_result();
$messages = $result->fetch_all(MYSQLI_ASSOC);
$stmt->close();

function getMediaHTML($mediaPath, $mediaType) {
    $fileUrl = "https://dprdigitalinnovations.com/mit-media-community/message/message-bot/uploads/messages/" . rawurlencode($mediaPath);
    $mediaStyles = "max-w-[240px] max-h-[300px] w-auto h-auto rounded";

    if (str_starts_with($mediaType, 'image/')) {
        return "<img src='$fileUrl' class='$mediaStyles'>";
    } elseif (str_starts_with($mediaType, 'video/')) {
        return "<video controls class='$mediaStyles'><source src='$fileUrl' type='$mediaType'></video>";
    } elseif (str_starts_with($mediaType, 'audio/')) {
        return "<audio controls class='w-full'><source src='$fileUrl' type='$mediaType'></audio>";
    } elseif ($mediaType === 'application/pdf') {
        return "
        <div class='rounded border border-gray-300 overflow-hidden'>
            <iframe src='$fileUrl#toolbar=0' class='w-[240px] h-[300px]' frameborder='0'></iframe>
            <div class='flex justify-between mt-2 text-sm gap-2'>
                <a href='$fileUrl' target='_blank' class='flex-1 text-center bg-blue-500 text-white px-2 py-1 rounded'>Open</a>
                <a href='$fileUrl' download class='flex-1 text-center bg-gray-300 text-gray-800 px-2 py-1 rounded'>Download</a>
            </div>
        </div>";
    } else {
        $filename = htmlspecialchars(basename($mediaPath));
        return "<div class='text-sm'>
            <span class='text-gray-600 mr-2'>📎 $filename</span>
            <a href='$fileUrl' target='_blank' class='text-blue-600 underline mr-3'>Open</a>
            <a href='$fileUrl' download class='text-blue-600 underline'>Download</a>
        </div>";
    }
}

foreach ($messages as $msg):
    $isMe = $msg['sender_id'] === $loggedInStudentId;
    $picUrl = "https://dprdigitalinnovations.com/mit-media-community/sign-up/" . htmlspecialchars($msg['profile_pic']);
    $formattedTime = date("g:i A", strtotime($msg['created_at']));
    $messageId = (int) $msg['id'];
?>
<div class="flex <?= $isMe ? 'justify-end' : 'justify-start' ?> px-2 sm:px-3" data-message-id="<?= $messageId ?>">
    <div class="flex gap-2 items-end max-w-[80%]">
        <?php if (!$isMe): ?>
            <img src="<?= $picUrl ?>" class="w-8 h-8 rounded-full object-cover">
        <?php endif; ?>
        <div class="p-3 rounded-xl shadow text-sm <?= $isMe ? 'bg-blue-100' : 'bg-gray-200' ?>">
            <?php if (!empty($msg['media_path'])): ?>
                <div class="mb-1">
                    <?= getMediaHTML($msg['media_path'], $msg['media_type']) ?>
                </div>
            <?php endif; ?>

            <?php if (!empty($msg['message'])): ?>
                <p class="text-gray-800 whitespace-pre-line"><?= nl2br(htmlspecialchars($msg['message'])) ?></p>
            <?php endif; ?>

            <p class="text-xs text-gray-500 mt-1 text-right"><?= $formattedTime ?></p>
        </div>
        <?php if ($isMe): ?>
            <img src="<?= $picUrl ?>" class="w-8 h-8 rounded-full object-cover">
        <?php endif; ?>
    </div>
</div>
<?php endforeach; ?>
