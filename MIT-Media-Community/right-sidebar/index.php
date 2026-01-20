<?php
// Start the session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

error_reporting(E_ALL);
ini_set('display_errors', 1);

// Check if the user is logged in
if (!isset($_SESSION['student_id'])) {
    header("Location: https://dprdigitalinnovations.com/mit-media-community/login/");
    exit();
}

// ✅ Include the database connection using absolute path
include($_SERVER['DOCUMENT_ROOT'] . '/mit-media-community/config.php');

// Fetch the student's profile information from the database
$student_id = $_SESSION['student_id'];
$query = "SELECT * FROM users WHERE student_id = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param("s", $student_id); // "s" for string
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    $user = $result->fetch_assoc();
    $name = $user['full_name'];
    $profile_image = $user['profile_pic'];
    $course = $user['course'];
    $year = $user['year'];
    $role = $user['bio'];
} else {
    $name = "Unknown User";
    $profile_image = "";
    $role = "Student";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sidebar - MIT Media Community</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head> 


<body class="bg-gray-100">

    <!-- Right Sidebar -->
    <div class="hidden lg:block w-64 bg-white shadow-lg p-4 fixed right-0 top-0 h-full space-y-4 overflow-y-auto" id="right_sidebar">

        <!-- Profile Card -->
        <div class="bg-blue-100 p-4 rounded-lg shadow-md text-center">
            <?php if (!empty($profile_image)): ?>
                <img src="https://dprdigitalinnovations.com/mit-media-community/sign-up/<?= htmlspecialchars($profile_image) ?>" alt="Profile" class="w-16 h-16 rounded-full mx-auto">
            <?php else: ?>
                <img src="https://dprdigitalinnovations.com/mit-media-community/home/assets/default-profile.jpg" alt="Profile" class="w-16 h-16 rounded-full mx-auto">
            <?php endif; ?>
            <h3 class="mt-2 font-bold text-gray-800"><?= htmlspecialchars($name) ?></h3>
            <p class="text-sm text-gray-600"><?= htmlspecialchars($course) ?> <?= htmlspecialchars($year) ?></p>
            <p class="text-sm text-gray-600"><?= htmlspecialchars($role) ?></p>
            <button class="mt-3 bg-blue-500 text-white px-4 py-1 rounded-lg text-sm hover:bg-blue-600">
                <a href="https://dprdigitalinnovations.com/mit-media-community/profile/">View Profile</a>
            </button>
        </div>

        <!-- Settings Card -->
        <div class="bg-gray-100 p-4 rounded-lg shadow-md text-center">
            <h3 class="font-bold text-gray-800">⚙️ Settings</h3>
            <ul class="mt-2 space-y-2 text-sm text-gray-700">
                <li class="hover:text-blue-500 cursor-pointer"><a href="https://dprdigitalinnovations.com/mit-media-community/setting/change-password/">🔒 Change Password</a></li>
                <li class="hover:text-blue-500 cursor-pointer">🎨 Theme Preferences</li>
                <li class="hover:text-blue-500 cursor-pointer">📋 Account Settings</li>
            </ul>
        </div>

        <!-- Alerts Card -->
        <div class="bg-red-100 p-4 rounded-lg shadow-md">
            <h3 class="font-bold text-gray-800 text-center">🚨 Alerts</h3>
            <ul class="mt-2 space-y-2 text-sm text-gray-700 text-center">
                <li>📢 New Announcement</li>
                <li>📅 Event Tomorrow</li>
                <li><a href="https://dprdigitalinnovations.com/mit-media-community/friends/friends-request/">👥 Friends Request</a></li>
                <li><a href="https://dprdigitalinnovations.com/mit-media-community/message/">📝 New Message</a></li>
            </ul>
        </div>

        <!-- Logout Card -->
        <div class="bg-gray-200 p-4 rounded-lg shadow-md text-center">
            <h3 class="font-bold text-gray-800">🚪 Logout</h3>
            <button class="mt-3 bg-red-500 text-white px-4 py-1 rounded-lg text-sm hover:bg-red-600">
                <a href="https://dprdigitalinnovations.com/mit-media-community/logout/">Logout</a>
            </button>
        </div>

    </div>

</body>
</html>
