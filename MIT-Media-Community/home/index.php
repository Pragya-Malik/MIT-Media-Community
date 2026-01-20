<?php
session_start();
if (!isset($_SESSION['student_id'])) {
     header("Location: https://dprdigitalinnovations.com/mit-media-community/login/");
    exit();
}
$current_user = $_SESSION['student_id'];
?>



<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home - MIT Media Community</title>
    <link rel="icon" type="image/x-icon" href="assets/logo.png">
    <meta property="og:title" content="MIT Media Community">
    <meta property="og:type" content="website">
    <meta property="og:image" content="https://dprdigitalinnovations.com/mit-media-community/home/assets/logo.png">
    <meta property="og:image:width" content="1920">
    <meta property="og:image:height" content="1230">
    <meta property="og:url" content="https://dprdigitalinnovations.com/mit-media-community/home/index.php">
    <meta name="description" content="MIT Media Community is a collaborative platform for students and faculty to connect, share knowledge, and engage in academic discussions.">
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
   
</head>
<style>

#commentPopup, #likePopup, #storyModal {
    background: rgba(0, 0, 0, 0.5); 
    z-index: 9999; 
}

  .no-scrollbar::-webkit-scrollbar {
    display: none;
  }
  .no-scrollbar {
    -ms-overflow-style: none;  /* IE and Edge */
    scrollbar-width: none;     /* Firefox */
  }


</style>
<body class="bg-gray-100 h-screen flex">    
    <!-- Left Sidebar  -->
        <?php include '../left-sidebar/index.php'; ?>


    <!-- Main Content (Scrollable) -->
    <div class="flex-1 p-2 lg:p-6 mr-0 lg:mr-64 ml-0 lg:ml-64 overflow-y-auto h-full pb-24" id="main_section">




<?php
include '../config.php';

$statusMediaBase = "https://dprdigitalinnovations.com/mit-media-community/profile/add-story/";
$profilePicBase = "https://dprdigitalinnovations.com/mit-media-community/sign-up/";

// Replace this with actual logged-in student ID from session or auth
$loggedInStudentId = $_SESSION['student_id'] ?? null; 

$groupedStories = [];

// Get logged-in user's friends list
$friends = [];
if ($loggedInStudentId) {
    $friendResult = mysqli_query($conn, "SELECT friends FROM users WHERE student_id = '$loggedInStudentId'");
    if ($row = mysqli_fetch_assoc($friendResult)) {
        $friends = json_decode($row['friends'], true) ?? [];
    }
}

// Include self in story visibility
$friends[] = $loggedInStudentId;

$placeholders = implode(',', array_map(fn($id) => "'" . mysqli_real_escape_string($conn, $id) . "'", $friends));

// Cleanup expired statuses (older than 24 hours)
$deleteQuery = "
    DELETE FROM status 
    WHERE created_at IS NOT NULL 
    AND created_at < (NOW() - INTERVAL 24 HOUR)
";
mysqli_query($conn, $deleteQuery);

