<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

session_start();
include '../config.php';

if (!isset($_SESSION['student_id'])) {
    header("Location: ../login.php");
    exit;
}

$myId = $_SESSION['student_id'];

// Get sent friend requests FIRST to avoid undefined variable
$sentRequests = [];
$sentQuery = "SELECT receiver_id FROM friend_requests WHERE sender_id = ?";
$sentStmt = $conn->prepare($sentQuery);
$sentStmt->bind_param("s", $myId);
$sentStmt->execute();
$sentResult = $sentStmt->get_result();

while ($row = $sentResult->fetch_assoc()) {
    $sentRequests[] = $row['receiver_id'];
}

// Get current user's friends list
$myFriendsSql = "SELECT friends FROM users WHERE student_id = ?";
$myFriendsStmt = $conn->prepare($myFriendsSql);
$myFriendsStmt->bind_param("s", $myId);
$myFriendsStmt->execute();
$myFriendsResult = $myFriendsStmt->get_result();
$myFriendsRow = $myFriendsResult->fetch_assoc();
$myFriendsList = json_decode($myFriendsRow['friends'], true) ?? [];

// Fetch all other students
$sql = "SELECT * FROM users WHERE student_id != ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $myId);
$stmt->execute();
$result = $stmt->get_result();

$students = [];

while ($row = $result->fetch_assoc()) {
    $row['is_friend'] = in_array($row['student_id'], $myFriendsList);
    $row['already_sent'] = in_array($row['student_id'], $sentRequests);
    $students[] = $row;
}
?>




<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Friends - MIT Media Community</title>
    <link rel="icon" type="image/x-icon" href="https://dprdigitalinnovations.com/mit-media-community/home/assets/logo.png">
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>
<body class="bg-gray-100 h-screen flex">

<!-- Left Sidebar -->
<?php include '../left-sidebar/index.php'; ?>

<!-- Main Content -->
<div class="flex-1 p-2 lg:p-6 mr-0 lg:mr-64 ml-0 lg:ml-64 overflow-y-auto h-full" id="main_section">
    <h1 class="text-3xl font-bold mb-6 text-white bg-blue-500 px-3 py-3 rounded-lg">Students List</h1>

    <!-- Search -->
    <div class="mb-6">
        <label for="searchInput" class="block text-lg font-semibold text-gray-700">Search by Name or ID:</label>
        <input type="text" id="searchInput" placeholder="Search students..." class="mt-2 p-2 border rounded-lg w-full bg-white">
    </div>

    <!-- Filter -->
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

    <p id="noResults" class="text-red-500 text-center hidden">No records found.</p>

<!-- Student List -->
<div id="studentsContainer" class="flex flex-col space-y-4 px-2 sm:px-4 md:px-6 lg:px-8 pb-20">

    <?php foreach ($students as $student): ?>
        <div class="student bg-white shadow-md rounded-lg p-4 flex flex-col sm:flex-row sm:items-center sm:justify-between space-y-3 sm:space-y-0 sm:space-x-4"
             data-course="<?= htmlspecialchars($student['course']) ?>"
             data-name="<?= strtolower(htmlspecialchars($student['full_name'])) ?>"
             data-id="<?= strtolower(htmlspecialchars($student['student_id'])) ?>">

            <!-- Profile Image & Info -->
            <div class="flex items-center space-x-4 w-full sm:w-auto">
                <img src="https://dprdigitalinnovations.com/mit-media-community/sign-up/<?= htmlspecialchars($student['profile_pic']) ?>"
                     class="w-14 h-14 rounded-full object-cover" alt="Profile">
                <div>
                    <h3 class="text-lg font-semibold text-gray-800"><?= htmlspecialchars($student['full_name']) ?></h3>
                    <p class="text-gray-600 text-sm">@<?= htmlspecialchars($student['student_id']) ?></p>
                    <p class="text-gray-600 text-sm"><?= htmlspecialchars($student['course']) ?> - <?= htmlspecialchars($student['year']) ?></p>
                    <p class="text-gray-500 text-xs"><?= htmlspecialchars($student['branch']) ?></p>
                </div>
            </div>

            <!-- Actions -->
            <div class="flex flex-wrap sm:flex-nowrap justify-start sm:justify-end space-x-2 w-full sm:w-auto">
                <a href="../home/user-profile/index.php?student_id=<?= urlencode($student['student_id']) ?>"
                   class="bg-blue-500 text-white px-3 py-1 rounded-lg hover:bg-blue-600 text-sm">Profile</a>

                <?php if ($student['is_friend']): ?>
                    <button class="remove-friend-btn bg-yellow-500 text-white px-3 py-1 rounded-lg hover:bg-yellow-600 text-sm"
                            data-id="<?= htmlspecialchars($student['student_id']) ?>">Remove</button>
                <?php elseif ($student['already_sent']): ?>
                    <button class="cancel-btn bg-red-500 text-white px-3 py-1 rounded-lg hover:bg-red-600 text-sm"
                            data-id="<?= htmlspecialchars($student['student_id']) ?>">Cancel Request</button>
                <?php else: ?>
                    <button class="connect-btn bg-green-500 text-white px-3 py-1 rounded-lg hover:bg-green-600 text-sm"
                            data-id="<?= htmlspecialchars($student['student_id']) ?>">Connect</button>
                <?php endif; ?>
            </div>

        </div>
    <?php endforeach; ?>

