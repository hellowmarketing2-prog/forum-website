<?php
include 'partials/_dbconnect.php';
if (session_status() === PHP_SESSION_NONE) session_start();

$q       = trim($_GET['q'] ?? '');
$q_safe  = mysqli_real_escape_string($conn, $q);
$threads = [];
$cats    = [];

$all_cats = [
    ['id' => 1, 'name' => 'Python',     'img' => 'python-image.jpeg', 'desc' => 'Python programming language discussions.'],
    ['id' => 2, 'name' => 'JavaScript', 'img' => 'coding1.jpg',       'desc' => 'JavaScript, Node.js, and web development.'],
    ['id' => 3, 'name' => 'Web Design', 'img' => 'coding2.jpg',       'desc' => 'HTML, CSS, Bootstrap, Tailwind and UI design.'],
    ['id' => 4, 'name' => 'C / C++',    'img' => 'coding3.jpg',       'desc' => 'Systems programming, algorithms and performance.'],
    ['id' => 5, 'name' => 'Databases',  'img' => 'coding4.jpg',       'desc' => 'MySQL, PostgreSQL, MongoDB and more.'],
    ['id' => 6, 'name' => 'General',    'img' => 'coding5.jpg',       'desc' => 'General programming questions and career advice.'],
];

if ($q !== '') {
    // search threads by title or description
    $result = mysqli_query($conn, "SELECT * FROM threads
                                   WHERE thread_title LIKE '%$q_safe%'
                                   OR thread_desc LIKE '%$q_safe%'
                                   ORDER BY timestamp DESC");
    while ($row = mysqli_fetch_assoc($result)) {
        $threads[] = $row;
    }

    // search categories by name or description
    foreach ($all_cats as $cat) {
        if (stripos($cat['name'], $q) !== false || stripos($cat['desc'], $q) !== false) {
            $cats[] = $cat;
        }
    }
}
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Search — iDiscuss</title>
</head>
<body>

<?php include 'partials/_header.php'; ?>

<div class="container my-5">

    <?php if ($q === ''): ?>

    <div class="empty-state fade-up">
        <div class="empty-state-icon">🔍</div>
        <h4>Search iDiscuss</h4>
        <p>Type something in the search bar above to find threads or categories.</p>
    </div>

    <?php else: ?>

    <h4 class="section-title fade-up">
        Results for "<span><?php echo htmlspecialchars($q); ?></span>"
    </h4>

    <?php if (!empty($cats)): ?>
    <h5 class="mb-3 mt-4" style="font-weight:700;">Categories</h5>
    <div class="row g-4 mb-5">
        <?php foreach ($cats as $cat): ?>
        <div class="col-md-4 fade-up">
            <div class="cat-card">
                <img src="images/<?php echo $cat['img']; ?>" class="cat-card-img" alt="<?php echo $cat['name']; ?>">
                <div class="cat-card-body">
                    <div class="cat-card-title">
                        <a href="threadlist.php?catid=<?php echo $cat['id']; ?>"><?php echo $cat['name']; ?></a>
                    </div>
                    <p class="cat-card-text"><?php echo $cat['desc']; ?></p>
                    <a href="threadlist.php?catid=<?php echo $cat['id']; ?>" class="btn btn-primary w-100">View Threads &rarr;</a>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
    <?php endif; ?>

    <?php if (!empty($threads)): ?>
    <h5 class="mb-3" style="font-weight:700;">Threads</h5>
    <?php foreach ($threads as $row):
        $title  = htmlspecialchars($row['thread_title']);
        $desc   = htmlspecialchars($row['thread_desc']);
        $author = !empty($row['thread_user_id']) ? htmlspecialchars($row['thread_user_id']) : 'Anonymous';
        $time   = date('d M Y', strtotime($row['timestamp']));
    ?>
    <div class="thread-card fade-up">
        <img src="images/user-default.jpg" class="thread-card-avatar" alt="user">
        <div class="flex-grow-1">
            <a href="thread.php?threadid=<?php echo $row['thread_id']; ?>" class="thread-card-title">
                <?php echo $title; ?>
            </a>
            <p class="thread-card-desc"><?php echo mb_substr($desc, 0, 130); ?>...</p>
            <div class="thread-card-meta">
                Asked by <strong><?php echo $author; ?></strong> &bull; <?php echo $time; ?>
            </div>
        </div>
        <div class="align-self-center">
            <a href="thread.php?threadid=<?php echo $row['thread_id']; ?>" class="btn btn-primary btn-sm">View &rarr;</a>
        </div>
    </div>
    <?php endforeach; ?>
    <?php endif; ?>

    <?php if (empty($threads) && empty($cats)): ?>
    <div class="empty-state fade-up">
        <div class="empty-state-icon">😕</div>
        <h4>No Results Found</h4>
        <p>Nothing matched "<?php echo htmlspecialchars($q); ?>". Try a different keyword.</p>
        <a href="/forums" class="btn btn-primary mt-3">Browse All Categories &rarr;</a>
    </div>
    <?php endif; ?>

    <?php endif; ?>
</div>

<?php include 'partials/_footer.php'; ?>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
