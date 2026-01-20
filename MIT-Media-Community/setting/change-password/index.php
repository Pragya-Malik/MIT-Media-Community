<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['student_id'])) {
    header("Location: https://dprdigitalinnovations.com/mit-media-community/login/");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Change Password - MIT Media Community</title>
    <link rel="icon" href="https://dprdigitalinnovations.com/mit-media-community/home/assets/logo.png">
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    
</head>
<body class="bg-gray-100 h-screen flex">

<!-- Right Navbar  -->
<?php include '../../left-sidebar/index.php'; ?>

<div class="flex-1 p-2 lg:p-6 mr-0 lg:mr-64 ml-0 lg:ml-64 overflow-y-auto h-full pb-20" id="main_section">
    <h2 class="text-3xl font-bold text-white bg-blue-500 px-3 py-3 rounded-lg">🔒 Change Password</h2>
    <p class="text-gray-600 py-2">Secure your account by updating your password below.</p>


<div class="max-w-full mx-auto bg-white p-6 rounded-xl shadow-md mt-6">

    <form id="changePasswordForm" action="change_password.php" method="POST" class="space-y-5">

        <!-- Old Password -->
        <div class="relative">
            <label for="oldPassword" class="block text-sm font-medium text-gray-700">Old Password</label>
            <input type="password" id="oldPassword" name="old_password" required
                class="w-full mt-1 px-4 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-400 pr-10">
            <span onclick="toggleVisibility('oldPassword', this)"
                class="absolute top-9 right-3 text-gray-500 cursor-pointer text-lg">👁️</span>
        </div>

        <!-- New Password -->
        <div class="relative">
            <label for="newPassword" class="block text-sm font-medium text-gray-700">New Password</label>
            <input type="password" id="newPassword" name="new_password" required
                class="w-full mt-1 px-4 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-400 pr-10">
            <span onclick="toggleVisibility('newPassword', this)"
                class="absolute top-9 right-3 text-gray-500 cursor-pointer text-lg">👁️</span>
        </div>

        <!-- Confirm Password -->
        <div class="relative">
            <label for="confirmPassword" class="block text-sm font-medium text-gray-700">Confirm Password</label>
            <input type="password" id="confirmPassword" name="confirm_password" required
                class="w-full mt-1 px-4 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-400 pr-10">
            <span onclick="toggleVisibility('confirmPassword', this)"
                class="absolute top-9 right-3 text-gray-500 cursor-pointer text-lg">👁️</span>
            <p id="passwordMatchError" class="text-red-600 text-sm mt-1 hidden">Passwords do not match.</p>
        </div>

        <!-- Footer -->
        <div class="flex justify-between items-center pt-2">
            <button type="submit"
                class="bg-blue-600 hover:bg-blue-700 text-white font-semibold px-5 py-2 rounded-lg">
                Update Password
            </button>
            <a href="" class="text-blue-600 hover:underline text-sm">Forgot Password?</a>
        </div>
    </form>
</div>

<script>
function toggleVisibility(inputId, icon) {
    const input = document.getElementById(inputId);
    if (input.type === "password") {
        input.type = "text";
        icon.textContent = "🙈";
    } else {
        input.type = "password";
        icon.textContent = "👁️";
    }
}

document.getElementById('changePasswordForm').addEventListener('submit', function (e) {
    const newPassword = document.getElementById('newPassword').value;
    const confirmPassword = document.getElementById('confirmPassword').value;
    const errorText = document.getElementById('passwordMatchError');

    if (newPassword !== confirmPassword) {
        e.preventDefault();
        errorText.classList.remove('hidden');
    } else {
        errorText.classList.add('hidden');
    }
});

document.getElementById('changePasswordForm').addEventListener('submit', async function (e) {
    e.preventDefault();

    const form = e.target;
    const formData = new FormData(form);

    const response = await fetch('change_password.php', {
        method: 'POST',
        body: formData
    });

    const result = await response.text();

    if (result === 'success') {
        alert('Password changed successfully!');
        form.reset();
    } else if (result === 'password_mismatch') {
        alert('New password and confirm password do not match.');
    } else if (result === 'incorrect_old_password') {
        alert('Old password is incorrect.');
    } else if (result === 'empty_fields') {
        alert('Please fill in all fields.');
    } else {
        alert('Something went wrong. Try again.');
    }
});


</script>


    

</div>

<!-- Left Navbar  -->
<?php include '../../right-sidebar/index.php'; ?>

<!-- Bottom Navbar  -->
<?php include '../../bottom-navbar/index.php'; ?>


</body>
</html>
