<?php
include 'partials/_dbconnect.php';

$threadid = (int)$_GET['threadid'];
$per_page = 10;
$cpage    = max(1, (int)($_GET['cpage'] ?? 1));
$offset   = ($cpage - 1) * $per_page;

$comments = mysqli_query($conn, "SELECT c.*, u.user_email FROM comments c
                         JOIN user u ON c.comment_by = u.user_email
                         WHERE c.thread_id = $threadid
                         GROUP BY c.comment_id
                         ORDER BY c.comment_time ASC
                         LIMIT $per_page OFFSET $offset");

while ($row = mysqli_fetch_assoc($comments)) {
    $author = htmlspecialchars($row['user_email'] ?? 'Anonymous');
    $content = htmlspecialchars($row['comment_content']);
    $time = date('d M Y, h:i A', strtotime($row['comment_time']));

    echo '
    <div class="comment-card fade-up">
        <img src="images/user-default.jpg" class="comment-avatar" alt="user">
        <div class="flex-grow-1">
            <span class="comment-author">' . $author . '</span>
            <span class="comment-time">&bull; ' . $time . '</span>
            <p class="comment-body">' . $content . '</p>
        </div>
    </div>';
}
?>