$result = mysqli_query($conn, "
    SELECT s.media_path, s.caption, s.created_at, u.profile_pic, u.full_name, u.student_id
    FROM status s
    JOIN users u ON s.student_id = u.student_id
    WHERE s.student_id IN ($placeholders) 
      AND TIMESTAMPDIFF(HOUR, s.created_at, NOW()) <= 24
    ORDER BY s.created_at DESC
");

while ($row = mysqli_fetch_assoc($result)) {
    $media_paths = json_decode($row['media_path'], true);

    foreach ($media_paths as $path) {
        $media_url = $statusMediaBase . ltrim($path, '/');
        $media_type = pathinfo($media_url, PATHINFO_EXTENSION);
        $type = in_array($media_type, ['mp4', 'webm']) ? 'video' : 'image';

        $student_id = $row['student_id'];

        if (!isset($groupedStories[$student_id])) {
            $groupedStories[$student_id] = [
                "name" => $row['full_name'],
                "img" => $profilePicBase . ltrim($row['profile_pic'], '/'),
                "student_id" => $student_id,
                "stories" => []
            ];
        }

        $groupedStories[$student_id]["stories"][] = [
            "src" => $media_url,
            "type" => $type,
            "content" => $row['caption'],
            "created_at" => $row['created_at']
        ];
    }
}

// Move logged-in user's story to the front if it exists
$finalStories = [];

if (isset($groupedStories[$loggedInStudentId])) {
    // Add your own story first
    $finalStories[] = $groupedStories[$loggedInStudentId];
    unset($groupedStories[$loggedInStudentId]);
}

// Then add the rest
$finalStories = array_merge($finalStories, array_values($groupedStories));
?>

<h2 class="text-2xl font-bold bg-blue-500 text-white px-2 py-2 rounded-lg">MIT Media Community</h2>

<!-- Story Circles -->
<div class="flex space-x-4 overflow-x-auto py-4 px-2 no-scrollbar">
    <div class="flex flex-col items-center">
        <a href="https://dprdigitalinnovations.com/mit-media-community/profile/add-story/">
            <div class="w-16 h-16 bg-green-500 rounded-full flex items-center justify-center text-white text-xl font-bold">+</div>
           <span class="block text-sm text-gray-600 text-center">Your Story</span>
        </a>
    </div>

    <?php foreach ($finalStories as $index => $user): ?>
        <div class="flex flex-col items-center story-item cursor-pointer" data-index="<?= $index ?>">
            <img src="<?= $user["img"] ?>" class="w-16 h-16 rounded-full border-2 border-red-500 object-cover" alt="Story">
            <span class="text-sm text-gray-600 truncate w-20 text-center"><?= $user["name"] ?></span>
            <span class="text-xs text-gray-400">
                <?= count($user['stories']) ?> <?= count($user['stories']) > 1 ? 'Stories' : 'Story' ?>
            </span>
        </div>
    <?php endforeach; ?>
</div>

<!-- Modal -->
<div id="storyModal" class="fixed inset-0 bg-black bg-opacity-75 z-50 flex items-center justify-center hidden">
    <div class="bg-white p-4 rounded-lg max-w-md w-full sm:max-w-lg relative">
        <button onclick="closeModal()" class="absolute top-2 right-2 text-gray-700 hover:text-black text-2xl">&times;</button>

        <!-- Header with Profile Pic and Name -->
        <div class="flex items-center space-x-2 mb-2">
            <a id="storyProfileLink" href="#" target="_blank" class="flex items-center space-x-2 hover:underline">
                <img id="storyUserImg" src="" class="w-10 h-10 rounded-full object-cover" alt="User">
                <span id="storyUserName" class="font-semibold text-gray-800"></span>
            </a>
            <p id="storyViews" class="text-xs text-gray-500 mt-1"></p>
        </div>

        <div id="storyContent" class="w-full h-[400px] flex items-center justify-center rounded bg-black relative"></div>
        <p id="storyText" class="mt-2 text-sm text-center text-gray-800 whitespace-pre-line"></p>

        <div class="flex justify-between mt-4">
            <button onclick="prevStory()" class="px-4 py-1 bg-gray-200 rounded hover:bg-gray-300 text-sm">Previous</button>
            <button onclick="nextStory()" class="px-4 py-1 bg-gray-200 rounded hover:bg-gray-300 text-sm">Next</button>
        </div>
    </div>
</div>


<script>
let groupedStories = <?= json_encode($finalStories) ?>;
let currentUserIndex = 0;
let currentStoryIndex = 0;
const loggedInUserId = <?= json_encode($loggedInStudentId) ?>;

document.querySelectorAll('.story-item').forEach(item => {
    item.addEventListener('click', function () {
        currentUserIndex = parseInt(this.getAttribute('data-index'));
        currentStoryIndex = 0;
        openModal();
    });
});

function openModal() {
    document.getElementById('storyModal').classList.remove('hidden');
    updateStoryContent();
}

function closeModal() {
    document.getElementById('storyModal').classList.add('hidden');
}

function updateStoryContent() {
    const user = groupedStories[currentUserIndex];
    const story = user.stories[currentStoryIndex];

    document.getElementById('storyUserImg').src = user.img;
    document.getElementById('storyUserName').textContent = user.name;
    document.getElementById('storyProfileLink').href = `https://dprdigitalinnovations.com/mit-media-community/home/user-profile/?student_id=${user.student_id}`;

    const time = new Date(story.created_at).toLocaleTimeString([], { hour: '2-digit', minute: '2-digit', hour12: true });
    document.getElementById('storyViews').textContent = `${time}`;

    const contentDiv = document.getElementById('storyContent');
    const storyText = document.getElementById('storyText');
    contentDiv.innerHTML = '';

    let mediaElement;
    if (story.type === 'image') {
        mediaElement = document.createElement('img');
        mediaElement.src = story.src;
        mediaElement.className = 'max-w-full max-h-[400px] w-auto h-auto rounded object-contain';
    } else {
        mediaElement = document.createElement('video');
        mediaElement.src = story.src;
        mediaElement.controls = true;
        mediaElement.autoplay = true;
        mediaElement.className = 'max-w-full max-h-[400px] w-auto h-auto rounded object-contain';
    }

    contentDiv.appendChild(mediaElement);

    // Add delete icon if it's the logged-in user's story
    if (user.student_id === loggedInUserId) {
        const deleteBtn = document.createElement('button');
        deleteBtn.innerHTML = '🗑️';
        deleteBtn.title = 'Delete Story';
        deleteBtn.className = 'absolute top-2 right-2 text-white bg-red-600 rounded-full w-8 h-8 flex items-center justify-center';
        deleteBtn.onclick = () => deleteStory(story.src);
        contentDiv.appendChild(deleteBtn);
    }

    storyText.innerHTML = (story.content || '');
}

function nextStory() {
    const user = groupedStories[currentUserIndex];
    if (currentStoryIndex < user.stories.length - 1) {
        currentStoryIndex++;
        updateStoryContent();
    } else if (currentUserIndex < groupedStories.length - 1) {
        currentUserIndex++;
        currentStoryIndex = 0;
        updateStoryContent();
    } else {
        closeModal();
    }
}

function prevStory() {
    if (currentStoryIndex > 0) {
        currentStoryIndex--;
        updateStoryContent();
    } else if (currentUserIndex > 0) {
        currentUserIndex--;
        currentStoryIndex = groupedStories[currentUserIndex].stories.length - 1;
        updateStoryContent();
    }
}

function deleteStory(mediaUrl) {
    if (!confirm('Are you sure you want to delete this story?')) return;

    fetch('delete_story.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ mediaUrl })
    })
    .then(res => res.json())
    .then(data => {
        alert(data.message);
        if (data.success) window.location.reload();
    })
    .catch(err => {
        console.error(err);
        alert('Error deleting story');
    });
}


