<?php
session_start();
include '../config.php'; // Database connection

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $student_id = trim($_POST['student_id']);
    $password = trim($_POST['password']);

    if (empty($student_id) || empty($password)) {
        $error = "Student ID and Password are required.";
    } else {
        // Fetch user with approved status
        $query = "SELECT * FROM users WHERE student_id = ? AND status = 'approved'";
        $stmt = $conn->prepare($query);

        if (!$stmt) {
            die("SQL Error: " . $conn->error);
        }

        $stmt->bind_param("s", $student_id);
        $stmt->execute();
        $result = $stmt->get_result();
        $user = $result->fetch_assoc();

        if ($user) {
            // If passwords are hashed
            if (password_verify($password, $user['password'])) {
                $_SESSION['student_id'] = $user['student_id'];
                $_SESSION['student_name'] = $user['full_name'];
                header("Location: dashboard.php");
                exit();
            } 
            // If passwords are stored as plain text (Not recommended, but check this)
            elseif ($password === $user['password']) {
                $_SESSION['student_id'] = $user['student_id'];
                $_SESSION['student_name'] = $user['full_name'];
                header("Location: https://dprdigitalinnovations.com/mit-media-community/home/");
                exit();
            } 
            else {
                $error = "Incorrect password.";
            }
        } else {
            $error = "Invalid Student ID or account not approved.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - MIT Media Community</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <style>
        body {
            overflow-x: hidden;
        }
    </style>
</head>
<body class="h-screen flex items-center justify-center bg-cover bg-center w-screen" style="background-image: url('assets/mit_college.png');">
    
    <div class="bg-white bg-opacity-90 p-8 rounded-2xl shadow-xl w-full max-w-md mx-4">
        <h2 class="text-3xl font-bold text-center text-gray-800">Welcome Back</h2>
        <p class="text-gray-600 text-center mt-2">Login to access MIT Media Community</p>

        <?php if (isset($error)) : ?>
            <p class="text-center text-red-600 mt-3"><?php echo $error; ?></p>
        <?php endif; ?>
        
        <form action="" method="POST" class="mt-6 space-y-4">
            <div>
                <label class="block text-gray-700 font-medium">Student ID</label>
                <input type="text" name="student_id" class="w-full p-2 border rounded-lg focus:ring focus:ring-blue-300" required>
            </div>
            
            <div>
                <label class="block text-gray-700 font-medium">Password</label>
                <input type="password" name="password" class="w-full p-2 border rounded-lg focus:ring focus:ring-blue-300" required>
            </div>
            
            <button type="submit" class="w-full bg-blue-600 hover:bg-blue-800 text-white font-bold py-3 px-6 rounded-lg text-lg transition shadow-lg">Login</button>
            
            <p class="text-center text-gray-700 mt-4">
                <a href="#" class="text-red-600 hover:underline">Forgot Password?</a>
            </p>
            
            <p class="text-center text-gray-700 mt-2">Don't have an account? <a href="https://dprdigitalinnovations.com/mit-media-community/sign-up/" class="text-blue-600 hover:underline">Sign up here</a></p>
        </form>
    </div>
    
</body>
</html>
