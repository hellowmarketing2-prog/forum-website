<?php
include 'partials/_dbconnect.php';
if (session_status() === PHP_SESSION_NONE) session_start();

$id = (int)($_GET['thread_id'] ?? 0);

// ================== POST COMMENT ==================
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $comment = mysqli_real_escape_string($conn, $_POST['comment']);
    
    // Use ONLY logged-in user's email
    if (isset($_SESSION['loggedin']) && $_SESSION['loggedin'] === true){
        $comment_by = $_SESSION['useremail'];

        mysqli_query($conn, "INSERT INTO comments (comment_content, thread_id, comment_by, comment_time)
                             VALUES ('$comment', '$id', '$comment_by', current_timestamp())");

        header("Location: thread.php?threadid=$id&success=1");
        exit();
    } else {
        echo '<script>alert("You must be logged in to post a comment");</script>';
        echo '<button type="submit" class="btn btn-primary px-4">Post Comment</button>';
    }
// else{
//     echo '<div class="alert alert-danger mb-0">
//         You are not logged in. Please login to post comments.
//     </div>';
// }
}
    // if(isset($_SESSION['user_email']) && !empty($_SESSION['user_email'])) {
    //     $comment_by = $_SESSION['user_email'];

    //     mysqli_query($conn, "INSERT INTO comments 
    //         (comment_content, thread_id, comment_by, comment_time)
    //         VALUES ('$comment', '$id', '$comment_by', current_timestamp())");

    //     header("Location: thread.php?threadid=$id&success=1");
    //     exit();
    // } else {
    //     echo "<script>alert('You must be logged in to post a comment');</script>";
    // }


// ================== THREAD DETAILS ==================
$result = mysqli_query($conn, "
    SELECT threads.*, user.user_name, user.sno 
    FROM threads 
    JOIN user ON threads.thread_user_id = user.user_email
    WHERE threads.thread_id = $id
");

$title  = 'Thread Not Found';
$desc   = 'This thread does not exist.';
$author = 'Unknown';
$author_id = 0;
$ttime  = '';

if ($result && mysqli_num_rows($result) > 0) {
    $row = mysqli_fetch_assoc($result);
    $title  = htmlspecialchars($row['thread_title']);
    $desc   = htmlspecialchars($row['thread_desc']);
    $author = htmlspecialchars($row['user_name']);
    $author_id = $row['sno'];
    $ttime  = date('d M Y', strtotime($row['timestamp']));
}

// ================== PAGINATION ==================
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

<!-- THREAD DETAILS -->
<div class="container my-4 fade-up">
    <div class="hero-section">
        <span class="badge-cat">Thread</span>
        <h1 class="mt-3"><?php echo $title; ?></h1>
        <p class="mt-2"><?php echo $desc; ?></p>

        <hr style="border-color:#cdd5f8; margin:1.2rem 0;">

        <div class="d-flex align-items-center gap-3">
            <img src="images/user-default.jpg"
                style="width:36px;height:36px;border-radius:50%;object-fit:cover;border:2px solid #c7d2fe;">

            <span class="small text-muted">
                Posted by 
                <a class="text-decoration-none" href="author.php?id=<?php echo $author_id; ?>">
                    <strong style="color:var(--primary)"><?php echo $author; ?></strong>
                </a>
                &bull; <?php echo $ttime; ?>
            </span>
        </div>
    </div>
</div>

<!-- COMMENT FORM -->
<div class="container my-4 fade-up">
    <div class="discussion-box">
        <h4 class="section-title">Post a <span>Comment</span></h4>
        <form action="thread.php?threadid=<?php echo $id; ?>" method="post">
            <div class="mb-3">
                <textarea class="form-control" name="comment" rows="4" required></textarea>
            </div>
            <?php if (isset($_SESSION['loggedin']) && $_SESSION['loggedin'] === 'true'): ?>
                <button type="submit" class="btn btn-primary px-4">Post Comment</button>
            <?php else: ?>
                <div class="alert alert-danger mb-0">
                    You are not logged in. Please login to post comments.
                </div>
            <?php endif; ?>
        </form>
    </div>
</div>

<!-- COMMENTS SECTION -->
<div class="container my-4">
    <h4 class="section-title mb-4">Discussions <span>(<?php echo $total_c; ?>)</span></h4>

<?php
$comments = mysqli_query($conn, "
    SELECT comments.*, user.user_name, user.sno 
    FROM comments
    JOIN user ON comments.comment_by = user.user_email
    WHERE comments.thread_id = $id
    ORDER BY comments.comment_time ASC
    LIMIT $per_page OFFSET $offset
");

$no_comments = true;

while ($row = mysqli_fetch_assoc($comments)):
    $no_comments = false;
    $content = htmlspecialchars($row['comment_content']);
    $time    = date('d M Y, h:i A', strtotime($row['comment_time']));
    $by      = htmlspecialchars($row['user_name']);
    $user_id = $row['sno']; // correct id for author link
?>
    <div class="comment-card fade-up">
        <img src="images/user-default.jpg" class="comment-avatar">
        <div class="flex-grow-1">
            <a href="author.php?id=<?php echo $user_id; ?>" class="thread-card-title">
                <span class="comment-author"><?php echo $by; ?></span>
            </a>
            <span class="comment-time">&bull; <?php echo $time; ?></span>
            <p class="comment-body"><?php echo $content; ?></p>
        </div>
    </div>
<?php endwhile; ?>

<?php if ($no_comments): ?>
    <div class="empty-state fade-up">
        <div class="empty-state-icon">🤔</div>
        <h4>No Comments Yet</h4>
        <p>Be the first to respond to this thread.</p>
    </div>
<?php endif; ?>
</div>

<!-- PAGINATION -->
<div class="container my-4">
    <div class="d-flex justify-content-between align-items-center">
        <?php if($cpage > 1): ?>
            <a href="thread.php?threadid=<?php echo $id; ?>&cpage=<?php echo $cpage-1; ?>" class="btn btn-outline-primary">&larr; Previous</a>
        <?php else: ?>
            <span class="btn btn-outline-secondary disabled">&larr; Previous</span>
        <?php endif; ?>

        <span>Page <?php echo $cpage; ?> of <?php echo $total_cpages; ?></span>

        <?php if($cpage < $total_cpages): ?>
            <a href="thread.php?threadid=<?php echo $id; ?>&cpage=<?php echo $cpage+1; ?>" class="btn btn-outline-primary">Next &rarr;</a>
        <?php else: ?>
            <span class="btn btn-outline-secondary disabled">Next &rarr;</span>
        <?php endif; ?>
    </div>
</div>

<?php include 'partials/_footer.php'; ?>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>