<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign Up - MIT Media Community</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>
<style>
 body
 {
  overflow-x: hidden;
 }

</style>


<body class="min-h-screen overflow-y-auto flex items-center justify-center bg-cover bg-center w-screen my-6" style="background-image: url('assets/mit_college.png');">
    
    <div class="bg-white bg-opacity-90 p-8 rounded-2xl shadow-xl w-full max-w-2xl mx-4" id="main-div">
        <h2 class="text-3xl font-bold text-center text-gray-800">Create Account</h2>
        <p class="text-gray-600 text-center mt-2">Join the MIT Media Community Today</p>
        
        <form action="signup_process.php" method="POST" enctype="multipart/form-data" class="mt-6 space-y-4 ">
            <div class="flex flex-col gap-4 sm:grid sm:grid-cols-2 sm:gap-4">
            <div>
                <label class="block text-gray-700 font-medium" for="full_name">Full Name</label>
                <input type="text" id="full_name" name="full_name" class="w-full p-2 border rounded-lg focus:ring focus:ring-blue-300" required>
            </div>
            <div>
                <label class="block text-gray-700 font-medium" for="fathers_name">Father's Name</label>
                <input type="text" id="fathers_name" name="fathers_name" class="w-full p-2 border rounded-lg focus:ring focus:ring-blue-300" required>
            </div>
        </div>

            
            <div class="flex flex-col gap-4 sm:grid sm:grid-cols-2 sm:gap-4">
                <div>
                    <label class="block text-gray-700 font-medium" for="roll_no">Roll Number</label>
                    <input type="number" id="roll_no" name="roll_no" class="w-full p-2 border rounded-lg focus:ring focus:ring-blue-300" required>
                </div>
                <div>
                    <label class="block text-gray-700 font-medium" for="course">Course</label>
                    <select id="course" name="course" class="w-full p-2 border rounded-lg focus:ring focus:ring-blue-300" required>
                        <option value="" disabled selected>Select Course</option>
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
            </div>
            
            <div class="flex flex-col gap-4 sm:grid sm:grid-cols-2 sm:gap-4">
                <div>
                    <label class="block text-gray-700 font-medium" for="year">Year</label>
                    <select id="year" name="year" class="w-full p-2 border rounded-lg focus:ring focus:ring-blue-300" required>
                        <option value="" disabled selected>Select Year</option>
                        <option>1st Year</option>
                        <option>2nd Year</option>
                        <option>3rd Year</option>
                        <option>4th Year</option>
                    </select>
                </div>
                <div>
                    <label class="block text-gray-700 font-medium" for="branch">Branch</label>
                    <input type="text" id="branch" name="branch" class="w-full p-2 border rounded-lg focus:ring focus:ring-blue-300" >
                </div>
            </div>
            
            <div class="flex flex-col gap-4 sm:grid sm:grid-cols-2 sm:gap-4">
                <div>
                    <label class="block text-gray-700 font-medium" for="mobile_no">Mobile Number</label>
                    <input type="tel" id="mobile_no" name="mobile_no" pattern="[6-9]{1}[0-9]{9}" class="w-full p-2 border rounded-lg focus:ring focus:ring-blue-300" required>
                </div>
                <div>
                    <label class="block text-gray-700 font-medium" for="address">Address</label>
                    <input type="text" id="address" name="address" class="w-full p-2 border rounded-lg focus:ring focus:ring-blue-300" required>
                </div>
            </div>
            
            <div class="flex flex-col gap-4 sm:grid sm:grid-cols-2 sm:gap-4">
                <div>
                    <label class="block text-gray-700 font-medium" for="email">College Official Email ID</label>
                    <input type="email" id="email" name="email" class="w-full p-2 border rounded-lg focus:ring focus:ring-blue-300" required>
                </div>
                <div>
                    <label class="block text-gray-700 font-medium" for="password">Create Password</label>
                    <input type="password" id="password" name="password" minlength="6" class="w-full p-2 border rounded-lg focus:ring focus:ring-blue-300" required>
                </div>
            </div>

            <div class="flex flex-col gap-4 sm:grid sm:grid-cols-2 sm:gap-4">
                <div>
                    <label class="block text-gray-700 font-medium" for="profile_pic">Profile Picture</label>
                    <input type="file" id="profile_pic" name="profile_pic" accept="image/*" class="w-full p-2 border rounded-lg focus:ring focus:ring-blue-300" required>
                </div>
                <div>
                    <label class="block text-gray-700 font-medium" for="college_id">College ID Card</label>
                    <input type="file" id="college_id" name="college_id" accept="image/*" class="w-full p-2 border rounded-lg focus:ring focus:ring-blue-300" required>
                </div>
            </div>
            
            <div>
                <label class="block text-gray-700 font-medium" for="bio">Bio (Optional)</label>
                <textarea id="bio" name="bio" class="w-full p-2 border rounded-lg focus:ring focus:ring-blue-300" rows="3" placeholder="Tell us about yourself..."></textarea>
            </div>
            
            <button type="submit" class="w-full bg-blue-600 hover:bg-blue-800 text-white font-bold py-3 px-6 rounded-lg text-lg transition shadow-lg">Sign Up</button>
            
            <p class="text-center text-gray-700 mt-4">Already have an account? <a href="https://dprdigitalinnovations.com/mit-media-community/login/" class="text-blue-600 hover:underline">Login here</a></p>
        </form>

    </div>
    
</body>
</html>