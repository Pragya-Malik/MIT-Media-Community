<?php
session_start();

if (!isset($_SESSION['mitmediacommunity'])) {
    header("Location: https://dprdigitalinnovations.com/mit-media-community/admin/login/");
    exit();
}

include '../config.php';  // Include database connection

// Fetch pending student approvals
$sql = "SELECT * FROM users WHERE status = 'pending'";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en"> 
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Approval - MIT Media Community</title>
    <link rel="icon" type="image/x-icon" href="https://dprdigitalinnovations.com/mit-media-community/home/assets/logo.png">
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <style>
        .active {
            background-color: #3b82f6;
            color: white;
            font-weight: bold;
        }
    </style>
</head>
<body class="bg-gray-100 h-screen flex">
    
    <!-- Left Sidebar -->
    <?php include '../left-sidebar/index.php' ?>
   

    <!-- Main Content (Student Approval UI) -->
    <div class="flex-1 p-6 ml-64 mr-64 overflow-y-auto h-full">
        <h2 class="text-3xl font-bold text-white bg-blue-500 px-3 py-3 rounded-lg">Student Approval</h2>
        <table class="w-full bg-white shadow-md rounded-lg overflow-hidden mt-3">
            <thead class="bg-blue-600 text-white">
                <tr>
                    <th class="p-4">Date</th>
                    <th class="p-4">Name</th>
                    <th class="p-4">Email</th>
                    <th class="p-4">Course</th>
                    <th class="p-4">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = $result->fetch_assoc()) { ?>
                <tr class="border-b">
                    <td class="p-4"><?php echo $row['created_at']; ?></td>
                    <td class="p-4"><?php echo $row['full_name']; ?></td>
                    <td class="p-4"><?php echo $row['email']; ?></td>
                    <td class="p-4"><?php echo $row['course']; ?></td>
                    <td class="p-4">
                        <button onclick="viewDetails('<?php echo htmlspecialchars(json_encode($row), ENT_QUOTES, 'UTF-8'); ?>')" class="bg-blue-500 text-white px-4 py-2 rounded">View</button>
                        
                        <form action="approve.php" method="POST" style="display:inline;">
                            <input type="hidden" name="user_id" value="<?php echo $row['id']; ?>">
                            <button type="submit" class="bg-green-500 text-white px-4 py-2 rounded">Approve</button>
                        </form>

                        <button class="bg-red-500 text-white px-4 py-2 rounded">Reject</button>
                    </td>
                </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>

    <!-- Right Sidebar -->
    <?php include '../right-sidebar/index.php' ?>

    <!-- Student Details Modal -->
    <div id="studentDetailsModal" class="fixed inset-0 bg-gray-900 bg-opacity-50 flex items-center justify-center hidden">
        <div class="bg-white p-6 rounded-lg shadow-xl w-full max-w-lg relative">
            <!-- Close Button -->
            <button onclick="closeModal()" class="absolute top-3 right-3 text-gray-600 hover:text-gray-900 text-2xl font-bold">&times;</button>
            
            <h2 class="text-2xl font-bold mb-4 text-center text-blue-600">Student Details</h2>
            
            <div id="studentDetailsContent" class="grid grid-cols-2 gap-4">
                <!-- Dynamic student details will be inserted here -->
            </div>

            <!-- Close Button -->
            <div class="mt-6 text-center">
                <button onclick="closeModal()" class="bg-red-500 text-white px-5 py-2 rounded-lg hover:bg-red-600">
                    Close
                </button>
            </div>
        </div>
    </div>

    <!-- JavaScript for Modal -->
    <script>
        function viewDetails(studentData) {
            let student = JSON.parse(studentData);
            let content = `
                <p><strong>Date:</strong> ${student.created_at}</p>
                <p><strong>Name:</strong> ${student.full_name}</p>
                <p><strong>Father's Name:</strong> ${student.fathers_name}</p>
                <p><strong>Roll No:</strong> ${student.roll_no}</p>
                <p><strong>Course:</strong> ${student.course}</p>
                <p><strong>Year:</strong> ${student.year}</p>
                <p><strong>Branch:</strong> ${student.branch}</p>
                <p><strong>Mobile No:</strong> ${student.mobile_no}</p>
                <p><strong>Address:</strong> ${student.address}</p>
                <p><strong>Student Id:</strong> ${student.student_id}</p> 
                <p class="col-span-2"><strong>Email:</strong> ${student.email}</p>
                <p class="col-span-2"><strong>Bio:</strong> ${student.bio || 'N/A'}</p>
                <div class="flex justify-between items-center mt-4">
                    <div class="text-center">
                        <img src="https://dprdigitalinnovations.com/mit-media-community/sign-up/${student.profile_pic}" class="w-24 h-24 rounded-full mx-auto shadow-md" alt="Profile Picture">
                        <p class="text-sm text-gray-600 mt-2">Profile Picture</p>
                    </div>
                    <div class="text-center">
                        <img src="https://dprdigitalinnovations.com/mit-media-community/sign-up/${student.college_id}" class="w-24 h-24 mx-auto shadow-md border" alt="College ID Card">
                        <p class="text-sm text-gray-600 mt-2">College ID Card</p>
                    </div>
                </div>
            `;

            document.getElementById("studentDetailsContent").innerHTML = content;
            document.getElementById("studentDetailsModal").classList.remove("hidden");
        }

        function closeModal() {
            document.getElementById("studentDetailsModal").classList.add("hidden");
        }
    </script>

</body>
</html>
