<?php
session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Check if the user is logged ing

if (!isset($_SESSION['student_id'])) {
    header("Location: https://dprdigitalinnovations.com/mit-media-community/login/");
    exit();
}


// Database connection
include '../config.php';

$student_id = $_SESSION['student_id'];
$query = "SELECT * FROM users WHERE student_id = '$student_id' AND status = 'approved'";
$data = mysqli_query($conn, $query);
$user = mysqli_fetch_assoc($data);

if (!$user) {
    echo "User not found!";
    exit();
}

$profile_pic = htmlspecialchars($user['profile_pic'], ENT_QUOTES, 'UTF-8');
$cover_photo = htmlspecialchars($user['cover_photo'], ENT_QUOTES, 'UTF-8');
$full_name = htmlspecialchars($user['full_name'], ENT_QUOTES, 'UTF-8');
$course = htmlspecialchars($user['course'], ENT_QUOTES, 'UTF-8');
$year = htmlspecialchars($user['year'], ENT_QUOTES, 'UTF-8');
$bio = htmlspecialchars($user['bio'], ENT_QUOTES, 'UTF-8');
$portfolio = htmlspecialchars($user['portfolio'], ENT_QUOTES, 'UTF-8');
$created_at = htmlspecialchars($user['created_at'], ENT_QUOTES, 'UTF-8');

// Count friends where status is 'accepted'
$friend_query = "
    SELECT COUNT(*) as total_friends 
    FROM friends 
    WHERE 
        (sender_id = '$student_id' OR receiver_id = '$student_id') 
        AND status = 'accepted'
";

$friends = json_decode($user['friends'], true);
$friends_count = is_array($friends) ? count($friends) : 0;


?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Profile - MIT Media Community</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <link rel="icon" type="image/x-icon" href="https://dprdigitalinnovations.com/mit-media-community/home/assets/logo.png">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" integrity="sha512-Evv84Mr4kqVGRNSgIGL/F/aIDqQb7xQ2vcrdIwxfjThSH8CSR7PBEakCr51Ck+w+/U6swU2Im1vVX0SVk9ABhg==" crossorigin="anonymous" referrerpolicy="no-referrer" />
</head>
<style>

#commentPopup, #likePopup{
    background: rgba(0, 0, 0, 0.5); 
    z-index: 9999; 
}

</style>

