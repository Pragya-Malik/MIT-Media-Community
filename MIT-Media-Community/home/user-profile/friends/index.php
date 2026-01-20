
<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);


session_start();
require '../../../config.php'; // Update this path if needed

// Get current or passed student_id
$student_id = $_GET['student_id'] ?? $_SESSION['student_id'] ?? null;

if (!$student_id) {
    echo "Invalid request.";
    exit;
}

// Fetch the user's friend list (JSON or CSV string)
$sql = "SELECT friends FROM users WHERE student_id = ?";
$stmt = $conn->prepare($sql);

if (!$stmt) {
    die("SQL Prepare Error: " . $conn->error);
}

$stmt->bind_param("s", $student_id);
if (!$stmt->execute()) {
    die("SQL Execute Error: " . $stmt->error);
}

$result = $stmt->get_result();
$friends = [];

if ($row = $result->fetch_assoc()) {
    $friends_raw = $row['friends'];

    // Attempt to decode as proper JSON array
    $decoded = json_decode($friends_raw, true);

    // If decoding fails, handle as comma-separated fallback
    if (is_array($decoded)) {
        $friends = $decoded;
    } else {
        $clean = str_replace(['"', '[', ']'], '', $friends_raw); // remove wrapping
        $friends = array_filter(array_map('trim', explode(',', $clean)));
    }
}

// Fetch data of each friend
$friend_details = [];

if (!empty($friends)) {
    $placeholders = implode(',', array_fill(0, count($friends), '?'));
    $types = str_repeat('s', count($friends));
    $sql = "SELECT student_id, full_name, course, profile_pic FROM users WHERE student_id IN ($placeholders)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param($types, ...$friends);
    if (!$stmt->execute()) {
        die("Friend Fetch Error: " . $stmt->error);
    }
    $friend_details = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Friends - MIT Media Community</title>
  <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
  <link rel="icon" href="https://dprdigitalinnovations.com/mit-media-community/home/assets/logo.png" type="image/x-icon">
</head>
<body class="bg-gray-100 h-screen flex">

<?php include '../../../left-sidebar/index.php'; ?> 

    <div class="flex-1 p-2 lg:p-6 mr-0 lg:mr-64 ml-0 lg:ml-64 overflow-y-auto h-full pb-24" id="main_section">

    <h1 class="text-3xl font-bold mb-6 text-gray-800">Friends List</h1>

    <div class="mb-6">
        <label for="searchInput" class="block text-lg font-semibold text-gray-700">Search by Name or ID:</label>
        <input type="text" id="searchInput" placeholder="Search students..." class="mt-2 p-2 border rounded-lg w-full bg-white">
    </div>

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

    <div id="studentsContainer" class="flex flex-col space-y-4">
    <?php if (empty($friend_details)): ?>
        <p class="text-gray-600 text-center">No friends found.</p>
    <?php else: ?>
        <?php foreach ($friend_details as $friend): ?>
            <div class="student bg-white shadow-md rounded-lg p-4 flex items-center space-x-4"
                 data-course="<?= htmlspecialchars($friend['course']) ?>"
                 data-name="<?= htmlspecialchars($friend['full_name']) ?>"
                 data-id="<?= htmlspecialchars($friend['student_id']) ?>">

                <img src="https://dprdigitalinnovations.com/mit-media-community/sign-up/<?= htmlspecialchars($friend['profile_pic']) ?>" alt="Profile"
                     class="w-14 h-14 rounded-full object-cover">
                <div class="flex-1">
                    <h3 class="text-lg font-semibold text-gray-800"><?= htmlspecialchars($friend['full_name']) ?></h3>
                    <p class="text-gray-600 text-sm">@<?= htmlspecialchars($friend['student_id']) ?></p>
                    <p class="text-gray-600 text-sm"><?= htmlspecialchars($friend['course']) ?></p>
                </div>
                <div class="flex space-x-2">
                    <a href="/mit-media-community/home/user-profile/index.php?student_id=<?= $friend['student_id'] ?>"
                       class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-1 rounded text-sm">View Profile</a>
                    <?php if ($student_id === $_SESSION['student_id']): ?>
                        <button class="bg-green-500 text-white px-3 py-1 rounded-lg">Message</button>
                        <button class="remove-friend-btn bg-red-500 text-white px-3 py-1 rounded-lg"
                                data-id="<?= $friend['student_id'] ?>">Remove</button>
                    <?php endif; ?>
                </div>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>
    </div>
</div>

<?php include '../../../right-sidebar/index.php'; ?>
  <!-- Bottom Navbar  -->
     <?php include '../../../bottom-navbar/index.php'; ?>

<!-- JavaScript Filtering -->
<script>
document.getElementById('courseFilter').addEventListener('change', function () {
    let selectedCourse = this.value.toLowerCase();
    let students = document.querySelectorAll('.student');
    let found = false;

    students.forEach(student => {
        let course = student.getAttribute('data-course').toLowerCase();
        student.style.display = (selectedCourse === 'all' || course === selectedCourse) ? 'flex' : 'none';
        if (student.style.display === 'flex') found = true;
    });

    document.getElementById('noResults').style.display = found ? 'none' : 'block';
});

document.getElementById('searchInput').addEventListener('input', function () {
    let searchValue = this.value.trim().toLowerCase();
    let students = document.querySelectorAll('.student');
    let found = false;

    students.forEach(student => {
        let name = student.getAttribute('data-name').toLowerCase();
        let id = student.getAttribute('data-id').toLowerCase();
        student.style.display = (name.includes(searchValue) || id.includes(searchValue)) ? 'flex' : 'none';
        if (student.style.display === 'flex') found = true;
    });

    document.getElementById('noResults').style.display = found ? 'none' : 'block';
});
</script>

</body>
</html>