// Polling for new stories
setInterval(() => {
    fetch('check_new_statuses.php')
        .then(res => res.json())
        .then(data => {
            if (data.new_status) {
                window.location.reload();
            }
        });
}, 5000);
</script>





        
       
<?php
include '../config.php';
session_start();

$current_user = $_SESSION['student_id'] ?? null;
if (!$current_user) {
    die("Unauthorized access.");
}

// Get current user info for sharing section
$user_query = mysqli_query($conn, "SELECT full_name, profile_pic FROM users WHERE student_id = '$current_user'");
$user_data = mysqli_fetch_assoc($user_query);

// Fetch all posts
$query = "SELECT 
            p.id AS post_id, p.media_url, p.media_type, p.post_content, p.created_at,
            u.student_id, u.full_name, u.profile_pic, u.bio
          FROM posts p 
          JOIN users u ON p.student_id = u.student_id 
          ORDER BY p.created_at DESC";

$result = mysqli_query($conn, $query);
?>

<!-- ✅ Post Sharing Section (Shows only once) -->
<section id="post-share" class="mb-6 bg-white p-4 shadow-md rounded-lg">
    <a href="https://dprdigitalinnovations.com/mit-media-community/profile/new-post/" class="cursor-context-menu">
        <div class="flex items-center space-x-3">
            <img src="https://dprdigitalinnovations.com/mit-media-community/sign-up/<?= htmlspecialchars($user_data['profile_pic']) ?>" class="w-12 h-12 rounded-full" alt="User Profile">
            <input type="text" placeholder="Start a post" class="w-full p-2 border rounded-full focus:ring focus:ring-blue-300" readonly>
        </div>
        <div class="flex justify-around mt-3">
           <button class="flex items-center space-x-2 text-sm sm:text-base text-blue-600 cursor-pointer">
                <span>📷</span>
                <span>Media</span>
            </button>

            <button class="flex items-center space-x-2 text-sm sm:text-base text-blue-600 cursor-pointer">
                <span>❓</span>
                <span>Ask Something</span>
            </button>
            <button class="flex items-center space-x-2 text-sm sm:text-base text-blue-600 cursor-pointer">
                <span>📝</span>
                <span>Write Article</span>
            </button>
        </div>
    </a>
