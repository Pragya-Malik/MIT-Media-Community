<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Bottom Nav + Sidebar with Icons</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="relative">

  <!-- Bottom Navigation Panel (small screens only) -->
  <div class="fixed bottom-0 left-0 w-full bg-white border-t shadow-md flex justify-around items-center py-2 lg:hidden z-[9999]">
    <a href="/mit-media-community/home/" class="flex flex-col items-center text-gray-700 hover:text-blue-600">
      <span class="text-xl">🏠</span>
      <span class="text-xs">Home</span>
    </a>
    <a href="/mit-media-community/friends/" class="flex flex-col items-center text-gray-700 hover:text-blue-600">
      <span class="text-xl">👥</span>
      <span class="text-xs">Friends</span>
    </a>
    <a href="/mit-media-community/group-chat/" class="flex flex-col items-center text-gray-700 hover:text-blue-600">
      <span class="text-xl">💬</span>
      <span class="text-xs">Chat</span>
    </a>
    <a href="/mit-media-community/profile/" class="flex flex-col items-center text-gray-700 hover:text-blue-600">
      <span class="text-xl">👤</span>
      <span class="text-xs">Profile</span>
    </a>
    <button id="menuBtn" class="flex flex-col items-center text-gray-700 hover:text-blue-600">
      <span class="text-xl">☰</span>
      <span class="text-xs">Menu</span>
    </button>
  </div>

  <!-- Sidebar -->
  <div id="sidebar" class="fixed inset-y-0 left-0 w-64 bg-white shadow-lg transform -translate-x-full transition-transform duration-300 z-50">
    <nav class="h-full flex flex-col p-4 overflow-y-auto">
      <button id="closeBtn" class="self-end mb-4 text-gray-600 hover:text-gray-900">✕ Close</button>
        <ul class="space-y-3">
        <li>
            <a href="https://dprdigitalinnovations.com/mit-media-community/departments/" class="flex items-center px-2 py-1 hover:bg-gray-100 rounded">
            <span class="text-xl mr-2">🏢</span> Department
            </a>
        </li>
        <li>
            <a href="https://dprdigitalinnovations.com/mit-media-community/teachers/" class="flex items-center px-2 py-1 hover:bg-gray-100 rounded">
            <span class="text-xl mr-2">👩‍🏫</span> Teacher
            </a>
        </li>
        <li>
            <a href="https://dprdigitalinnovations.com/mit-media-community/notifications/" class="flex items-center px-2 py-1 hover:bg-gray-100 rounded">
            <span class="text-xl mr-2">🔔</span> Notification
            </a>
        </li>
        <li>
            <a href="https://dprdigitalinnovations.com/mit-media-community/gripe/" class="flex items-center px-2 py-1 hover:bg-gray-100 rounded">
            <span class="text-xl mr-2">💬</span> Gripe
            </a>
        </li>
        <!-- Setting with nested submenu -->
        <li>
            <button id="settingToggle" class="w-full text-left flex justify-between items-center px-2 py-1 hover:bg-gray-100 rounded">
            <span class="flex items-center">
                <span class="text-xl mr-2">⚙️</span> Setting
            </span>
            <span id="settingIcon" class="transform transition-transform">▸</span>
            </button>
            <ul id="settingMenu" class="mt-1 ml-6 space-y-2 hidden">
            <li>
                <a href="https://dprdigitalinnovations.com/mit-media-community/setting/change-password/" class="flex items-center px-2 py-1 hover:bg-gray-100 rounded">
                <span class="text-xl mr-2">🔑</span> Change Password
                </a>
            </li>
            <li>
                <a href="#" class="flex items-center px-2 py-1 hover:bg-gray-100 rounded">
                <span class="text-xl mr-2">🎨</span> Theme Preferences
                </a>
            </li>
            <li>
                <a href="#" class="flex items-center px-2 py-1 hover:bg-gray-100 rounded">
                <span class="text-xl mr-2">📋</span> Account Settings
                </a>
            </li>
            </ul>
        </li>
        <li>
            <a href="https://dprdigitalinnovations.com/mit-media-community/friends/friends-request/" class="flex items-center px-2 py-1 hover:bg-gray-100 rounded">
            <span class="text-xl mr-2">🤝</span> Friend Request
            </a>
        </li>
        <li>
            <a href="https://dprdigitalinnovations.com/mit-media-community/message/" class="flex items-center px-2 py-1 hover:bg-gray-100 rounded">
            <span class="text-xl mr-2">✉️</span> New Message
            </a>
        </li>
        <li>
            <a href="#" class="flex items-center px-2 py-1 hover:bg-gray-100 rounded">
            <span class="text-xl mr-2">📢</span> New Announcement
            </a>
        </li>
        <li>
            <a href="https://dprdigitalinnovations.com/mit-media-community/logout/" class="flex items-center px-2 py-1 hover:bg-gray-100 rounded">
            <span class="text-xl mr-2">🚪</span> Logout
            </a>
        </li>
        </ul>

    </nav>
  </div>

  <!-- Overlay -->
  <div id="overlay" class="fixed inset-0 bg-black bg-opacity-50 hidden z-40"></div>

  <script>
    const menuBtn = document.getElementById('menuBtn');
    const sidebar = document.getElementById('sidebar');
    const overlay = document.getElementById('overlay');
    const closeBtn = document.getElementById('closeBtn');
    const settingToggle = document.getElementById('settingToggle');
    const settingMenu = document.getElementById('settingMenu');
    const settingIcon = document.getElementById('settingIcon');

    // Open sidebar
    menuBtn.addEventListener('click', () => {
      sidebar.classList.remove('-translate-x-full');
      overlay.classList.remove('hidden');
    });

    // Close sidebar
    closeBtn.addEventListener('click', () => {
      sidebar.classList.add('-translate-x-full');
      overlay.classList.add('hidden');
    });
    overlay.addEventListener('click', () => {
      sidebar.classList.add('-translate-x-full');
      overlay.classList.add('hidden');
    });

    // Toggle Settings submenu
    settingToggle.addEventListener('click', () => {
      settingMenu.classList.toggle('hidden');
      settingIcon.textContent = settingMenu.classList.contains('hidden') ? '▸' : '▾';
    });
  </script>

</body>
</html>
