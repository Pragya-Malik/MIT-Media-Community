<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
session_start();

if (!isset($_SESSION['mitmediacommunity'])) {
    header("Location: https://dprdigitalinnovations.com/mit-media-community/admin/login/");
    exit();
}

include '../config.php';  // Include database connection

// Fetch ALL student complaints (no status filter)
$sql = "SELECT * FROM complaints WHERE  complaint_status = 'pending' ORDER BY submitted_at DESC";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en"> 
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Complaints - MIT Media Community</title>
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
    <?php include '../left-sidebar/index.php';?>

    <!-- Main Content -->
    <div class="flex-1 p-6 ml-64 mr-64 overflow-y-auto h-full">
        <h2 class="text-3xl font-bold text-white bg-blue-500 px-3 py-3 rounded-lg">All Student Complaints</h2>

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
                    <td class="p-4"><?php echo $row['submitted_at']; ?></td>
                    <td class="p-4"><?php echo $row['name']; ?></td>
                    <td class="p-4"><?php echo $row['email']; ?></td>
                    <td class="p-4"><?php echo $row['course']; ?></td>
                    <td class="p-4 flex gap-2">
                        <button onclick="viewDetails('<?php echo htmlspecialchars(json_encode($row), ENT_QUOTES, 'UTF-8'); ?>')" class="bg-blue-500 text-white px-4 py-2 rounded">View</button>
                        
                        <!-- Optional: Approve/Reject actions -->
                       <form action="approve_complaint.php" method="POST" style="display:inline;">
                            <input type="hidden" name="complaint_id" value="<?php echo $row['id']; ?>">
                            <button type="submit" class="bg-green-500 text-white px-4 py-2 rounded">Approve</button>
                        </form>


                        <form action="reject_complaint.php" method="POST">
                            <input type="hidden" name="complaint_id" value="<?php echo $row['id']; ?>">
                            <button type="submit" class="bg-red-500 text-white px-4 py-2 rounded">Reject</button>
                        </form>
                    </td>
                </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>

    <!-- Right Sidebar -->
    <?php include '../right-sidebar/index.php';?>

    <!-- Complaint Details Modal -->
    <div id="studentDetailsModal" class="fixed inset-0 bg-gray-900 bg-opacity-50 flex items-center justify-center hidden">
        <div class="bg-white p-6 rounded-lg shadow-xl w-full max-w-lg relative">
            <!-- Close Button -->
            <button onclick="closeModal()" class="absolute top-3 right-3 text-gray-600 hover:text-gray-900 text-2xl font-bold">&times;</button>
            
            <h2 class="text-2xl font-bold mb-4 text-center text-blue-600">Complaint Details</h2>
            
            <div id="studentDetailsContent" class="grid grid-cols-2 gap-4">
                <!-- Dynamic complaint details -->
            </div>

            <div class="mt-6 text-center">
                <button onclick="closeModal()" class="bg-red-500 text-white px-5 py-2 rounded-lg hover:bg-red-600">
                    Close
                </button>
            </div>
        </div>
    </div>

    <!-- JavaScript for Modal -->
    <script>
        function viewDetails(data) {
            let complaint = JSON.parse(data);
            let content = `
                <p><strong>Date:</strong> ${complaint.created_at}</p>
                <p><strong>Name:</strong> ${complaint.name}</p>
                <p><strong>Course:</strong> ${complaint.course}</p>
                <p><strong>Year:</strong> ${complaint.year}</p>
                <p><strong>Branch:</strong> ${complaint.branch}</p>
                <p><strong>Mobile No:</strong> ${complaint.mobile}</p>
                <p><strong>Category:</strong> ${complaint.category}</p>
                <p><strong>Student Id:</strong> ${complaint.student_id}</p>
                <p class="col-span-2"><strong>Email:</strong> ${complaint.email}</p>
                <p class="col-span-2"><strong>Complaint:</strong> ${complaint.message}</p>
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