</section>
<hr><hr><hr>

<?php while ($row = mysqli_fetch_assoc($result)):
    $post_id = $row['post_id'];
    $formatted_date = date("j M Y", strtotime($row['created_at']));

    // Check if current user liked the post
    $liked_query = mysqli_query($conn, "SELECT * FROM likes WHERE post_id = $post_id AND student_id = '$current_user'");
    $liked = mysqli_num_rows($liked_query) > 0;

    // Get like count
    $like_count_query = mysqli_query($conn, "SELECT COUNT(*) AS count FROM likes WHERE post_id = $post_id");
    $like_count = mysqli_fetch_assoc($like_count_query)['count'];
?>

<!-- ✅ Post Section -->
<section class="bg-white p-4 mb-4 shadow-md rounded-lg">
    <div class="flex items-center space-x-3 mb-2">
        <a href="user-profile/index.php?student_id=<?= urlencode($row['student_id']) ?>" class="flex items-center space-x-3">
            <img src="https://dprdigitalinnovations.com/mit-media-community/sign-up/<?= htmlspecialchars($row['profile_pic']) ?>" alt="Profile" class="w-12 h-12 rounded-full object-cover">
            <div>
                <h3 class="font-semibold hover:underline"><?= htmlspecialchars($row['full_name']) ?></h3>
                <p class="text-sm text-gray-500"><?= htmlspecialchars($row['bio']) ?></p>
                <p class="text-sm text-gray-400"><?= $formatted_date ?></p>
            </div>
        </a>
    </div>

    <?php if (!empty($row['post_content'])): ?>
        <p class="mb-2 text-gray-700"><?= nl2br(htmlspecialchars($row['post_content'])) ?></p>
    <?php endif; ?>

    <?php if (!empty($row['media_url'])): ?>
        <?php
            $media_type = $row['media_type'] ?? 'image';
            $media_url = "https://dprdigitalinnovations.com/mit-media-community/profile/new-post/" . htmlspecialchars($row['media_url']);
        ?>
        
        <?php if ($media_type === 'image'): ?>
            <img src="<?= $media_url ?>" 
                alt="Post Media" 
                class="max-h-[500px] mx-auto max-w-full rounded-lg mt-2">
        
        <?php elseif ($media_type === 'video'): ?>
            <video controls 
                class="w-full max-h-[500px] rounded-lg mt-2 mx-auto">
                <source src="<?= $media_url ?>" type="video/mp4">
                Your browser does not support the video tag.
            </video>
        <?php endif; ?>
    <?php endif; ?>

    <div class="flex justify-around items-center text-gray-600 space-x-4 mt-5">
        <div class='flex items-center space-x-2 text-sm'>
            <button 
                class="like-btn transform transition duration-200 cursor:pointer hover:scale-125 <?= $liked ? 'text-red-500' : 'text-gray-500' ?>" 
                data-post-id="<?= $post_id ?>" 
                data-liked="<?= $liked ? '1' : '0' ?>">
                <?= $liked ? "❤️" : "🤍" ?>
            </button>
            <span 
                class="like-count hover:text-red-500 cursor-pointer" 
                onclick="openLikePopup(<?= $post_id ?>)" 
                id="like-count-<?= $post_id ?>">
                <?= $like_count ?>
            </span>
        </div>

        <!-- Camment Button -->
        <span>
            <button onclick="openCommentPopup(event)" data-post-id="<?= $post_id ?>">
                Comment (<span id="comment-count-<?= $post_id ?>">
                    <?php
                    // Initial comment count
                    $commentCountQuery = $conn->prepare("SELECT COUNT(*) as count FROM comments WHERE post_id = ?");
                    $commentCountQuery->bind_param("s", $post_id);
                    $commentCountQuery->execute();
                    $commentCountResult = $commentCountQuery->get_result()->fetch_assoc();
                    echo $commentCountResult['count'];
                    ?>
                </span>)
            </button>
        </span>



        <span>✈ Send</span>
    </div>

    
