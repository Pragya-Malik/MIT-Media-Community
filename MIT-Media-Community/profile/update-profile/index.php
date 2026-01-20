<?php
session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);



// Check if the user is logged in
if (!isset($_SESSION['student_id'])) {
    header("Location: index.php");
    exit();
}

// Database connection
include '../../config.php';

$student_id = $_SESSION['student_id'];

// Fetch user data
$query = "SELECT * FROM users WHERE student_id = '$student_id'";
$result = mysqli_query($conn, $query);

if (!$result || mysqli_num_rows($result) == 0) {
    die("User not found!");
}

$user = mysqli_fetch_assoc($result);

// Assign user data
$profile_pic = $user['profile_pic'];
$cover_photo = $user['cover_photo'];
$full_name = $user['full_name'];
$course = $user['course'];
$year = $user['year'];
$portfolio = $user['portfolio'];
$bio = $user['bio'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update Profile - MIT Media Community</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <link rel="icon" type="image/x-icon" href="https://dprdigitalinnovations.com/mit-media-community/home/assets/logo.png">
    <script>
        function enableEdit(id) {
            document.getElementById(id).removeAttribute('readonly');
            document.getElementById(id).focus();
        }

        function triggerFileInput(id) {
            document.getElementById(id).click();
        }
    </script>
</head>
<body class="bg-gray-100 h-screen flex">
    
    <!-- Sidebar -->
    <?php include '../../left-sidebar/index.php'; ?>

    <!-- Main Content -->
    <div class="flex-1 p-2 lg:p-6 mr-0 lg:mr-64 ml-0 lg:ml-64 overflow-y-auto h-full pb-24" id="main_section">
        <div class="bg-white p-6 rounded-lg shadow-md">
            <h2 class="text-2xl font-bold mb-4">Update Profile</h2>
            
            <form action="update_profile_action.php" method="POST" enctype="multipart/form-data">
                <!-- Cover Picture -->
                <div class="mb-4 relative">
                <img 
                    id="coverPreview" 
                    src="https://dprdigitalinnovations.com/mit-media-community/sign-up/<?php echo $cover_photo; ?>" 
                    alt="Cover Picture" 
                    class="w-full h-auto sm:h-48 rounded-lg bg-blue-500 sm:object-cover"
                />


                    <input type="file" name="cover_photo" id="coverInput" class="hidden" onchange="document.getElementById('coverPreview').src = window.URL.createObjectURL(this.files[0])">
                    <button type="button" onclick="triggerFileInput('coverInput')" class="absolute top-2 right-2 bg-gray-800 text-white p-2 rounded">✏️</button>
                </div>
                
                <!-- Profile Picture -->
                <div class="mb-4 flex items-center">
                    <img id="profilePreview" src="https://dprdigitalinnovations.com/mit-media-community/sign-up/<?php echo $profile_pic; ?>" alt="Profile Picture" class="w-20 h-20 rounded-full border object-cover">
                    <input type="file" name="profile_picture" id="profileInput" class="hidden" onchange="document.getElementById('profilePreview').src = window.URL.createObjectURL(this.files[0])">
                    <button type="button" onclick="triggerFileInput('profileInput')" class="ml-4 bg-gray-800 text-white p-2 rounded">✏️</button>
                </div>
 
                <!-- Full Name -->
                <div class="mb-4 flex items-center">
                    <input type="text" name="full_name" id="full_name" value="<?php echo htmlspecialchars($full_name); ?>" readonly class="border p-2 rounded w-full">
                    <button type="button" onclick="enableEdit('full_name')" class="ml-2 bg-gray-800 text-white p-2 rounded">✏️</button>
                </div>

                <!-- Course & Year -->
                <div class="mb-4">
                    <label class="block text-gray-700">Course:</label>
                    <select name="course" id="course" class="border p-2 rounded w-full">
                        <option selected><?php echo htmlspecialchars($course); ?></option>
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
                
                <div class="mb-4">
                    <label class="block text-gray-700">Year:</label>
                    <select name="year" id="year" class="border p-2 rounded w-full">
                        <option selected><?php echo htmlspecialchars($year); ?></option>
                        <option>1st Year</option>
                        <option>2nd Year</option>
                        <option>3rd Year</option>
                        <option>4th Year</option>
                    </select>
                </div>

                <!-- Portfolio Link -->
                <div class="mb-4 flex items-center">
                    <input type="text" name="portfolio" id="portfolio" placeholder="Add Portfolio Link" value="<?php echo htmlspecialchars($portfolio); ?>" readonly class="border p-2 rounded w-full">
                    <button type="button" onclick="enableEdit('portfolio')" class="ml-2 bg-gray-800 text-white p-2 rounded">✏️</button>
                </div>

                <!-- Bio -->
                <div class="mb-4 flex items-center">
                    <textarea name="bio" id="bio" readonly class="border p-2 rounded w-full"><?php echo htmlspecialchars($bio); ?></textarea>
                    <button type="button" onclick="enableEdit('bio')" class="ml-2 bg-gray-800 text-white p-2 rounded">✏️</button>
                </div>

                <!-- Password Change -->
                <div class="mb-4 flex items-center">
                    <input type="password" name="password" id="password" placeholder="Change Password" class="border p-2 rounded w-full">
                </div>
                
                <!-- Submit Button -->
                <div class="mt-4">
                    <button type="submit" class="bg-blue-500 text-white px-4 py-2 rounded">Save Changes</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Right Sidebar -->
    <?php include '../../right-sidebar/index.php'; ?>
    
    <!-- Bottom Navbar  -->
     <?php include '../../bottom-navbar/index.php'; ?>
    
</body>
</html>
