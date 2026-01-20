<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['student_id'])) {
    header("Location: https://dprdigitalinnovations.com/mit-media-community/login/");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Notifications - MIT Media Community</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <link rel="icon" type="image/x-icon" href="https://dprdigitalinnovations.com/mit-media-community/home/assets/logo.png">
</head>
<body class="bg-gray-100 h-screen flex">
    
    <!-- Left Sidebar -->
    <?php include '../left-sidebar/index.php'; ?>
    
    <!-- Main Content (Middle Section with Notifications) -->
    <div class="flex-1 p-4 lg:p-6 mr-0 lg:mr-64 ml-0 lg:ml-64 overflow-y-auto h-full pb-24" id="main_section">
        <!-- Notifications Section -->
        <div class="bg-white shadow-md rounded-lg p-4 mb-6">
            <h2 class="text-2xl font-bold text-white bg-blue-500 rounded-lg px-3 py-3">🔔 Notifications</h2>
            <p class="text-gray-600 mb-4 py-2">Stay updated with the latest announcements and events.</p>

            <!-- Notifications List -->
            <ul id="notificationList" class="space-y-3">
                <li onclick="markAsRead(this)" class="bg-gray-100 p-3 rounded-lg cursor-pointer hover:bg-gray-200">
                    📢 New Announcement - "Exam schedule released!"
                </li>
                <li onclick="markAsRead(this)" class="bg-gray-100 p-3 rounded-lg cursor-pointer hover:bg-gray-200">
                    🎉 Upcoming Event - "Tech Fest starts tomorrow!"
                </li>
                <li onclick="markAsRead(this)" class="bg-gray-100 p-3 rounded-lg cursor-pointer hover:bg-gray-200">
                    👥 Friend Request - "John Doe sent you a request."
                </li>
                <li onclick="markAsRead(this)" class="bg-gray-100 p-3 rounded-lg cursor-pointer hover:bg-gray-200">
                    📢 New Post - "A person has added a new post."
                </li>       
                 <!-- Notifications List -->
                <li onclick="markAsRead(this)" class="bg-gray-100 p-3 rounded-lg cursor-pointer hover:bg-gray-200">
                    📢 New Announcement - "Exam schedule released!"
                </li>
                <li onclick="markAsRead(this)" class="bg-gray-100 p-3 rounded-lg cursor-pointer hover:bg-gray-200">
                    🎉 Upcoming Event - "Tech Fest starts tomorrow!"
                </li>
                <li onclick="markAsRead(this)" class="bg-gray-100 p-3 rounded-lg cursor-pointer hover:bg-gray-200">
                    👥 Friend Request - "John Doe sent you a request."
                </li>
                <li onclick="markAsRead(this)" class="bg-gray-100 p-3 rounded-lg cursor-pointer hover:bg-gray-200">
                    📢 New Post - "A person has added a new post."
                </li>                
            </ul>         

            <!-- Clear All Button -->
            <button onclick="clearNotifications()" class="mt-4 w-full bg-red-500 text-white py-2 rounded-lg hover:bg-red-600">
                Clear All
            </button>
        </div>
    </div>

    <!-- JavaScript for Notifications -->
    <script>
        function markAsRead(notification) {
            notification.classList.add("bg-gray-300");
            notification.removeAttribute("onclick");
        }

        function clearNotifications() {
            document.getElementById("notificationList").innerHTML = "<p class='text-gray-500 text-center'>No new notifications</p>";
        }
    </script>


    <!-- Right Sidebar -->
    <?php include '../right-sidebar/index.php'; ?>

     <!-- Bottom Navbar  -->
     <?php include '../bottom-navbar/index.php'; ?>

</body>
</html>
