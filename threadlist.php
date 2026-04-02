<?php
include 'partials/_dbconnect.php';
if (session_status() === PHP_SESSION_NONE) session_start();

$id = (int)$_GET['catid'];

// handle new thread submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title  = $_POST['title'];
    $desc   = $_POST['desc'];
    $author = $_SESSION['useremail'] ?? '';
    $username  = $_POST['signupusername'];

    mysqli_query($conn, "INSERT INTO threads (thread_title, thread_desc, thread_cat_id, thread_user_id, timestamp)
                         VALUES ('$title', '$desc', '$id', '$author', current_timestamp())");

    header("Location: threadlist.php?catid=$id&success=1");
    exit();
}

// fetch category info
$cat_result = mysqli_query($conn, "SELECT * FROM categories WHERE category_id = $id");
$cat_row    = mysqli_fetch_assoc($cat_result);
$catname    = htmlspecialchars($cat_row['category_name']);
$catdesc    = htmlspecialchars($cat_row['category_description']);

// pagination setup
$per_page    = 10;
$page        = max(1, (int)($_GET['page'] ?? 1));
$offset      = ($page - 1) * $per_page;

$count       = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as cnt FROM threads WHERE thread_cat_id = $id"));
$total       = $count['cnt'];
$total_pages = max(1, ceil($total / $per_page));
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?php echo $catname; ?> — iDiscuss</title>
</head>
<body>

<?php include 'partials/_header.php'; ?>

<?php if (isset($_GET['success'])): ?>
<div class="container mt-3">
    <div class="alert alert-success alert-dismissible fade show">
        Your thread is live. The community will respond soon.
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
</div>
<?php endif; ?>

<div class="container my-4 fade-up">
    <div class="hero-section">
        <span class="badge-cat">Category</span>
        <h1 class="mt-3">Welcome to the <?php echo $catname; ?> Forums</h1>
        <p class="mt-2"><?php echo $catdesc; ?></p>
        <p class="small mt-3 mb-0" style="color:#94a3b8;">
            Be respectful &bull; Post in correct categories &bull; Avoid spam &bull; Help others
        </p>
    </div>
</div>

<div class="container my-4 fade-up">
    <div class="discussion-box">
        <h4 class="section-title">Start a <span>Discussion</span></h4>
        <form action="threadlist.php?catid=<?php echo $id; ?>" method="post">
            <div class="mb-3">
                <label class="form-label">Problem Title</label>
                <input type="text" class="form-control" name="title" placeholder="Keep it short and crisp" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Describe your problem</label>
                <textarea class="form-control" name="desc" rows="4"
                    placeholder="Give enough detail so others can help you..." required></textarea>
            </div>
            <?php if (isset($_SESSION['loggedin']) && $_SESSION['loggedin'] === 'true'): ?>
                <button type="submit" class="btn btn-primary px-4">Post Thread</button>
            <?php else: ?>
                <div class="alert alert-danger mb-0">
                    You are not logged in. Please <strong>login</strong> to start a discussion.
                </div>
            <?php endif; ?>
        </form>
    </div>
</div>

<div class="container my-4">
    <h4 class="section-title mb-3">Browse <span>Questions</span></h4>

    <?php
    $threads  = mysqli_query($conn, "SELECT * FROM threads WHERE thread_cat_id = $id
                                     ORDER BY timestamp DESC
                                     LIMIT $per_page OFFSET $offset");
    $no_threads = true;

    while ($row = mysqli_fetch_assoc($threads)):
        $no_threads = false;
        $thread_id  = $row['thread_id'];
        $title      = htmlspecialchars($row['thread_title']);
        $desc       = htmlspecialchars($row['thread_desc']);
        $time       = date('d M Y', strtotime($row['timestamp']));
        // $author     = !empty($row['thread_user_id']) ? htmlspecialchars($row['thread_user_id']) : 'Anonymous';
        $author = $_SESSION['useremail'] ?? '';
    ?>
    <div class="thread-card fade-up">
        <img src="images/user-default.jpg" class="thread-card-avatar" alt="user">
        <div class="flex-grow-1">
            <a href="thread.php?threadid=<?php echo $thread_id; ?>" class="thread-card-title">
                <?php echo $title; ?>
            </a>
            <p class="thread-card-desc"><?php echo mb_substr($desc, 0, 130); ?>...</p>
            <div class="thread-card-meta">
                <b>Asked by</b> <strong><?php echo $author; ?></strong> &bull; <?php echo $time; ?>
            </div>
        </div>
        <div class="align-self-center">
            <a href="thread.php?threadid=<?php echo $thread_id; ?>" class="btn btn-primary btn-sm">View Comments</a>
        </div>
    </div>
    <?php endwhile; ?>

    <?php if ($no_threads): ?>
    <div class="empty-state fade-up">
        <div class="empty-state-icon">💬</div>
        <h4>No Threads Yet</h4>
        <p>Be the first person to start a discussion in this category.</p>
    </div>
    <?php endif; ?>

    <?php if ($total_pages > 1): ?>
    <div class="pagination-wrap">
        <?php
        $base = "threadlist.php?catid=$id";
        echo ($page > 1)
            ? '<a href="' . $base . '&page=' . ($page - 1) . '" class="pg-nav">&larr; Previous</a>'
            : '<span class="pg-nav pg-disabled">&larr; Previous</span>';

        for ($i = 1; $i <= $total_pages; $i++)
            echo ($i === $page)
                ? '<span class="pg-active">' . $i . '</span>'
                : '<a href="' . $base . '&page=' . $i . '">' . $i . '</a>';

        echo ($page < $total_pages)
            ? '<a href="' . $base . '&page=' . ($page + 1) . '" class="pg-nav">Next &rarr;</a>'
            : '<span class="pg-nav pg-disabled">Next &rarr;</span>';
        ?>
    </div>
    <p class="pagination-info">
        Page <?php echo $page; ?> of <?php echo $total_pages; ?>
        &bull; <?php echo $total; ?> total threads
    </p>
    <?php endif; ?>
</div>

<?php include 'partials/_footer.php'; ?>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
