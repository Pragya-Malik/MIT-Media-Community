<?php
include '../config.php';

$sticker = htmlspecialchars($_POST['sticker'], ENT_QUOTES, 'UTF-8');
$short_name = htmlspecialchars($_POST['short_name'], ENT_QUOTES, 'UTF-8');
$full_name = htmlspecialchars($_POST['full_name'], ENT_QUOTES, 'UTF-8');

if (empty($sticker) || empty($short_name) || empty($full_name)) {
    echo "❌ Please fill all fields.";
    exit;
}

$sql = "INSERT INTO departments (sticker, short_name, full_name) VALUES (?, ?, ?)";
$stmt = $conn->prepare($sql);
$stmt->bind_param("sss", $sticker, $short_name, $full_name);

if ($stmt->execute()) {
    echo "✅ Department added successfully!";
} else {
    echo "❌ Failed to add department. Try again.";
}
$stmt->close();
$conn->close();
?>
