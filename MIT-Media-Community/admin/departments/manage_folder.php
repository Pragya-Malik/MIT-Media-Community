<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

if (!isset($_GET['dept_id']) || !is_numeric($_GET['dept_id'])) {
    die("Invalid department ID.");
}

$dept_id = $_GET['dept_id'];

include '../config.php';

// Get department details
$sql = "SELECT * FROM departments WHERE id = $dept_id";
$result = $conn->query($sql);

if ($result->num_rows === 0) {
    die("Department not found.");
}

$department = $result->fetch_assoc();

// Get department notes
$notes_sql = "SELECT * FROM notes WHERE department_id = $dept_id ORDER BY uploaded_at DESC";
$notes_result = $conn->query($notes_sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Manage <?= htmlspecialchars($department['short_name']) ?></title>
  <link rel="icon" type="image/x-icon" href="https://dprdigitalinnovations.com/mit-media-community/home/assets/logo.png">
  <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>

</head>
<body class="bg-gray-50 text-gray-800">

<!-- Sidebar -->
<?php include '../left-sidebar/index.php';?>

<!-- Main Content -->
<div class="flex-1 p-6 ml-64 mr-64 overflow-y-auto h-full">
  <h2 class="text-3xl font-bold text-white bg-blue-500 px-3 py-3 rounded-lg mb-6">
    🏛️ Departments: <?= htmlspecialchars($department['full_name']) ?>
  </h2>

  <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4">
    <!-- Upload Document Button -->
    <div onclick="openModal2()" class="bg-white rounded-lg shadow-md p-4 flex flex-col items-center text-center hover:shadow-lg transition cursor-pointer">
      <div class="w-12 h-12 flex items-center justify-center rounded-full bg-green-400 text-white text-2xl mb-2">⬆️</div>
      <span class="text-gray-700 font-semibold text-sm mt-1">Upload Department</span>
    </div>
  </div>

  <!-- Display Notes -->
  <?php if ($notes_result->num_rows > 0): ?>
    <div class="mt-6 grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4">
      <?php while ($note = $notes_result->fetch_assoc()): ?>
        <div class="bg-white rounded-lg shadow-md p-4">
          <div class="text-blue-600 font-semibold mb-2"><?= htmlspecialchars($note['title']) ?></div>
          <a href="<?= htmlspecialchars($note['file_path']) ?>" target="_blank" class="block text-sm text-blue-500 hover:underline truncate">📄 View File</a>
          <div class="text-xs text-gray-500 mt-2">Uploaded: <?= htmlspecialchars($note['uploaded_at']) ?></div>
        </div>
      <?php endwhile; ?>
    </div>
  <?php else: ?>
    <p class="text-gray-600 mt-6">No documents found for this department.</p>
  <?php endif; ?>
</div>

<!-- Right Sidebar -->
<?php include '../right-sidebar/index.php';?>

<!-- Modal For Upload Document -->
<div id="addDoc" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 hidden">
  <div class="bg-white rounded-xl p-6 w-full max-w-md shadow-2xl transform transition-all">

    <!-- Modal Header -->
    <div class="flex items-center justify-between mb-4">
      <h3 class="text-2xl font-semibold text-gray-800">📄 Add New Document</h3>
      <button onclick="closeModal2()" class="text-gray-400 hover:text-gray-600 text-xl font-bold">&times;</button>
    </div>

    <!-- Form -->
    <form action="upload_document.php" method="POST" enctype="multipart/form-data" class="space-y-5">
      <div>
        <label for="file" class="block text-sm font-medium text-gray-700 mb-1">Upload File</label>
        <input
          type="file"
          name="file"
          id="file"
          required
          class="block w-full text-sm text-gray-900 bg-gray-50 border border-gray-300 rounded-lg cursor-pointer focus:ring-2 focus:ring-blue-500"
        />
      </div>

      <input type="hidden" name="dept_id" value="<?= htmlspecialchars($dept_id) ?>" />

      <div class="flex justify-end space-x-3 pt-2">
        <button type="button" onclick="closeModal2()" class="px-4 py-2 text-sm bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300 transition">Cancel</button>
        <button type="submit" class="px-5 py-2 text-sm bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition font-semibold">Upload</button>
      </div>
    </form>
  </div>
</div>

<!-- Upload Success Toast -->
<?php if (isset($_GET['success']) && $_GET['success'] == '1'): ?>
  <div id="toast-success" class="fixed top-5 right-5 z-50 bg-green-500 text-white px-6 py-3 rounded-lg shadow-lg flex items-center space-x-2 animate-slide-in">
    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
    </svg>
    <span>File uploaded successfully!</span>
  </div>

  <script>
    setTimeout(() => {
      const toast = document.getElementById('toast-success');
      if (toast) toast.remove();
    }, 3000);
  </script>

  <style>
    @keyframes slide-in {
      0% { opacity: 0; transform: translateX(100%); }
      100% { opacity: 1; transform: translateX(0); }
    }
    .animate-slide-in {
      animation: slide-in 0.3s ease-out;
    }
  </style>
<?php endif; ?>

<script>
  function openModal2() {
    document.getElementById("addDoc").classList.remove("hidden");
  }
  function closeModal2() {
    document.getElementById("addDoc").classList.add("hidden");
  }
</script>

</body>
</html>