</section>
<?php endwhile; ?>

<!-- ✅ Like Popup -->

 <div id="likePopup" class="hidden fixed top-0 left-0 w-full h-full flex items-center justify-center z-[9999] px-4 lg:left-[250px] lg:w-[calc(100%-500px)]">
    <div class="bg-white w-full lg:w-1/2 p-6 rounded-lg shadow-lg relative h-[80vh] lg:h-auto flex flex-col">
        <h3 class="font-semibold text-gray-800 mb-2">Liked by</h3>
        <button onclick="closeLikePopup()" class="absolute top-2 right-3 text-gray-600 text-xl">✖</button>

        <!-- Scrollable Like List -->
    <div id="likeList" class="overflow-y-auto mt-2 space-y-4 flex-1 max-h-[65vh] lg:max-h-64"></div>
    </div>
</div>



<!-- ✅ JavaScript for Like Functionality (AJAX) -->
<script>
document.querySelectorAll('.like-btn').forEach(button => {
    button.addEventListener('click', function () {
        const postId = this.dataset.postId;

        fetch('actions/like-post.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
            body: `post_id=${postId}`
        })
        .then(res => res.json())
        .then(data => {
            if (data.status === 'success') {
                // Update button emoji and style
                this.innerText = data.liked ? '❤️' : '🤍';
                this.classList.toggle('text-red-500', data.liked);
                this.classList.toggle('text-gray-500', !data.liked);
                this.dataset.liked = data.liked ? '1' : '0';

                // Update like count
                const likeCountSpan = document.getElementById(`like-count-${postId}`);
                if (likeCountSpan) {
                    likeCountSpan.innerText = data.total_likes;
                }
            } else {
                alert('Failed to update like');
            }
        })
        .catch(err => {
            console.error('Error:', err);
            alert('Something went wrong');
        });
    });
});

function openLikePopup(postId) {
    document.getElementById("likePopup").classList.remove("hidden");

    fetch(`actions/get-likes.php?post_id=${postId}`)
        .then(res => res.json())
        .then(data => {
            const likeList = document.getElementById("likeList");
            likeList.innerHTML = "";

            if (data.length === 0) {
                likeList.innerHTML = "<p class='text-center text-gray-500'>No likes yet.</p>";
                return;
            }

           data.forEach(user => {
        likeList.innerHTML += `
            <a href="https://dprdigitalinnovations.com/mit-media-community/home/user-profile/index.php?student_id=${user.student_id}" class="flex items-center space-x-3 p-2 border-b hover:bg-gray-100">
                <img src="https://dprdigitalinnovations.com/mit-media-community/sign-up/${user.profile_pic}" class="w-10 h-10 rounded-full" alt="Profile">
                <p class="font-semibold text-gray-700">${user.full_name}</p>
            </a>
        `;
    });

        })
        .catch(error => {
            console.error("Error fetching likes:", error);
            document.getElementById("likeList").innerHTML = "<p class='text-red-500'>Failed to load likes.</p>";
        });
}

function closeLikePopup() {
    document.getElementById("likePopup").classList.add("hidden");
}
</script>



        
        <!-- Teachers Section -->
        <section id="teachers">
            <h2 class="text-xl font-semibold mb-4"></h2>
            <div class="bg-white p-4 shadow-md rounded-lg">
                <p class="text-gray-600 text-center">No More Posts</p>
            </div>
        </section>