</div>

<!-- Right Sidebar -->
<?php include '../right-sidebar/index.php'; ?>

 <!-- Bottom Sidebar  -->
<?php include '../bottom-navbar/index.php'; ?>

<!-- Scripts -->
<script>
    function handleRequestButton(button) {
        const receiverId = button.getAttribute('data-id');

        if (button.classList.contains('connect-btn')) {
            fetch('send-request.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                body: `receiver_id=${encodeURIComponent(receiverId)}`
            })
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    button.textContent = 'Cancel Request';
                    button.classList.remove('bg-green-500', 'hover:bg-green-600', 'connect-btn');
                    button.classList.add('bg-red-500', 'hover:bg-red-600', 'cancel-btn');
                } else {
                    alert(data.message);
                }
            });
        } else if (button.classList.contains('cancel-btn')) {
            fetch('cancel-request.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                body: `receiver_id=${encodeURIComponent(receiverId)}`
            })
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    button.textContent = 'Connect';
                    button.classList.remove('bg-red-500', 'hover:bg-red-600', 'cancel-btn');
                    button.classList.add('bg-green-500', 'hover:bg-green-600', 'connect-btn');
                } else {
                    alert(data.message);
                }
            });
        }
    }

    document.querySelectorAll('.connect-btn, .cancel-btn').forEach(button => {
        button.addEventListener('click', () => handleRequestButton(button));
    });

    // remove
    document.querySelectorAll('.remove-friend-btn').forEach(button => {
    button.addEventListener('click', () => {
        const friendId = button.getAttribute('data-id');
        fetch('remove-friend.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
            body: `friend_id=${encodeURIComponent(friendId)}`
        })
        .then(res => res.json())
        .then(data => {
            if (data.success) {
                button.textContent = 'Connect';
                button.classList.remove('bg-yellow-500', 'hover:bg-yellow-600', 'remove-friend-btn');
                button.classList.add('bg-green-500', 'hover:bg-green-600', 'connect-btn');
            } else {
                alert(data.message);
            }
        });
    });
});


    // Search & Filter
    const searchInput = document.getElementById('searchInput');
    const courseFilter = document.getElementById('courseFilter');
    const students = document.querySelectorAll('.student');
    const noResults = document.getElementById('noResults');

    function filterStudents() {
        const searchValue = searchInput.value.trim().toLowerCase();
        const selectedCourse = courseFilter.value.toLowerCase();
        let found = false;

        students.forEach(student => {
            const name = student.getAttribute('data-name');
            const id = student.getAttribute('data-id');
            const course = student.getAttribute('data-course').toLowerCase();
            const matchesSearch = name.includes(searchValue) || id.includes(searchValue);
            const matchesCourse = selectedCourse === 'all' || course === selectedCourse;

            if (matchesSearch && matchesCourse) {
                student.style.display = 'flex';
                found = true;
            } else {
                student.style.display = 'none';
            }
        });

        noResults.style.display = found ? 'none' : 'block';
    }

    searchInput.addEventListener('input', filterStudents);
    courseFilter.addEventListener('change', filterStudents);
</script>
</body>
</html>
