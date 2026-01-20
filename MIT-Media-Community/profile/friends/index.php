<?php
// ini_set('display_errors', 1);
// ini_set('display_startup_errors', 1);
// error_reporting(E_ALL);

include '../../config.php';
session_start();

$loggedInStudentId = $_SESSION['student_id'] ?? null;

if (!$loggedInStudentId) {
    die("You must be logged in to view this page.");
}

// Fetch current user's friends list
$query = "SELECT friends FROM users WHERE student_id = ?";
$stmt = $conn->prepare($query);
if (!$stmt) {
    die("Prepare failed: " . $conn->error);
}
$stmt->bind_param("s", $loggedInStudentId);
$stmt->execute();
$stmt->bind_result($friendsString);
$stmt->fetch();
$stmt->close();

// Debug: Show what the DB returned
// echo "Friends string from DB: " . $friendsString;

$friendList = [];
if (!empty($friendsString)) {
    $friendIds = json_decode($friendsString, true); // decode JSON into array
    $friendIds = is_array($friendIds) ? array_filter($friendIds) : [];

    $friendIds = array_map('trim', $friendIds);

    if (!empty($friendIds)) {
        $placeholders = implode(',', array_fill(0, count($friendIds), '?'));
        $types = str_repeat('s', count($friendIds));

        $query = "SELECT student_id, full_name, course, year, profile_pic FROM users WHERE student_id IN ($placeholders)";
        $stmt = $conn->prepare($query);
        if (!$stmt) {
            die("Prepare failed (IN query): " . $conn->error);
        }

        $stmt->bind_param($types, ...$friendIds);
        $stmt->execute();
        $result = $stmt->get_result();

        while ($row = $result->fetch_assoc()) {
            $friendList[] = $row;
        }

        $stmt->close();
    }
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Profile - MIT Media Community</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <link rel="icon" type="image/x-icon" href="https://dprdigitalinnovations.com/mit-media-community/home/assets/logo.png">
</head>
<body class="bg-gray-100 h-screen flex">
    
    <!-- Sidebars -->
    <?php include '../../left-sidebar/index.php'; ?> 

    <!-- Main Section -->
    <div class="flex-1 p-2 lg:p-6 mr-0 lg:mr-64 ml-0 lg:ml-64 overflow-y-auto h-full pb-24" id="main_section">

        <h1 class="text-3xl font-bold mb-6 text-gray-800">Friends List</h1>
        
        <!-- Search Box -->
        <div class="mb-6">
            <label for="searchInput" class="block text-lg font-semibold text-gray-700">Search by Name or ID:</label>
            <input type="text" id="searchInput" placeholder="Search students..." class="mt-2 p-2 border rounded-lg w-full bg-white">
        </div>

        <!-- Filter Dropdown -->
        <div class="mb-6">
            <label for="courseFilter" class="block text-lg font-semibold text-gray-700">Filter by Course:</label>
            <select id="courseFilter" class="mt-2 p-2 border rounded-lg w-full bg-white">
                <option value="all">All Courses</option>
                <option value="BCA">BCA</option>
                <option value="BBA">BBA</option>
                <option value="B.Com">B.Com</option>
                <option value="B.Agr">B.Agr</option>
                <option value="B.Pharma">B.Pharma</option>
                <option value="B.Tech">B.Tech</option>
                <option value="MCA">MCA</option>
                <option value="MBA">MBA</option>
            </select>
        </div>

        <!-- No Results Message -->
        <p id="noResults" class="text-red-500 text-center hidden">No records found.</p>

<!-- Friends List -->
<div id="studentsContainer" class="flex flex-col space-y-4 w-full">
    <?php if (!empty($friendList)): ?>
        <?php foreach ($friendList as $friend): ?>
            <div class="student bg-white shadow-md rounded-lg p-4 flex flex-col sm:flex-row sm:items-center sm:justify-between space-y-4 sm:space-y-0 sm:space-x-4"
                data-course="<?= htmlspecialchars($friend['course']) ?>"
                data-name="<?= strtolower(htmlspecialchars($friend['full_name'])) ?>"
                data-id="<?= htmlspecialchars($friend['student_id']) ?>">

                <!-- Profile Picture & Info -->
                <div class="flex items-center space-x-4">
                    <img src="https://dprdigitalinnovations.com/mit-media-community/sign-up/<?= htmlspecialchars($friend['profile_pic']) ?>" 
                         alt="Profile" 
                         class="w-14 h-14 rounded-full object-cover flex-shrink-0">
                    <div>
                        <h3 class="text-lg font-semibold text-gray-800"><?= htmlspecialchars($friend['full_name']) ?></h3>
                        <p class="text-gray-600 text-sm">@<?= htmlspecialchars($friend['student_id']) ?></p>
                        <p class="text-gray-600 text-sm"><?= htmlspecialchars($friend['course']) ?> - <?= htmlspecialchars($friend['year']) ?> Year</p>
                    </div>
                </div>

                <!-- Action Buttons -->
                <div class="flex flex-wrap sm:flex-nowrap justify-start sm:justify-end gap-2">
                    <a href="https://dprdigitalinnovations.com/mit-media-community/home/user-profile/index.php?student_id=<?= $friend['student_id'] ?>" 
                       class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-1 rounded text-sm text-center">
                        View Profile
                    </a>
                    
                    <a href="https://dprdigitalinnovations.com/mit-media-community/message/message-bot/?friend_id=<?= $friend['student_id'] ?>" 
                    class="bg-green-500 hover:bg-green-600 text-white px-3 py-1 rounded-lg text-sm">
                    Message
                    </a>

                    <button class="remove-friend-btn bg-red-500 text-white px-3 py-1 rounded-lg text-sm" 
                            data-id="<?= htmlspecialchars($friend['student_id']) ?>">
                        Remove
                    </button>
                </div>
            </div>
        <?php endforeach; ?>
    <?php else: ?>
        <p class="text-red-500 text-center">You have no friends added yet.</p>
    <?php endif; ?>
</div>


  <!-- Sidebars -->
    <?php include '../../right-sidebar/index.php'; ?> 

   <!-- Bottom Navbar  -->
     <?php include '../../bottom-navbar/index.php'; ?>
    

    <!-- JavaScript to Filter Students -->
    <script>
        document.getElementById('courseFilter').addEventListener('change', function() {
            let selectedCourse = this.value.toLowerCase();
            let students = document.querySelectorAll('.student');
            let found = false;

            students.forEach(student => {
                let course = student.getAttribute('data-course').toLowerCase();

                if (selectedCourse === 'all' || course === selectedCourse) {
                    student.style.display = 'flex'; 
                    found = true;
                } else {
                    student.style.display = 'none';  
                }
            });

            document.getElementById('noResults').style.display = found ? 'none' : 'block';
        });

        document.getElementById('searchInput').addEventListener('input', function () {
            let searchValue = this.value.trim().toLowerCase();
            let students = document.querySelectorAll('.student');
            let found = false;

            students.forEach(student => {
                let name = student.getAttribute('data-name');
                let id = student.getAttribute('data-id');

                if (name && id) {
                    name = name.toLowerCase();
                    id = id.toLowerCase();

                    if (name.includes(searchValue) || id.includes(searchValue)) {
                        student.style.display = 'flex';  
                        found = true;
                    } else {
                        student.style.display = 'none';  
                    }
                }
            });

            document.getElementById('noResults').style.display = found ? 'none' : 'block';
        });
    </script>

    <script>
    document.querySelectorAll('.student .bg-red-500').forEach(button => {
        button.addEventListener('click', function () {
            const studentCard = this.closest('.student');
            const friendId = studentCard.getAttribute('data-id');

            if (confirm("Are you sure you want to remove this friend?")) {
                fetch('remove_friend.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                    body: 'friend_id=' + encodeURIComponent(friendId)
                })
                .then(res => res.json())
                .then(data => {
                    if (data.success) {
                        studentCard.remove();
                    } else {
                        alert("Failed to remove friend: " + data.message);
                    }
                })
                .catch(err => {
                    alert("An error occurred: " + err);
                });
            }
        });
    });
</script>

</body>
</html>
