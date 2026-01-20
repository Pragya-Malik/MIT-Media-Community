<?php
session_start();
// var_dump($_SESSION); // Debugging: Check session values

if (!isset($_SESSION['student_id'])) {
    // echo "Redirecting to login...";
    header("Location: https://dprdigitalinnovations.com/mit-media-community/login/");
    exit();
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>New Post - MIT Media Community</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <link rel="icon" type="image/x-icon" href="https://dprdigitalinnovations.com/mit-media-community/home/assets/logo.png">
</head>
<body class="bg-gray-100 h-screen flex">
    
    <!-- Sidebar -->
    <?php include '../../left-sidebar/index.php'; ?>

    <!-- Main Content -->
<div class="flex-1 px-2 py-4 lg:px-6 lg:ml-64 lg:mr-64 overflow-y-auto h-full pb-24" id="main_section">

    <!-- Page Heading -->
    <h2 class="text-xl sm:text-2xl font-bold text-gray-900 mb-4">📸 Create a New Post</h2>

    <!-- Post Form -->
    <form action="upload-post.php" method="POST" enctype="multipart/form-data" class="bg-white p-4 sm:p-6 rounded-lg shadow-md w-full">

        <!-- Text Input with Formatting Options -->
        <label for="post_content" class="text-gray-700 font-medium">📝 Write something...</label>
        <textarea id="post_content" name="post_content" rows="3"
            class="w-full mt-2 p-3 border rounded-lg focus:ring-2 focus:ring-blue-500 resize-none"></textarea>

        <!-- Formatting Buttons -->
        <div class="mt-2 flex flex-wrap gap-2">
            <button type="button" onclick="formatText('bold')"
                class="px-4 py-1 bg-gray-200 rounded-lg hover:bg-gray-300 transition">Bold</button>
            <button type="button" onclick="formatText('highlight')"
                class="px-4 py-1 bg-yellow-200 rounded-lg hover:bg-yellow-300 transition">Highlight</button>
        </div>

        <!-- File Upload -->
        <div class="mt-4">
            <label class="text-gray-700 font-medium">📷 Upload Images/Videos</label>
            <input type="file" name="media_files[]" id="media_files" accept="image/*,video/*" multiple
                class="w-full mt-2 p-2 border rounded-lg">
        </div>

        <!-- Preview Area -->
        <div id="preview" class="mt-4 grid grid-cols-2 sm:grid-cols-3 gap-4"></div>

        <!-- Submit Button -->
        <button type="submit"
            class="mt-4 w-full bg-blue-500 text-white px-6 py-2 rounded-lg shadow-md hover:bg-blue-600 transition duration-300">
            📤 Post
        </button>

    </form>
</div>


    <!-- JavaScript for Text Formatting and File Preview -->
    <script>
        function formatText(command) {
            let textarea = document.getElementById("post_content");
            let start = textarea.selectionStart;
            let end = textarea.selectionEnd;
            let selectedText = textarea.value.substring(start, end);
            if (command === "bold") {
                textarea.setRangeText(`**${selectedText}**`);
            } else if (command === "highlight") {
                textarea.setRangeText(`==${selectedText}==`);
            }
        }

        document.getElementById("media_files").addEventListener("change", function(event) {
            let preview = document.getElementById("preview");
            preview.innerHTML = "";
            Array.from(event.target.files).forEach(file => {
                let fileURL = URL.createObjectURL(file);
                let mediaElement;
                if (file.type.startsWith("image")) {
                    mediaElement = `<img src="${fileURL}" class="w-full max-w-[250px] max-h-[180px] object-cover rounded-lg">`;
                } else if (file.type.startsWith("video")) {
                    mediaElement = `<video src="${fileURL}" class="w-full max-w-[250px] max-h-[180px] rounded-lg" controls></video>`;
                }
                preview.innerHTML += `<div class="border rounded-lg overflow-hidden p-2">${mediaElement}</div>`;
            });
        });
    </script>

    <!-- Right Sidebar -->
     <?php include '../../right-sidebar/index.php'; ?>
    <!-- Bottom Navbar  -->
     <?php include '../../bottom-navbar/index.php'; ?>

</body>
</html>