<body class="bg-gray-100 h-screen flex">
    
    <!-- Sidebar -->
    <?php include '../left-sidebar/index.php'; ?> 

    <!-- Profile Section -->
    <div class="flex-1 p-2 lg:p-6 mr-0 lg:mr-64 ml-0 lg:ml-64 overflow-y-auto h-full" id="main_section">

    <div class="relative h-35 sm:h-60 md:h-60 bg-blue-500">
        <!-- Cover Photo -->
        <img src="https://dprdigitalinnovations.com/mit-media-community/sign-up/<?php echo $cover_photo; ?>" 
            class="w-full h-full ">

        <!-- Username and Three-Dot Menu -->
        <div class="absolute top-2 left-4 flex items-center">
            <span class="font-semibold text-white text-base sm:text-lg">@<?php echo $student_id; ?></span>
        </div>
        <div class="absolute top-2 right-4">
            <button class="text-white text-xl sm:text-2xl">⋮</button>
        </div>

        <!-- Profile Picture -->
        <img src="https://dprdigitalinnovations.com/mit-media-community/sign-up/<?php echo $profile_pic; ?>" 
            alt="Profile Picture" 
            class="absolute bottom-[-40px] left-4 w-20 h-20 sm:w-20 sm:h-20 rounded-full border-4 border-white shadow-md object-cover">
    </div>

        <!-- Profile Details -->
        <div class="p-4 mt-10">
            <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
                <div class="max-w-[80%]">
                    <h2 class="text-2xl font-bold text-gray-900"><?php echo $full_name; ?></h2>
                    <p class="text-gray-500 text-sm">@<?php echo $student_id; ?></p>

                    <div class="flex items-center space-x-2 mt-2">
                        <span class="text-gray-600">📅 Joined:</span>
                        <span class="font-semibold text-gray-800"><?php echo $created_at; ?></span>
                    </div>
                    
                    <div class="flex items-center space-x-2 mt-2">
                    <a href="https://dprdigitalinnovations.com/mit-media-community/profile/friends/">
                        <span class="text-gray-600">👥 Friends:</span>
                        <span class="font-semibold text-gray-800"><?php echo $friends_count; ?></span>
                    </a>
                    </div>

                    <div class="flex items-center space-x-2 mt-2">
                        <span class="text-gray-600">🎓 Course & Year:</span>
                        <span class="font-semibold text-gray-800"><?php echo $course . " - " . $year; ?></span>
                    </div>

                    <div class="flex items-center space-x-2 mt-2">
                        <span class="text-gray-600">🌐 Portfolio:</span>
                        <a href="<?php echo $portfolio; ?>" target="_blank" class="text-blue-500 hover:underline">View Portfolio</a>
                    </div>

                    <div class="mt-3 bg-gray-100 p-3 rounded-lg shadow flex items-center">
                        <span class="text-gray-700 font-medium mr-1 w-[60px]">📝 Bio:</span>
                        <span><?php echo $bio ?: 'No bio added'; ?></span>
                    </div>
                </div>

                 <!-- Action Buttons -->
            <div class="flex flex-col space-y-2 w-full sm:w-auto">
                <a href="add-story" class="bg-purple-500 text-white px-4 py-1 rounded-lg text-center hover:bg-purple-600">Add Story</a>

                <form action="update-profile" method="POST">
                    <input type="hidden" name="update_profile" value="<?php echo $row['student_id']; ?>">
                    <button class="bg-blue-500 text-white px-4 py-1 rounded-lg hover:bg-blue-600 w-full sm:w-auto">Edit Profile</button>
                </form>

                <a href="new-post" class="bg-green-500 text-white px-4 py-1 rounded-lg text-center hover:bg-green-600">New Post</a>
            </div>
        </div>
    </div>
        
        <!-- Post Section -->

        <button class="font-semibold bg-blue-500 text-white px-6 py-2 rounded-lg shadow-md hover:bg-blue-600 transition duration-300">
        📝 Posts
    </button>

    <div class="p-2 lg:p-4 w-full lg:max-w-[95%] mx-auto space-y-4 pb-24 ">

