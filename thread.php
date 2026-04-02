<?php
include 'partials/_dbconnect.php';
if (session_status() === PHP_SESSION_NONE) session_start();

$id = (int)$_GET['threadid'];

// handle new comment submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $comment    = $_POST['comment'];
    $comment_by = $_SESSION['useremail'] ?? 'Anonymous';

    mysqli_query($conn, "INSERT INTO comments (comment_content, thread_id, comment_by, comment_time)
                         VALUES ('$comment', '$id', '$comment_by', current_timestamp())");

    header("Location: thread.php?threadid=$id&success=1");
    exit();
}

// fetch thread details
$result = mysqli_query($conn, "SELECT * FROM threads WHERE thread_id = $id");
$title  = 'Thread Not Found';
$desc   = 'This thread does not exist.';
$author = 'Unknown';
$ttime  = '';

if ($result && mysqli_num_rows($result) > 0) {
    $row    = mysqli_fetch_assoc($result);
    $title  = htmlspecialchars($row['thread_title']);
    $desc   = htmlspecialchars($row['thread_desc']);
    // $author = !empty($row['thread_user_id']) ? htmlspecialchars($row['thread_user_id']) : 'Anonymous';
    $author = $_SESSION['useremail'] ?? '';

    $ttime  = date('d M Y', strtotime($row['timestamp']));
}

// pagination for comments
$per_page     = 10;
$cpage        = max(1, (int)($_GET['cpage'] ?? 1));
$offset       = ($cpage - 1) * $per_page;

$count_result = mysqli_query($conn, "SELECT COUNT(*) as cnt FROM comments WHERE thread_id = $id");
$total_c      = mysqli_fetch_assoc($count_result)['cnt'];
$total_cpages = max(1, ceil($total_c / $per_page));
?>
<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?php echo $title; ?> — iDiscuss</title>
</head>

<body>

    <?php include 'partials/_header.php'; ?>

    <?php if (isset($_GET['success'])): ?>
        <div class="container mt-3">
            <div class="alert alert-success alert-dismissible fade show">
                Your comment has been posted.
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        </div>
    <?php endif; ?>

    <div class="container my-4 fade-up">
        <div class="hero-section">
            <span class="badge-cat">Thread</span>
            <h1 class="mt-3"><?php echo $title; ?></h1>
            <p class="mt-2"><?php echo $desc; ?></p>
            <hr style="border-color:#cdd5f8; margin:1.2rem 0;">
            <div class="d-flex align-items-center gap-3">
                <img src="images/user-default.jpg"
                    style="width:36px;height:36px;border-radius:50%;object-fit:cover;border:2px solid #c7d2fe;"
                    alt="user avatar">
                <span class="small text-muted">
                    Posted by <strong style="color:var(--primary)"><?php echo $author; ?></strong>
                    &bull; <?php echo $ttime; ?>
                </span>
            </div>
        </div>
    </div>

    <div class="container my-4 fade-up">
        <div class="discussion-box">
            <h4 class="section-title">Post a <span>Comment</span></h4>
            <form action="thread.php?threadid=<?php echo $id; ?>" method="post">
                <div class="mb-3">
                    <label class="form-label">Your Answer / Comment</label>
                    <textarea class="form-control" name="comment" rows="4"
                        placeholder="Share your knowledge or ask a follow-up..." required></textarea>
                </div>
                <?php if (isset($_SESSION['loggedin']) && $_SESSION['loggedin'] === 'true'): ?>
                    <button type="submit" class="btn btn-primary px-4">Post Comment</button>
                <?php else: ?>
                    <div class="alert alert-danger mb-0">
                        You are not logged in. Please <strong>login</strong> to post comments.
                    </div>
                <?php endif; ?>
            </form>
        </div>
    </div>

    <div class="container my-4">
        <h4 class="section-title mb-4">Discussions <span>(<?php echo $total_c; ?>)</span></h4>

        <div id="comments-container">
            <?php
            $comments = mysqli_query($conn, "SELECT c.*, u.user_email FROM comments c
                                     JOIN user u ON c.comment_by = u.user_email
                                     WHERE c.thread_id = $id
                                     GROUP BY c.comment_id
                                     ORDER BY c.comment_time ASC
                                     LIMIT $per_page OFFSET $offset");
            $no_comments = true;

            while ($row = mysqli_fetch_assoc($comments)):
                $no_comments = false;
                $author = htmlspecialchars($row['user_email'] ?? 'Anonymous');

                $content     = htmlspecialchars($row['comment_content']);
                $time        = date('d M Y, h:i A', strtotime($row['comment_time']));
            ?>
                <div class="comment-card fade-up">
                    <img src="images/user-default.jpg" class="comment-avatar" alt="user">
                    <div class="flex-grow-1">
                        <span class="comment-author"><?php echo $author; ?></span>
                        <span class="comment-time">&bull; <?php echo $time; ?></span>
                        <p class="comment-body"><?php echo $content; ?></p>
                    </div>
                </div>
            <?php endwhile; ?>
        </div>

        <?php if ($no_comments): ?>
            <div class="empty-state fade-up">
                <div class="empty-state-icon">🤔</div>
                <h4>No Comments Yet</h4>
                <p>Be the first to respond to this thread.</p>
            </div>
        <?php endif; ?>

        <?php if ($total_c > $per_page): ?>
            <div class="text-center mt-4">
                <button id="read-more-btn" class="btn btn-primary">Read More</button>
            </div>
        <?php endif; ?>
    </div>

    <?php include 'partials/_footer.php'; ?>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const readMoreBtn = document.getElementById('read-more-btn');
            const commentsContainer = document.getElementById('comments-container');
            let currentPage = 1;

            if (readMoreBtn) {
                readMoreBtn.addEventListener('click', function () {
                    currentPage++;
                    fetch(`load_comments.php?threadid=<?php echo $id; ?>&cpage=${currentPage}`)
                        .then(response => response.text())
                        .then(data => {
                            if (data.trim() !== '') {
                                commentsContainer.insertAdjacentHTML('beforeend', data);
                            } else {
                                readMoreBtn.style.display = 'none';
                            }
                        });
                });
            }
        });
    </script>
</body>

</html>