<!-- External API -->

<!-- 📦 Random Post Section -->
<div id="random-posts" class="mt-10 px-4 max-w-3xl mx-auto">
  <h2 class="text-2xl font-bold mb-6 text-center text-gray-800">✨ Explore More</h2>
  <div id="content-feed" class="space-y-6"></div>

  <!-- 🔄 Loader Spinner -->
  <div id="loader" class="hidden text-center my-6">
    <svg class="animate-spin h-8 w-8 text-blue-600 mx-auto" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
      <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
      <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8H4z"></path>
    </svg>
    <p class="text-sm text-gray-600 mt-2">Loading awesome content...</p>
  </div>

  <!-- 🔘 Load More Button -->
  <div class="text-center my-6">
    <button id="loadMore" class="bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2 px-6 rounded transition">
      Load More
    </button>
  </div>
</div>

<script>
// 📦 Facts API
const factsAPI = 'https://api.api-ninjas.com/v1/facts?limit=1';  // You can change or use other API for facts
const headers = {
  'X-Api-Key': 'YOUR_API_KEY'  // Replace this with your API Key if necessary
};

// 🔄 Fetch quote, meme, or fact
async function fetchRandomPost() {
  const type = ["quote", "meme", "fact"][Math.floor(Math.random() * 3)];

  if (type === "quote") {
    const res = await fetch("https://api.quotable.io/random");
    const data = await res.json();
    return `
      <div class="p-4 border-l-4 border-indigo-500 bg-gray-50 rounded shadow">
        <p class="italic text-gray-700">"${data.content}"</p>
        <p class="text-right font-semibold mt-1 text-gray-600">- ${data.author}</p>
      </div>
    `;
  }

  if (type === "meme") {
    const res = await fetch("https://meme-api.com/gimme/programmingmemes");
    const data = await res.json();
    return `
      <div class="p-4 border rounded bg-white shadow">
        <img src="${data.url}" alt="Meme" class="w-full max-h-72 object-cover rounded mb-2" />
        <h3 class="font-semibold text-gray-700 text-center">${data.title}</h3>
      </div>
    `;
  }

  if (type === "fact") {
    const fact = await fetchFactFromAPI();
    return `
      <div class="p-4 bg-blue-50 rounded border border-blue-300 shadow">
        <h3 class="font-bold text-blue-800 mb-2">💡 Did You Know?</h3>
        <p class="text-gray-700">${fact}</p>
      </div>
    `;
  }
}

// ⚡ Fetch facts from API
async function fetchFactFromAPI() {
  const response = await fetch(factsAPI, { headers });
  const data = await response.json();
  return data[0]?.fact || "No fact found at the moment.";
}

// ⚡ Load multiple posts
async function loadRandomPosts(count = 4) {
  if (window.loadingPosts) return;
  window.loadingPosts = true;
  document.getElementById("loader").classList.remove("hidden");

  for (let i = 0; i < count; i++) {
    try {
      const postHTML = await fetchRandomPost();
      document.getElementById("content-feed").insertAdjacentHTML("beforeend", postHTML);
    } catch (err) {
      console.error("❌ Error loading post:", err);
    }
  }

  document.getElementById("loader").classList.add("hidden");
  window.loadingPosts = false;
}

// 🔘 Button click for loading more posts
document.getElementById("loadMore").addEventListener("click", () => {
  loadRandomPosts(4);
});

// 🚀 Initial load
loadRandomPosts(4);
</script>





</div>

    

