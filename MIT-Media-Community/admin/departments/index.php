<?php
// Enable error reporting
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();

if (!isset($_SESSION['mitmediacommunity'])) {
    header("Location: https://dprdigitalinnovations.com/mit-media-community/admin/login/");
    exit();
}

include '../config.php';

// Fetch departments from the database
$sql = "SELECT * FROM departments";
$result = $conn->query($sql);
$departments = [];

if ($result && $result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        $departments[] = $row;
    }
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Departments - MIT Media Community</title>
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

<!-- Sidebar -->
<?php include '../left-sidebar/index.php';?>

<!-- Main Content -->
<div class="flex-1 p-6 ml-64 mr-64 overflow-y-auto h-full">
  <h2 class="text-3xl font-bold text-white bg-blue-500 px-3 py-3 rounded-lg mb-6">🏛️ Departments</h2>

  <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4">

    <!-- Add Department Button -->
    <div onclick="openModal()" class="bg-white rounded-lg shadow-md p-4 flex flex-col items-center text-center hover:shadow-lg transition cursor-pointer">
      <div class="w-12 h-12 flex items-center justify-center rounded-full bg-green-400 text-white text-2xl mb-2">╋</div>
      <span class="text-gray-700 font-semibold text-sm mt-1">Add Department</span>
    </div>

    <!-- Display departments -->
    <?php foreach ($departments as $department): ?>
      <a href="manage_folder.php?dept_id=<?= $department['id'] ?>" class="block">
        <div class="bg-white rounded-lg shadow-md p-4 flex flex-col items-center text-center hover:shadow-lg transition cursor-pointer">
          <span class="text-4xl mb-2"><?= htmlspecialchars($department['sticker']); ?></span>
          <span class="text-blue-600 font-bold text-xl"><?= htmlspecialchars($department['short_name']); ?></span>
          <p class="text-sm text-gray-600 mt-1"><?= htmlspecialchars($department['full_name']); ?></p>
        </div>
      </a>
    <?php endforeach; ?>

  </div>
</div>

<?php include '../right-sidebar/index.php';?>

<!-- Modal -->
<div id="addModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center hidden z-50">
  <div class="bg-white rounded-lg p-6 w-full max-w-sm shadow-lg">
    <h3 class="text-xl font-semibold mb-4 text-gray-800">Add New Department</h3>
    <form id="addDepartmentForm">
      <input type="text" name="sticker" placeholder="Sticker (e.g. 💻)" required class="w-full px-3 py-2 border rounded mb-3" />
      <input type="text" name="short_name" placeholder="Course Short Name (e.g. BCA)" required class="w-full px-3 py-2 border rounded mb-3" />
      <input type="text" name="full_name" placeholder="Course Full Name (e.g. Bachelor of Computer Applications)" required class="w-full px-3 py-2 border rounded mb-4" />
      <div class="flex justify-end gap-2">
        <button type="button" onclick="closeModal()" class="px-4 py-2 bg-gray-300 rounded hover:bg-gray-400">Cancel</button>
        <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">Create</button>
      </div>
    </form>
  </div>
</div>

<!-- JavaScript -->
<script>
  function openModal() {
    document.getElementById("addModal").classList.remove("hidden");
  }

  function closeModal() {
    document.getElementById("addModal").classList.add("hidden");
  }

  document.getElementById("addDepartmentForm").addEventListener("submit", function (e) {
    e.preventDefault();

    const formData = new FormData(this);

    fetch('create_folder.php', {
      method: 'POST',
      body: formData
    })
    .then(res => res.text())
    .then(data => {
      alert(data);
      if (data.toLowerCase().includes("success")) {
        location.reload();
      }
      closeModal();
    })
    .catch(err => {
      alert("Error: " + err);
    });
  });
</script>

</body>
</html>
