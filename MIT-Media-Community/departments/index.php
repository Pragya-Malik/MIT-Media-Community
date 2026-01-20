<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['student_id'])) {
    header("Location: https://dprdigitalinnovations.com/mit-media-community/login/");
    exit();
}

include '../admin/config.php'; // Change path if needed

// Fetch all departments
$departments = [];
$query = "SELECT * FROM departments ORDER BY id ASC";
$result = mysqli_query($conn, $query);
if ($result && mysqli_num_rows($result) > 0) {
    while ($row = mysqli_fetch_assoc($result)) {
        $departments[] = $row;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Departments - MIT Media Community</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <link rel="icon" type="image/x-icon" href="https://dprdigitalinnovations.com/mit-media-community/home/assets/logo.png">
</head>
<body class="bg-gray-100 h-screen flex">
    
    <!-- Left Sidebar -->
    <?php include '../left-sidebar/index.php'; ?>
    
    <div class="flex-1 p-4 lg:p-6 mr-0 lg:mr-64 ml-0 lg:ml-64 overflow-y-auto h-full pb-24" id="main_section">

        <h2 class="text-3xl font-bold text-white bg-blue-500 px-3 py-3 rounded-lg">🏛️ Departments</h2>
        <p class="text-gray-600 py-2">Select your department to view resources and discussions.</p>

        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-4 sm:gap-6 mt-4">
            <?php foreach ($departments as $dept): ?>
                <div class="bg-white shadow-md rounded-lg p-4 cursor-pointer hover:bg-gray-100" onclick="location.href='department-view.php?dept_id=<?= $dept['id'] ?>'">

                    <h3 class="text-xl font-semibold text-gray-700"><?php echo htmlspecialchars($dept['sticker']) . ' ' . htmlspecialchars($dept['short_name']); ?></h3>
                    <p class="text-gray-500 text-sm"><?php echo htmlspecialchars($dept['full_name']); ?></p>
                </div>
            <?php endforeach; ?>
        </div>

        <!-- Pages -->
        <div class="mt-8">
            <h2 class="text-3xl font-bold text-gray-800">📄 Pages</h2>
            <p class="text-gray-600">Follow pages to stay updated with important information.</p>

            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-4 sm:gap-6 mt-4">
                <div class="bg-white shadow-md rounded-lg p-4 flex flex-col items-center text-center">
                    <h3 class="text-xl font-semibold text-gray-700">📢 Announcements</h3>
                    <p class="text-gray-500 text-sm">Get the latest updates and official notices.</p>
                    <button class="mt-3 bg-blue-500 text-white px-4 py-2 w-full sm:w-auto rounded-lg hover:bg-blue-600">Follow</button>
                </div>
                <div class="bg-white shadow-md rounded-lg p-4 flex flex-col items-center text-center">
                    <h3 class="text-xl font-semibold text-gray-700">🎉 Events</h3>
                    <p class="text-gray-500 text-sm">Stay informed about college events, fests, and webinars.</p>
                    <button class="mt-3 bg-blue-500 text-white px-4 py-2 w-full sm:w-auto rounded-lg hover:bg-blue-600">Follow</button>
                </div>
                <div class="bg-white shadow-md rounded-lg p-4 flex flex-col items-center text-center">
                    <h3 class="text-xl font-semibold text-gray-700">💡 Daily Quotes</h3>
                    <p class="text-gray-500 text-sm">Get daily inspiration and motivational quotes.</p>
                    <button class="mt-3 bg-blue-500 text-white px-4 py-2 w-full sm:w-auto rounded-lg hover:bg-blue-600">Follow</button>
                </div>
                <div class="bg-white shadow-md rounded-lg p-4 flex flex-col items-center text-center">
                    <h3 class="text-xl font-semibold text-gray-700">🚀 Career Guidance</h3>
                    <p class="text-gray-500 text-sm">Tips, resources, and guidance for your career growth.</p>
                    <button class="mt-3 bg-blue-500 text-white px-4 py-2 w-full sm:w-auto rounded-lg hover:bg-blue-600">Follow</button>
                </div>
                <div class="bg-white shadow-md rounded-lg p-4 flex flex-col items-center text-center">
                    <h3 class="text-xl font-semibold text-gray-700">📚 Library Resources</h3>
                    <p class="text-gray-500 text-sm">Access notes, PDFs, and learning materials for all subjects.</p>
                    <button class="mt-3 bg-blue-500 text-white px-4 py-2 w-full sm:w-auto rounded-lg hover:bg-blue-600">Follow</button>
                </div>
                <div class="bg-white shadow-md rounded-lg p-4 flex flex-col items-center text-center">
                    <h3 class="text-xl font-semibold text-gray-700">⚡ Tech Updates</h3>
                    <p class="text-gray-500 text-sm">Stay updated with the latest trends and news in technology.</p>
                    <button class="mt-3 bg-blue-500 text-white px-4 py-2 w-full sm:w-auto rounded-lg hover:bg-blue-600">Follow</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Right Sidebar -->
    <?php include '../right-sidebar/index.php'; ?>

    <!-- Bottom Navbar -->
    <?php include '../bottom-navbar/index.php'; ?>

    <!-- JS -->
    <script>
        function toggleDetails(department) {
            alert("More details coming soon for " + department.toUpperCase());
        }
    </script>
</body>
</html>