<!-- Comment Popup -->
<div id="commentPopup" class="hidden fixed inset-0 lg:left-[250px] lg:w-[calc(100%-500px)] flex items-center justify-center bg-black bg-opacity-50 z-[9999] px-4">
    <div class="bg-white w-full sm:w-1/2 p-4 lg:p-6 rounded-lg shadow-lg relative max-h-[85vh] flex flex-col">
        <h3 class="font-semibold text-gray-800 mb-2">Comments</h3>
        <button onclick="closeCommentPopup()" class="absolute top-2 right-3 text-gray-600 text-xl hover:text-blue-500">✖</button>

        <!-- Comment List -->
        <div id="commentList" class="space-y-4 overflow-y-auto mb-4 flex-1 min-h-[50px]"></div>

        <!-- Input Form -->
        <form id="commentForm" class="flex space-x-2 pt-2 border-t">
            <input type="hidden" id="postIdInput" name="post_id">
            <input type="text" name="comment" id="commentInput" class="w-full p-2 border rounded-md" placeholder="Write a comment..." required>
            <button type="submit" class="bg-blue-500 text-white px-4 py-2 rounded-md">Post</button>
        </form>
    </div>
</div>

<script>
let currentPostId = null;

function openCommentPopup(event) {
    currentPostId = event.target.dataset.postId;
    document.getElementById("postIdInput").value = currentPostId;

    document.getElementById("commentPopup").classList.remove("hidden");
    document.getElementById("commentPopup").classList.add("flex");

    loadComments(currentPostId);
    updateCommentCount(currentPostId, `comment-count-${currentPostId}`);
}

function closeCommentPopup() {
    document.getElementById("commentPopup").classList.add("hidden");
    document.getElementById("commentPopup").classList.remove("flex");
    currentPostId = null;
}

// Load comments via AJAX
function loadComments(postId) {
    fetch(`actions/fetch-comments.php?post_id=${postId}`)
        .then(res => res.json())
        .then(data => {
            const list = document.getElementById("commentList");
            list.innerHTML = "";

            if (data.status === "success" && data.comments.length > 0) {
                data.comments.forEach(c => {
                    const commentEl = document.createElement("div");
                    commentEl.className = "flex items-start space-x-3";

                    commentEl.innerHTML = `
                        <img src="https://dprdigitalinnovations.com/mit-media-community/sign-up/${c.profile_pic}" class="w-8 h-8 rounded-full object-cover" alt="${c.full_name}">
                        <div>
                            <p class="text-sm font-semibold text-gray-800">${c.full_name}</p>
                            <p class="text-sm text-gray-700">${c.comment_text}</p>
                            <p class="text-xs text-gray-400">${formatTime(c.created_at)}</p>
                        </div>
                    `;
                    list.appendChild(commentEl);
                });
            } else {
                list.innerHTML = "<p class='text-sm text-gray-500'>No comments yet.</p>";
            }
        })
        .catch(err => {
            console.error("Error loading comments:", err);
        });
}

// Format timestamp
function formatTime(timestamp) {
    const d = new Date(timestamp);
    return d.toLocaleString();
}

// Handle comment form submission
document.getElementById("commentForm").addEventListener("submit", function (e) {
    e.preventDefault();

    const form = e.target;
    const formData = new FormData(form);

    fetch("actions/post-comment.php", {
        method: "POST",
        body: formData
    })
    .then(res => res.json())
    .then(data => {
        if (data.status === "success") {
            document.getElementById("commentInput").value = "";
            loadComments(currentPostId); // Refresh comment list

            // ✅ Update comment count
            updateCommentCount(currentPostId, `comment-count-${currentPostId}`);
        } else {
            alert("Error posting comment: " + (data.message || "Unknown error"));
        }
    })
    .catch(error => {
        console.error("Error:", error);
        alert("Something went wrong.");
    });
});

// ✅ Function to update the comment count
function updateCommentCount(postId, elementId) {
    fetch(`actions/get-comment-count.php?post_id=${postId}`)
        .then(res => res.json())
        .then(data => {
            if (data.status === "success") {
                document.getElementById(elementId).innerText = data.count;
            } else {
                console.error("Error fetching comment count:", data.message);
            }
        })
        .catch(err => {
            console.error("Fetch error:", err);
        });
}
</script>




    
    <!-- Right Sidebar  -->
     <?php include '../right-sidebar/index.php'; ?>

    <!-- Bottom Navbar  -->
     <?php include '../bottom-navbar/index.php'; ?>
    
</body>
</html>
