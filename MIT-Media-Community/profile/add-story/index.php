<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['student_id'])) {
    header("Location: https://dprdigitalinnovations.com/mit-media-community/login/");
    exit();
}

$upload_success = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    include '../../config.php';

    $student_id = $_SESSION['student_id'];
    $caption = isset($_POST['story_caption']) ? htmlspecialchars($_POST['story_caption']) : '';
    $media_paths = [];

    $upload_dir = "uploads/stories/";
    if (!is_dir($upload_dir)) {
        mkdir($upload_dir, 0777, true);
    }

    if (!empty($_FILES['story_media']['name'][0])) {
        foreach ($_FILES['story_media']['tmp_name'] as $key => $tmp_name) {
            $file_name = basename($_FILES['story_media']['name'][$key]);
            $file_tmp = $_FILES['story_media']['tmp_name'][$key];
            $target_file = $upload_dir . time() . "_" . $file_name;

            if (move_uploaded_file($file_tmp, $target_file)) {
                $media_paths[] = str_replace("../../", "", $target_file);
            }
        }
    }

    if (!empty($media_paths)) {
        $media_json = json_encode($media_paths);
        $stmt = $conn->prepare("INSERT INTO status (student_id, media_path, caption, created_at) VALUES (?, ?, ?, NOW())");
        $stmt->bind_param("sss", $student_id, $media_json, $caption);
        if ($stmt->execute()) {
            $upload_success = true;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en" >
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Story - MIT Media Community</title>

    <!-- Tailwind CSS -->
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>

    <!-- Emoji, Stickers, GIFs -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/emojionearea/3.4.2/emojionearea.min.css">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/emojionearea/3.4.2/emojionearea.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/giphy-api/1.3.2/giphy.min.js"></script>

    <link rel="icon" type="image/x-icon" href="https://dprdigitalinnovations.com/mit-media-community/home/assets/logo.png">
</head>
<body class="bg-gray-100 h-screen flex flex-col items-center p-6">

    <!-- Sidebar -->
    <?php include '../../left-sidebar/index.php'; ?> 

<!-- Full Page Grid Layout -->
<div class="grid grid-cols-1 lg:grid-cols-[250px_1fr_250px] w-full max-w-7xl mx-auto lg:gap-4 pb-10">

    <!-- Left Sidebar (hidden on mobile) -->
    <aside class="hidden lg:block px-4">
        <!-- Sidebar content like Home, Friends, etc. -->
    </aside>

    <!-- Main Content -->
    <main class="w-full bg-white p-0 sm:p-0 lg:p-10 rounded-none lg:rounded-xl shadow-none lg:shadow-xl">
        <div class="w-full px-0 sm:px-0 lg:px-6">
            <h2 class="text-xl font-semibold text-gray-700 mb-4 flex items-center px-4 pt-4 lg:px-0">
                📖 Create a Story
            </h2>

            <?php if ($upload_success): ?>
                <script>
                    alert("✅ Story uploaded successfully!");
                    window.location.href = "../index.php";
                </script>
            <?php endif; ?>

            <form action="" method="POST" enctype="multipart/form-data" class="w-full px-4 sm:px-4 lg:px-0">
                <!-- Caption Input -->
                <textarea name="story_caption" id="story_caption" placeholder="What's on your mind? 😊" 
                    class="w-full p-3 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 h-24"></textarea>

                <!-- Action Buttons -->
                <div class="flex flex-wrap gap-3 mt-3">
                    <button type="button" class="bg-green-500 hover:bg-green-600 text-white px-3 py-2 rounded-lg shadow-md transition duration-300" onclick="openGifSearch()">🎥 Add GIF</button>
                    <button type="button" class="bg-yellow-500 hover:bg-yellow-600 text-white px-3 py-2 rounded-lg shadow-md transition duration-300" onclick="openStickers()">🖼️ Stickers</button>
                    <button type="button" class="bg-purple-500 hover:bg-purple-600 text-white px-3 py-2 rounded-lg shadow-md transition duration-300" onclick="stylishText()">🖊️ Stylish Text</button>
                </div>

                <!-- File Upload -->
                <label class="block mt-4 text-sm text-gray-600 font-medium">Upload Images/Videos:</label>
                <input type="file" name="story_media[]" id="story_media" accept="image/*, video/*" multiple required
                    class="w-full border p-3 rounded-lg mt-1 cursor-pointer focus:ring-2 focus:ring-blue-500"
                    onchange="previewMedia()">

                <!-- Media Preview -->
                <div id="media_preview" class="mt-4 grid grid-cols-2 sm:grid-cols-3 gap-3"></div>

                <!-- Submit Button -->
                <button type="submit" 
                    class="mt-4 w-full bg-blue-500 text-white font-semibold py-3 rounded-lg shadow-md hover:bg-blue-400 mb-4">
                    🚀 Upload Story
                </button>
            </form>
        </div>

        <!-- Modal (GIF) -->
        <div id="gif_modal" class="hidden fixed inset-0 bg-gray-900 bg-opacity-75 flex justify-center items-center z-50 px-4">
            <div class="bg-white p-6 rounded-lg max-w-lg w-full">
                <h2 class="text-lg font-bold mb-3">Select a GIF</h2>
                <input type="text" id="gif_search" class="w-full p-2 border rounded-lg" placeholder="Search GIFs...">
                <div id="gif_results" class="grid grid-cols-3 gap-2 mt-3 max-h-64 overflow-y-auto"></div>
                <button class="mt-3 w-full bg-red-500 text-white py-2 rounded-lg" onclick="closeGifSearch()">Close</button>
            </div>
        </div>
    </main>

    <!-- Right Sidebar (hidden on mobile) -->
    <aside class="hidden lg:block px-4">
        <!-- Profile, settings, alerts, etc. -->
    </aside>
</div>

    <script>
        $(document).ready(function () {
            $("#story_caption").emojioneArea({
                pickerPosition: "bottom",
                tonesStyle: "bullet"
            });
        });

        function previewMedia() {
            let previewContainer = document.getElementById('media_preview');
            previewContainer.innerHTML = '';

            let files = document.getElementById('story_media').files;
            if (files.length > 0) {
                for (let i = 0; i < files.length; i++) {
                    let file = files[i];
                    let reader = new FileReader();

                    reader.onload = function (e) {
                        let mediaElement;
                        if (file.type.startsWith('image')) {
                            mediaElement = `<img src="${e.target.result}" class="w-full h-30 object-cover rounded-lg shadow-md border">`;
                        } else if (file.type.startsWith('video')) {
                            mediaElement = `<video src="${e.target.result}" class="w-full h-30 rounded-lg shadow-md border" controls></video>`;
                        }

                        let previewDiv = document.createElement('div');
                        previewDiv.className = 'relative';
                        previewDiv.innerHTML = `
                            ${mediaElement}
                            <button onclick="removeMedia(${i})" class="absolute top-0 right-0 bg-red-500 text-white p-1 rounded-full shadow-md">✖</button>
                        `;
                        previewContainer.appendChild(previewDiv);
                    };
                    reader.readAsDataURL(file);
                }
            }
        }

        function removeMedia(index) {
            let fileInput = document.getElementById('story_media');
            let dataTransfer = new DataTransfer();
            let files = fileInput.files;

            for (let i = 0; i < files.length; i++) {
                if (i !== index) {
                    dataTransfer.items.add(files[i]);
                }
            }

            fileInput.files = dataTransfer.files;
            previewMedia();
        }

        function openGifSearch() {
            alert("GIF feature coming soon!");
        }

        function closeGifSearch() {}

        function stylishText() {
            alert("Stylish Text feature coming soon!");
        }

        function openStickers() {
            alert("Sticker feature coming soon!");
        }
    </script>

    <!-- Right Sidebar -->
    <?php include '../../right-sidebar/index.php'; ?>
       <!-- Bottom Navbar  -->
     <?php include '../../bottom-navbar/index.php'; ?>
</body>
</html>
