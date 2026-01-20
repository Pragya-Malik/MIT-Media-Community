<?php
session_start();
if (!isset($_SESSION['student_id'])) {
    header("Location: https://dprdigitalinnovations.com/mit-media-community/login/");
    exit();
}

include '../../config.php';
$currentStudentId = $_SESSION['student_id'];

// ✅ Fetch only requests SENT TO YOU (not by you)
$query = $conn->prepare("
    SELECT fr.id, u.full_name, u.student_id, u.year, u.course, u.branch, u.profile_pic, u.email
    FROM friend_requests fr
    JOIN users u ON fr.sender_id = u.student_id
    WHERE fr.receiver_id = ? AND fr.status = 'pending'
");
$query->bind_param("s", $currentStudentId);
$query->execute();
$result = $query->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Friend Requests - MIT Media Community</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" href="https://dprdigitalinnovations.com/mit-media-community/home/assets/logo.png">
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>
<body class="bg-gray-100 h-screen flex">

<!-- Left Sidebar -->
<?php include '../../left-sidebar/index.php'; ?>

<!-- Main Content -->
    <div class="flex-1 p-4 lg:p-6 mr-0 lg:mr-64 ml-0 lg:ml-64 overflow-y-auto h-full pb-24" id="main_section">
    <h2 class="text-2xl font-semibold text-white bg-blue-600 px-4 py-2 rounded-lg mb-4 shadow">
    Friend Requests
    </h2>


<?php if (isset($_SESSION['alert'])): ?>
    <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4 text-sm sm:text-base">
        <?= htmlspecialchars($_SESSION['alert']) ?>
    </div>
    <script>
        setTimeout(() => {
            const alertBox = document.querySelector('.bg-green-100');
            if (alertBox) alertBox.style.display = 'none';
        }, 3000);
    </script>
    <?php unset($_SESSION['alert']); ?>
<?php endif; ?>

<?php if ($result->num_rows > 0): ?>
    <div class="space-y-4">
        <?php while ($row = $result->fetch_assoc()): ?>
            <?php
                $profilePic = htmlspecialchars($row['profile_pic']);
                $fullProfilePath = "https://dprdigitalinnovations.com/mit-media-community/sign-up/" . $profilePic;
            ?>
            <div class="bg-white rounded-lg shadow p-4 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                <div class="flex items-center gap-4">
                    <?php if (!empty($row['profile_pic'])): ?>
                        <img src="<?= $fullProfilePath ?>" alt="User Profile" class="w-12 h-12 rounded-full object-cover">
                    <?php endif; ?>
                    <div>
                        <h3 class="text-lg font-medium text-gray-900"><?= htmlspecialchars($row['full_name']) ?></h3>
                        <p class="text-sm text-gray-500">@<?= htmlspecialchars($row['student_id']) ?></p>
                        <p class="text-sm text-gray-500"><?= htmlspecialchars($row['year']) ?> - <?= htmlspecialchars($row['course']) ?></p>
                    </div>
                </div>
                <div class="flex flex-col sm:flex-row sm:items-center gap-2">
                    <a href="https://dprdigitalinnovations.com/mit-media-community/home/user-profile/index.php?student_id=<?= $row['student_id'] ?>" class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-1 rounded text-sm text-center">View Profile</a>
                    <form action="handle_friend_action.php" method="POST">
                        <input type="hidden" name="request_id" value="<?= $row['id'] ?>">
                        <input type="hidden" name="action" value="accept">
                        <button type="submit" class="bg-green-500 hover:bg-green-600 text-white px-4 py-1 rounded text-sm w-full sm:w-auto">Accept</button>
                    </form>
                    <form action="handle_friend_action.php" method="POST">
                        <input type="hidden" name="request_id" value="<?= $row['id'] ?>">
                        <input type="hidden" name="action" value="reject">
                        <button type="submit" class="bg-red-500 hover:bg-red-600 text-white px-4 py-1 rounded text-sm w-full sm:w-auto">Reject</button>
                    </form>
                </div>
            </div>
        <?php endwhile; ?>
    </div>
<?php else: ?>
    <p class="text-gray-600">No pending friend requests.</p>
<?php endif; ?>
</div>

<!-- Right Sidebar -->
<?php include '../../right-sidebar/index.php'; ?>

 <!-- Bottom Navbar  -->
<?php include '../../bottom-navbar/index.php'; ?>

</body>
</html>