<?php
// Fetching posts and associated data
if ($student_id) {
    // Prepared statement to prevent SQL injection
    $stmt = $conn->prepare("SELECT posts.*, users.profile_pic 
                            FROM posts 
                            JOIN users ON posts.student_id = users.student_id 
                            WHERE posts.student_id = ? 
                            ORDER BY posts.id DESC");
    $stmt->bind_param("s", $student_id);
    $stmt->execute();
    $post_data = $stmt->get_result();

    if ($post_data->num_rows > 0) {
        while ($post = $post_data->fetch_assoc()) {
            $post_content = nl2br(htmlspecialchars($post['post_content'], ENT_QUOTES, 'UTF-8'));
            $media_type = htmlspecialchars($post['media_type'], ENT_QUOTES, 'UTF-8');
            $media_url = htmlspecialchars($post['media_url'], ENT_QUOTES, 'UTF-8');
            $likes = (int) $post['likes'];
            $comments = (int) $post['comments'];
            $shares = (int) $post['shares'];
            $created_at = htmlspecialchars($post['created_at'], ENT_QUOTES, 'UTF-8');
            $student_id = htmlspecialchars($post['student_id'], ENT_QUOTES, 'UTF-8');

            $profile_pic = htmlspecialchars($post['profile_pic'], ENT_QUOTES, 'UTF-8');
            $profile_pic_path = !empty($profile_pic) 
                ? "https://dprdigitalinnovations.com/mit-media-community/sign-up/$profile_pic" 
                : "https://dprdigitalinnovations.com/mit-media-community/default-profile.png";

            // Check if current user liked the post
            $liked_query = mysqli_query($conn, "SELECT * FROM likes WHERE post_id = {$post['id']} AND student_id = '$student_id'");
            $liked = mysqli_num_rows($liked_query) > 0;

            // Get like count
            $like_count_query = mysqli_query($conn, "SELECT COUNT(*) AS count FROM likes WHERE post_id = {$post['id']}");
            $like_count = mysqli_fetch_assoc($like_count_query)['count'];
?>

            <!-- Post content rendering here -->
            <div class="bg-white border rounded-lg p-4 shadow-lg">
               <div class="flex items-center justify-between relative">
                <div class="flex items-center space-x-3">
                    <img src="<?php echo $profile_pic_path; ?>" class="w-10 h-10 rounded-full object-cover border border-gray-300">
                    <div>
                        <p class="text-gray-800 font-medium text-lg">@<?php echo $student_id; ?></p>
                        <p class="text-gray-500 text-sm"><?php echo $created_at; ?></p>
                    </div>
                </div>

                <!-- Three Dot Icon -->
                <div class="relative">
                    <p class="text-gray-500 hover:text-gray-700 cursor-pointer" onclick="toggleMenu('menu-<?php echo $post['id']; ?>')">
                        <i class="fa-solid fa-ellipsis-vertical"></i>
                    </p>

                    <!-- Dropdown Menu -->
                    <ul id="menu-<?php echo $post['id']; ?>" class="hidden absolute right-0 mt-2 w-28 bg-white border rounded shadow z-10">
                        <li class="px-4 py-2 hover:bg-gray-100 cursor-pointer" onclick="editPost(<?php echo $post['id']; ?>)">✏️ Edit</li>
                        <li class="px-4 py-2 hover:bg-red-100 text-red-600 cursor-pointer" onclick="deletePost(<?php echo $post['id']; ?>)">🗑️ Delete</li>
                    </ul>
                </div>
            </div>



                <?php if (!empty($post_content)) { ?>
                    <p class="mt-2 text-gray-900"><?php echo $post_content; ?></p>
                <?php } ?>

                <?php if (!empty($media_url)) { 
                    $media_src = "https://dprdigitalinnovations.com/mit-media-community/profile/new-post/$media_url"; 
                    if ($media_type === 'image') { ?>
                        <img src="<?php echo $media_src; ?>" class="mt-3 rounded-lg max-h-90 mx-auto max-w-full">
                    <?php } elseif ($media_type === 'video') { ?>
                        <video controls class="w-full mt-3 rounded-lg max-w-lg max-h-80 object-cover mx-auto">
                            <source src="<?php echo $media_src; ?>" type="video/mp4">
                            Your browser does not support the video tag.
                        </video>
                    <?php } 
                } ?>

                <div class="mt-3 flex justify-between text-gray-500 text-sm">
                    <div class='flex items-center space-x-2 text-sm'>
                        <button 
                            class="like-btn transform transition duration-200 cursor:pointer hover:scale-125 <?= $liked ? 'text-red-500' : 'text-gray-500' ?>" 
                            data-post-id="<?= $post['id'] ?>" 
                            data-liked="<?= $liked ? '1' : '0' ?>">
                            <?= $liked ? "❤️" : "🤍" ?>
                        </button>
                        <span 
                            class="like-count hover:text-red-500 cursor-pointer" 
                            onclick="openLikePopup(<?= $post['id'] ?>)" 
                            id="like-count-<?= $post['id'] ?>">
                            <?= $like_count ?>
                        </span>
                    </div>

                <!-- Camment Button -->
                <span>
                    <button onclick="openCommentPopup(event)" data-post-id="<?= $post['id']?>">
                        Comment (<span id="comment-count-<?= $post['id'] ?>">
                            <?php
                            // Initial comment count
                            $post_id = $post['id']; // ✅ Add this line before the query
                            $commentCountQuery = $conn->prepare("SELECT COUNT(*) as count FROM comments WHERE post_id = ?");
                            $commentCountQuery->bind_param("s", $post_id);
                            $commentCountQuery->execute();
                            $commentCountResult = $commentCountQuery->get_result()->fetch_assoc();
                            echo $commentCountResult['count'];
                            ?>
                        </span>)
                    </button>
                </span>


                    <button class="hover:text-green-500">🔄 Share (<?php echo $shares; ?>)</button>
                </div>
            </div>

<?php
        }
    } else {
        echo "<p class='text-gray-500 text-center'>No posts found for @$student_id.</p>";
    }

    $stmt->close();
} else {
    echo "<p class='text-gray-500 text-center'>No student ID provided.</p>";
}
?>
 <!--   No Post  -->
        <section id="Post">
            <h2 class="text-xl font-semibold mb-4"></h2>
            <div class="bg-white p-4 shadow-md rounded-lg">
                <p class="text-gray-600 text-center">No More Posts</p>
            </div>
        </section>
    </div>

    <!-- Like Popup -->
    <div id="likePopup" class="hidden fixed top-0 left-0 w-full h-full flex items-center justify-center z-[9999] px-4 lg:left-[250px] lg:w-[calc(100%-500px)]">
    <div class="bg-white w-full lg:w-1/2 p-6 rounded-lg shadow-lg relative h-[80vh] lg:h-auto flex flex-col">
        <h3 class="font-semibold text-gray-800 mb-2">Liked by</h3>
        <button onclick="closeLikePopup()" class="absolute top-2 right-3 text-gray-600 text-xl">✖</button>

        <!-- Scrollable Like List -->
    <div id="likeList" class="overflow-y-auto mt-2 space-y-4 flex-1 max-h-[65vh] lg:max-h-64"></div>
    </div>
    </div>


<!-- JavaScript for Like Popup -->
<script>

document.querySelectorAll('.like-btn').forEach(button => {
    button.addEventListener('click', function () {
        const postId = this.dataset.postId;

        fetch('../home/actions/like-post.php', {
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

    fetch(`../home/actions/get-likes.php?post_id=${postId}`)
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

// Delete Post

    function toggleMenu(menuId) {
        // Close all open menus first
        document.querySelectorAll('ul[id^="menu-"]').forEach(menu => {
            if (menu.id !== menuId) {
                menu.classList.add('hidden');
            }
        });

        // Toggle the clicked menu
        const menu = document.getElementById(menuId);
        if (menu) {
            menu.classList.toggle('hidden');
        }
    }

    function editPost(postId) {
        console.log("Edit post:", postId);
        // You can open an edit modal or redirect
    }

function deletePost(postId) {
    console.log("Deleting post:", postId);

    fetch('delete.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded'
        },
        body: 'post_id=' + encodeURIComponent(postId)
    })
    .then(response => {
        if (!response.ok) {
            throw new Error("HTTP error " + response.status);
        }
        return response.json(); // ensure the response is JSON
    })
    .then(data => {
        console.log("Server response:", data);
        if (data.status === 'success') {
            alert("✅ Post deleted successfully!");
             window.location = "index.php";
            const postElement = document.getElementById(`post-${postId}`);
            if (postElement) {
                postElement.remove();
            }
        } else {
            alert("❌ " + data.message);
        }
    })
    .catch(err => {
        console.error("Fetch error:", err);
        alert("⚠️ Something went wrong while deleting the post. Please try again.");
    });
}



    // Hide menus when clicking outside
    document.addEventListener('click', function(e) {
        if (!e.target.closest('.relative')) {
            document.querySelectorAll('ul[id^="menu-"]').forEach(menu => {
                menu.classList.add('hidden');
            });
        }
    });



</script>

<!-- Camment Popup -->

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

    // Load comments for this post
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
    fetch(`../../home/actions/fetch-comments.php?post_id=${postId}`)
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
    return d.toLocaleString(); // You can customize this to "x minutes ago"
}

// Handle comment form submission
document.getElementById("commentForm").addEventListener("submit", function (e) {
    e.preventDefault();

    const form = e.target;
    const formData = new FormData(form);

    fetch("../../home/actions/post-comment.php", {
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

function updateCommentCount(postId, elementId) {
    fetch(`../../home/actions/get-comment-count.php?post_id=${postId}`)
        .then(res => res.json())
        .then(data => {
            if (data.status === "success") {
                document.getElementById(elementId).innerText = data.count; // ✅ only update number
            } else {
                console.error("Error fetching comment count:", data.message);
            }
        })
        .catch(err => {
            console.error("Fetch error:", err);
        });
}


</script>




    <!-- Right Sidebar -->
    <?php include '../right-sidebar/index.php'; ?>
    <!-- Bottom Navbar  -->
     <?php include '../bottom-navbar/index.php'; ?>

</body>
</html>
