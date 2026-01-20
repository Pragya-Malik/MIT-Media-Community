<?php
session_start();

// Check if the user is logged in
if (!isset($_SESSION['student_id'])) {
    header("Location: index.php");
    exit();
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Coming Soon | MIT Media Community</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>
<body class="bg-gray-900 text-white flex flex-col justify-center items-center h-screen">

    <div class="text-center max-w-2xl mx-auto px-6">
        <!-- Logo -->
        <img src="https://dprdigitalinnovations.com/mit-media-community/home/assets/logo.png" alt="MIT Logo" class="w-28 mx-auto mb-4 rounded-full shadow-lg">

        <!-- Title & Description -->
        <h1 class="text-5xl font-bold text-blue-400">MIT Media Community</h1>
        <p class="mt-2 text-lg text-gray-300">🚀 Something exciting is on the way!</p>

        <!-- Countdown Timer -->
        <div class="mt-6">
            <div class="flex justify-center space-x-6 text-center text-2xl">
                <div>
                    <span id="days" class="block text-4xl font-bold text-blue-500">00</span>
                    <span class="text-gray-400">Days</span>
                </div>
                <div>
                    <span id="hours" class="block text-4xl font-bold text-blue-500">00</span>
                    <span class="text-gray-400">Hours</span>
                </div>
                <div>
                    <span id="minutes" class="block text-4xl font-bold text-blue-500">00</span>
                    <span class="text-gray-400">Minutes</span>
                </div>
                <div>
                    <span id="seconds" class="block text-4xl font-bold text-blue-500">00</span>
                    <span class="text-gray-400">Seconds</span>
                </div>
            </div>
        </div>

        <!-- Additional Content -->
        <div class="mt-8">
            <p class="text-gray-400">MIT Media Community is a platform where students can connect, share, and learn from each other.</p>
            <p class="mt-2 text-gray-400">Stay tuned for exciting features like:</p>
            <ul class="mt-3 text-gray-300 text-lg">
                <li>✅ Community Discussions</li>
                <li>✅ Study Material Sharing</li>
                <li>✅ Exclusive Student Groups</li>
                <li>✅ Real-time Collaboration</li>
            </ul>
        </div>

        <!-- Logout Button -->
        <div class="mt-10">
            <a href="logout.php" class="bg-red-500 hover:bg-red-700 text-white font-bold py-3 px-6 rounded-lg text-lg shadow-lg transition">
                Logout
            </a>
        </div>

        <!-- Footer -->
        <p class="mt-8 text-gray-500 text-sm">© 2025 MIT Media Community. All rights reserved.</p>
    </div>

    <script>
        // Countdown Timer Script
        const countdownDate = new Date("April 15, 2025 00:00:00").getTime();

        function updateCountdown() {
            const now = new Date().getTime();
            const distance = countdownDate - now;

            const days = Math.floor(distance / (1000 * 60 * 60 * 24));
            const hours = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
            const minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
            const seconds = Math.floor((distance % (1000 * 60)) / 1000);

            document.getElementById("days").innerText = days;
            document.getElementById("hours").innerText = hours;
            document.getElementById("minutes").innerText = minutes;
            document.getElementById("seconds").innerText = seconds;

            if (distance < 0) {
                document.querySelector(".countdown").innerHTML = "<p>We are live now!</p>";
            }
        }

        setInterval(updateCountdown, 1000);
    </script>
</body>
</html>
