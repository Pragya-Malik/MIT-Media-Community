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
    <title>Teachers - MIT Media Community</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <link rel="icon" type="image/x-icon" href="https://dprdigitalinnovations.com/mit-media-community/home/assets/logo.png">
</head>
<body class="bg-gray-100 h-screen flex">
    
    <!-- Left Sidebar -->
     <?php include '../left-sidebar/index.php'; ?>
    
    <!-- Main Content (Teachers Section) -->
    <div class="flex-1 p-4 lg:p-6 mr-0 lg:mr-64 ml-0 lg:ml-64 overflow-y-auto h-full pb-24" id="main_section">

        <h2 class="text-3xl font-bold text-white bg-blue-500 rounded-lg px-3 py-3 mb-4">🎓 Teachers</h2>
        <p class="text-gray-600 mb-4">Meet our experienced and dedicated faculty members who are here to guide and support your learning journey.</p>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            
            <!-- Teacher Profile Card -->
            <div class="bg-white shadow-md rounded-lg p-4 flex flex-col items-center text-center">
                <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcRa570ZWnCbBbyMmn52cLrZioasWwL_GJ5Kf8n3UAiehW5yY4XNpzFwvrar6gARth-ANMo&usqp=CAU" alt="Teacher Profile" class="w-24 h-24 rounded-full shadow-md">
                <h3 class="text-xl font-semibold text-gray-700 mt-3">Dr. Rajesh Kumar</h3>
                <p class="text-gray-500 text-sm">ID: TCH1023</p>
                <p class="text-gray-500 text-sm">Department: Computer Science</p>
                <p class="text-gray-500 text-sm">Designation: Associate Professor</p>
                <div class="mt-4 flex space-x-4">
                    <button class="bg-blue-500 text-white px-4 py-2 rounded-lg hover:bg-blue-600">Profile</button>
                    <button class="bg-green-500 text-white px-4 py-2 rounded-lg hover:bg-green-600">Message</button>
                </div>
            </div>

            <!-- Another Teacher -->
            <div class="bg-white shadow-md rounded-lg p-4 flex flex-col items-center text-center">
                <img src="https://pbs.twimg.com/profile_images/1618968395046686721/w_KjNmXy_400x400.jpg" alt="Teacher Profile" class="w-24 h-24 rounded-full shadow-md">
                <h3 class="text-xl font-semibold text-gray-700 mt-3">Prof. Anita Sharma</h3>
                <p class="text-gray-500 text-sm">ID: TCH2045</p>
                <p class="text-gray-500 text-sm">Department: Mathematics</p>
                <p class="text-gray-500 text-sm">Designation: Senior Lecturer</p>
                <div class="mt-4 flex space-x-4">
                    <button class="bg-blue-500 text-white px-4 py-2 rounded-lg hover:bg-blue-600">Profile</button>
                    <button class="bg-green-500 text-white px-4 py-2 rounded-lg hover:bg-green-600">Message</button>
                </div>
            </div>

            <!-- Another Teacher -->
            <div class="bg-white shadow-md rounded-lg p-4 flex flex-col items-center text-center">
                <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcTkQbM6c8U5_znvENNefvN2dtmd1aIg0lWO-bvby0NQPUN-gqL6hxP1GJYcyeWyUW5aRfc&usqp=CAU" alt="Teacher Profile" class="w-24 h-24 rounded-full shadow-md">
                <h3 class="text-xl font-semibold text-gray-700 mt-3">Dr. Anil Mehta</h3>
                <p class="text-gray-500 text-sm">ID: TCH3067</p>
                <p class="text-gray-500 text-sm">Department: Electronics</p>
                <p class="text-gray-500 text-sm">Designation: Head of Department</p>
                <div class="mt-4 flex space-x-4">
                    <button class="bg-blue-500 text-white px-4 py-2 rounded-lg hover:bg-blue-600">Profile</button>
                    <button class="bg-green-500 text-white px-4 py-2 rounded-lg hover:bg-green-600">Message</button>
                </div>
            </div>

            <!-- Another Teacher -->
            <div class="bg-white shadow-md rounded-lg p-4 flex flex-col items-center text-center">
                <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcRP2Rkko54dJdCpeSEuTaCfj1HxmDoAXF9-fCflSz4myx-3ug1smLNXc4g9si3TmHkQ_dI&usqp=CAU" alt="Teacher Profile" class="w-24 h-24 rounded-full shadow-md">
                <h3 class="text-xl font-semibold text-gray-700 mt-3">Dr. Olivia Emma</h3>
                <p class="text-gray-500 text-sm">ID: TCH3067</p>
                <p class="text-gray-500 text-sm">Department: Electronics</p>
                <p class="text-gray-500 text-sm">Designation: Head of Department</p>
                <div class="mt-4 flex space-x-4">
                    <button class="bg-blue-500 text-white px-4 py-2 rounded-lg hover:bg-blue-600">Profile</button>
                    <button class="bg-green-500 text-white px-4 py-2 rounded-lg hover:bg-green-600">Message</button>
                </div>
            </div>

            <!-- Another Teacher -->
            <div class="bg-white shadow-md rounded-lg p-4 flex flex-col items-center text-center">
                <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcQO6VOJKXFbojFrVc8jnsxbQpXdeIOh1vcmnvfWjDez4QkyI-ynfDJcJCPUTroCELky6go&usqp=CAU" alt="Teacher Profile" class="w-24 h-24 rounded-full shadow-md">
                <h3 class="text-xl font-semibold text-gray-700 mt-3">Dr. Sunita Sinha</h3>
                <p class="text-gray-500 text-sm">ID: TCH3067</p>
                <p class="text-gray-500 text-sm">Department: Electronics</p>
                <p class="text-gray-500 text-sm">Designation: Head of Department</p>
                <div class="mt-4 flex space-x-4">
                    <button class="bg-blue-500 text-white px-4 py-2 rounded-lg hover:bg-blue-600">Profile</button>
                    <button class="bg-green-500 text-white px-4 py-2 rounded-lg hover:bg-green-600">Message</button>
                </div>
            </div>
            
            <!-- Another Teacher -->
            <div class="bg-white shadow-md rounded-lg p-4 flex flex-col items-center text-center">
                <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcRhGbl25yZvAlRROwv2LnXh0HriZWvOvmY26Q&s" alt="Teacher Profile" class="w-24 h-24 rounded-full shadow-md">
                <h3 class="text-xl font-semibold text-gray-700 mt-3">Dr. Anil Mehta</h3>
                <p class="text-gray-500 text-sm">ID: TCH3067</p>
                <p class="text-gray-500 text-sm">Department: Electronics</p>
                <p class="text-gray-500 text-sm">Designation: Head of Department</p>
                <div class="mt-4 flex space-x-4">
                    <button class="bg-blue-500 text-white px-4 py-2 rounded-lg hover:bg-blue-600">Profile</button>
                    <button class="bg-green-500 text-white px-4 py-2 rounded-lg hover:bg-green-600">Message</button>
                </div>
            </div>

            <!-- Add more teacher profiles here -->

        </div>
    </div>
    
    <!-- Right Sidebar -->
    <?php include '../right-sidebar/index.php'; ?>

    <!-- Bottom Navbar  -->
     <?php include '../bottom-navbar/index.php'; ?>

</body>
</html>
