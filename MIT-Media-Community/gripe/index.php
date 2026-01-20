<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['student_id'])) {
    header("Location: https://dprdigitalinnovations.com/mit-media-community/login/");
    exit();
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    include '../config.php'; // This file should define $conn = new mysqli(...);

    $student_id = $_SESSION['student_id'];
    $name = $_POST['name'];
    $email = $_POST['email'];
    $course = $_POST['course'];
    $year = $_POST['year'];
    $branch = $_POST['branch'];
    $mobile = $_POST['mobile'];
    $category = $_POST['category'];
    $message = $_POST['message'];
    $submitted_at = date('Y-m-d H:i:s');

    $stmt = $conn->prepare("INSERT INTO complaints (student_id, name, email, course, year, branch, mobile, category, message, submitted_at) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("ssssssssss", $student_id, $name, $email, $course, $year, $branch, $mobile, $category, $message, $submitted_at);

    if ($stmt->execute()) {
        echo "<script>alert('Complaint submitted successfully.');</script>";
    } else {
        echo "<script>alert('Error submitting complaint. Please try again.');</script>";
    }

    $stmt->close();
    $conn->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gripe - MIT Media Community</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <link rel="icon" type="image/x-icon" href="https://dprdigitalinnovations.com/mit-media-community/home/assets/logo.png">
</head>
<body class="bg-gray-100 h-screen flex">

    <!-- Left Sidebar -->
    <?php include '../left-sidebar/index.php'; ?>

    <!-- Main Content -->
    <div class="flex-1 p-4 lg:p-6 mr-0 lg:mr-64 ml-0 lg:ml-64 overflow-y-auto h-full pb-24" id="main_section">
        <div class="bg-white shadow-md rounded-lg p-6">
            <h2 class="text-2xl font-bold text-white bg-blue-500 rounded-lg px-3 py-3">⚠️ Submit a Complaint</h2>
            <p class="text-gray-600 mb-4 py-2">If you have any concerns or issues, please fill out the form below and we will address it as soon as possible.</p>
            
            <form class="space-y-4" method="POST" action="">
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="name" class="block text-gray-700 font-semibold">Your Name</label>
                        <input type="text" id="name" name="name" class="w-full p-2 border border-gray-300 rounded-lg" placeholder="Enter your name" required>
                    </div>
                    <div>
                        <label for="email" class="block text-gray-700 font-semibold">Your Email</label>
                        <input type="email" id="email" name="email" class="w-full p-2 border border-gray-300 rounded-lg" placeholder="Enter your email" required>
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-gray-700 font-medium">Course</label>
                        <select name="course" class="w-full p-2 border rounded-lg focus:ring focus:ring-blue-300" required>
                            <option>BCA</option>
                            <option>BBA</option>
                            <option>B.Com</option>
                            <option>B.Sc Agriculture</option>
                            <option>B.Pharma</option>
                            <option>D.Pharma</option>
                            <option>B.Tech</option>
                            <option>MCA</option>
                            <option>MBA</option>
                            <option>M.Sc</option>
                            <option>Other</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-gray-700 font-medium">Year</label>
                        <select name="year" class="w-full p-2 border rounded-lg focus:ring focus:ring-blue-300" required>
                            <option>1st Year</option>
                            <option>2nd Year</option>
                            <option>3rd Year</option>
                            <option>4th Year</option>
                        </select>
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="branch" class="block text-gray-700 font-semibold">Branch</label>
                        <input type="text" id="branch" name="branch" class="w-full p-2 border border-gray-300 rounded-lg" placeholder="Enter your branch" required>
                    </div>
                    <div>
                        <label for="mobile" class="block text-gray-700 font-semibold">Mobile Number</label>
                        <input type="tel" id="mobile" name="mobile" class="w-full p-2 border border-gray-300 rounded-lg" placeholder="Enter your mobile number" required>
                    </div>
                </div>

                <div>
                    <label for="category" class="block text-gray-700 font-semibold">Complaint Category</label>
                    <select id="category" name="category" class="w-full p-2 border border-gray-300 rounded-lg" required>
                        <option>Academic</option>
                        <option>Hostel</option>
                        <option>Faculty</option>
                        <option>Administration</option>
                        <option>Other</option>
                    </select>
                </div>

                <div>
                    <label for="message" class="block text-gray-700 font-semibold">Your Complaint</label>
                    <textarea id="message" name="message" class="w-full p-2 border border-gray-300 rounded-lg" rows="4" placeholder="Describe your issue..." required></textarea>
                </div>

                <button type="submit" class="w-full bg-blue-500 text-white p-2 rounded-lg hover:bg-blue-600">Submit Complaint</button>
            </form>
        </div>
    </div>

    <!-- Right Sidebar -->
    <?php include '../right-sidebar/index.php'; ?>

    <!-- Bottom Navbar  -->
     <?php include '../bottom-navbar/index.php'; ?>

</body>
</html>
