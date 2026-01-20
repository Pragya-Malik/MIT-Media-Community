
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - MIT Media Community</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <link rel="icon" type="image/x-icon" href="https://dprdigitalinnovations.com/mit-media-community/home/assets/logo.png">
    <style>
        body {
            overflow-x: hidden;
        }
    </style>
</head>
<body class="h-screen flex items-center justify-center bg-cover bg-center w-screen" style="background-image: url('../../login/assets/mit_college.png');">
    
    <div class="bg-white bg-opacity-90 p-8 rounded-2xl shadow-xl w-full max-w-md mx-4">
        <h2 class="text-3xl font-bold text-center text-gray-800">Welcome Back</h2>
        <p class="text-gray-600 text-center mt-2">Login to access MIT Media Community</p>

       
        
       <form id="login-form" action="authentication.php" method="POST">
            <div>
                <label class="block text-gray-700 font-medium">Username</label>
                <input type="text" name="user" class="w-full p-2 border rounded-lg focus:ring focus:ring-blue-300" required>
            </div>
            
            <div class="mt-4">
                <label class="block text-gray-700 font-medium">Password</label>
                <input type="password" name="pass" class="w-full p-2 border rounded-lg focus:ring focus:ring-blue-300" required>
            </div>
            
            <button type="submit" class="w-full bg-blue-600 hover:bg-blue-800 text-white font-bold py-3 px-6 rounded-lg text-lg transition shadow-lg mt-4">Login</button>
            
        </form>
    </div>
    
</body>
</html>
