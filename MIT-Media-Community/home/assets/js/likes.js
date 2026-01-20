function toggleLike(postId) {
    fetch('../actions/like-post.php', {
        method: 'POST',
        headers: {'Content-Type': 'application/x-www-form-urlencoded'},
        body: 'post_id=' + postId
    })
    .then(res => res.json())
    .then(data => {
        if (data.success) {
            const countElement = document.getElementById('like-count-' + postId);
            countElement.innerText = data.like_count;
        }
    });
}

function openLikePopup(postId) {
    document.getElementById('likePopup').classList.remove('hidden');

    fetch('../actions/get-likes.php?post_id=' + postId)
        .then(res => res.text())
        .then(html => {
            document.getElementById('likeList').innerHTML = html;
        });
}

function closeLikePopup() {
    document.getElementById('likePopup').classList.add('hidden');
}
