<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MIT Media Community</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <style>
        .active {
            background-color: #3b82f6; /* Tailwind Blue-500 */
            color: white;
            font-weight: bold;
        }

    </style>
</head> 
<body>

    <div class="hidden lg:flex w-64 bg-white shadow-lg p-4 flex-col space-y-6 fixed left-0 top-0 h-full overflow-y-auto" id="left_sidebar">
        <h2 class="text-2xl font-bold text-center text-gray-800">MIT Media Community</h2>
        <nav class="space-y-4">
            <a href="/mit-media-community/home/" class="block p-3 bg-gray-200 rounded-lg text-center menu-link">🏠 Home</a>
            <a href="/mit-media-community/friends/" class="block p-3 bg-gray-200 rounded-lg text-center menu-link">👥 Friends</a>
            <a href="/mit-media-community/group-chat/" class="block p-3 bg-gray-200 rounded-lg text-center menu-link">💬 Group Chat</a>
            <a href="/mit-media-community/departments/" class="block p-3 bg-gray-200 rounded-lg text-center menu-link">🏛️ Department</a>
            <a href="/mit-media-community/teachers/" class="block p-3 bg-gray-200 rounded-lg text-center menu-link">🎓 Teachers</a>
            <a href="/mit-media-community/notifications/" class="block p-3 bg-gray-200 rounded-lg text-center menu-link">🔔 Notifications</a>
            <a href="/mit-media-community/gripe/" class="block p-3 bg-gray-200 rounded-lg text-center menu-link">⚠️ Gripe</a>
            <a href="/mit-media-community/profile/" class="block p-3 bg-gray-200 rounded-lg text-center menu-link">👤 Profile</a>
        </nav>
    </div>

    <script>
        document.addEventListener("DOMContentLoaded", function() {
            let currentPath = window.location.pathname;
            let menuLinks = document.querySelectorAll(".menu-link");

            menuLinks.forEach(link => {
                if (link.getAttribute("href") === currentPath) {
                    link.classList.add("active");
                }
            });
        });
    </script>

</body>
</html>
