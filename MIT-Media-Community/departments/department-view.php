<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();
if (!isset($_SESSION['student_id'])) {
    header("Location: https://dprdigitalinnovations.com/mit-media-community/login/");
    exit();
}

include '../admin/config.php';

$dept_id = isset($_GET['dept_id']) ? (int)$_GET['dept_id'] : 0;

// Fetch department info
$dept = null;
$dept_query = "SELECT * FROM departments WHERE id = $dept_id";
$dept_result = mysqli_query($conn, $dept_query);
if ($dept_result && mysqli_num_rows($dept_result) > 0) {
    $dept = mysqli_fetch_assoc($dept_result);
}

// Fetch notes/study materials
$notes = [];
$notes_query = "SELECT * FROM notes WHERE department_id = $dept_id ORDER BY uploaded_at DESC";
$notes_result = mysqli_query($conn, $notes_query);
if ($notes_result && mysqli_num_rows($notes_result) > 0) {
    while ($row = mysqli_fetch_assoc($notes_result)) {
        $notes[] = $row;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title><?= $dept ? htmlspecialchars($dept['full_name']) : 'Department'; ?> - MIT Media Community</title>
  <link rel="icon" type="image/x-icon" href="https://dprdigitalinnovations.com/mit-media-community/home/assets/logo.png">
  <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>
<body class="bg-gray-100 h-screen flex">

<!-- Sidebar -->
<?php include '../left-sidebar/index.php';?>

<!-- Main Content -->
<div class="flex-1 p-6 ml-64 mr-64 overflow-y-auto h-full">
  <h2 class="text-3xl font-bold text-white bg-blue-500 px-3 py-3 rounded-lg mb-6">
    <?= $dept ? $dept['sticker'] . ' ' . htmlspecialchars($dept['full_name']) : 'Department Not Found'; ?>
  </h2>

  <?php if ($dept): ?>
    <?php if (count($notes) > 0): ?>
      <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
        <?php foreach ($notes as $note): ?>
          <div class="bg-white p-4 rounded-lg shadow hover:shadow-lg transition">
            <h3 class="text-lg font-semibold text-blue-600"><?= htmlspecialchars($note['title']) ?></h3>
            <p class="text-sm text-gray-500 mt-1">Uploaded at: <?= date("M d, Y H:i", strtotime($note['uploaded_at'])) ?></p>
            <a href="https://dprdigitalinnovations.com/mit-media-community/admin/departments/<?= htmlspecialchars($note['file_path']) ?>" target="_blank" class="inline-block mt-3 px-4 py-2 bg-green-500 text-white rounded hover:bg-green-600">
              📄 View Material
            </a>
          </div>
        <?php endforeach; ?>
      </div>
    <?php else: ?>
      <p class="text-gray-600 mt-4">No study materials uploaded yet for this department.</p>
    <?php endif; ?>
  <?php else: ?>
    <p class="text-red-600 text-lg">Invalid department selected.</p>
  <?php endif; ?>
</div>

<!-- Right Sidebar -->
<?php include '../right-sidebar/index.php';?>

</body>
</html>
