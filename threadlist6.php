<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>iDiscuss - Forums</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body>

<?php
include 'partials/_header.php';
include 'partials/_dbconnect.php';

// Get category id safely
$id = isset($_GET['catid']) ? (int)$_GET['catid'] : 0;

// Fetch category details
$sql = "SELECT * FROM categories WHERE category_id=$id";
$result = mysqli_query($conn, $sql);
$row = mysqli_fetch_assoc($result);
$catname = $row['category_name'] ?? "Unknown Category";
$catdesc = $row['category_description'] ?? "";

// Handle POST (Add thread)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if(isset($_SESSION['loggedin']) && $_SESSION['loggedin'] === true){
        $th_title = mysqli_real_escape_string($conn, $_POST['title']);
        $th_desc = mysqli_real_escape_string($conn, $_POST['desc']);
        $user_id = $_SESSION['thread_id'];

        $sql = "INSERT INTO `threads` (`thread_title`, `thread_desc`, `thread_cat_id`, `thread_user_id`, `timestamp`)
                VALUES ('$th_title', '$th_desc', '$id', '$user_id', current_timestamp())";
        mysqli_query($conn, $sql);

        echo '<div class="alert alert-success alert-dismissible fade show" role="alert">
                <strong>Success!</strong> Your Thread has been added! Please wait for community to respond.
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
              </div>';
    } else {
        echo '<div class="alert alert-danger">You must login to post a thread.</div>';
    }
}
?>

<!-- Jumbotron -->
<div class="container my-5">
    <div class="p-5 bg-light rounded-3">
        <h1 class="display-5 fw-bold">Welcome to <?php echo $catname ?> forums</h1>
        <p class="fs-5"><?php echo $catdesc ?></p>
        <p>Be respectful to all members. Post in correct categories. Avoid spam. Help others with useful answers.</p>
        <button class="btn btn-success my-3">Learn More</button>
    </div>
</div>

<!-- Start Discussion -->
<div class="container">
    <div class="max-w-3xl mx-auto px-4">
        <h1 class="my-4 text-2xl font-bold text-center">Start a Discussion</h1>
        <form class="text-start" action="<?php echo htmlspecialchars($_SERVER['REQUEST_URI']); ?>" method="post">
            <div class="mb-3">
                <label class="form-label">Problem Title</label>
                <input type="text" class="form-control" name="title" required>
                <div class="form-text">Keep your title short and crisp as possible</div>
            </div>
            <div class="mb-3">
                <label class="form-label">Elaborate your problem</label>
                <textarea class="form-control" name="desc" rows="3" required></textarea>
            </div>
            <?php
            if(isset($_SESSION['loggedin']) && $_SESSION['loggedin'] === true){
                echo '<button type="submit" class="btn btn-success">Submit</button>';
            } else {
                echo '<p class="text-danger">You are not logged in. Please login to start a Discussion.</p>';
            }
            ?>
        </form>
    </div>
</div>

<!-- Threads -->
<div class="max-w-5xl mx-auto px-4 mt-12">
    <h2 class="my-4 text-2xl font-bold text-center">Browse Questions</h2>

<?php
$sql = "SELECT * FROM threads WHERE thread_cat_id=$id ORDER BY timestamp DESC";
$result = mysqli_query($conn, $sql);
$noResult = true;

while($row = mysqli_fetch_assoc($result)){
    $noResult = false;
    $thread_id = $row['thread_id'];
    $title = $row['thread_title'];
    $desc = $row['thread_desc'];
    $comment_time = $row['timestamp'];
    $user_user_id = $row['thread_user_id'];

    // Get user email
    $sql2 = "SELECT user_email FROM user WHERE sno=$user_user_id";
    $result2 = mysqli_query($conn, $sql2);
    $row2 = mysqli_fetch_assoc($result2);
    $user_email = $row2['user_email'] ?? "Unknown User";
    $display_email = strlen($user_email) > 17 ? substr($user_email, 0, 17) . "..." : $user_email;

    echo '
<div class="d-flex my-4 border-bottom pb-3">
    <div class="flex-shrink-0">
        <img src="images/user.jpg" width="70">
    </div>
    <div class="ms-3 w-100">
        <div class="d-flex justify-content-between align-items-center">
            <h4>
                <a class="text-dark font-bold hover:underline" href="thread.php?threadid=' . $thread_id . '">
                    ' . $title . '
                </a>
            </h4>
            <p class="text-sm text-gray-600 text-end">
                Asked by ' . $display_email . ' • ' . date("d M Y", strtotime($comment_time)) . '
            </p>
        </div>
        <p class="mt-2 text-gray-700">' . $desc . '</p>
    </div>
</div>
';
}

if($noResult){
    echo '
<div class="bg-gray-100 py-16 text-center rounded">
    <p class="text-4xl font-bold mb-4">No Threads Found</p>
    <p class="text-lg text-gray-700"><b>Be the first person to ask a Question</b></p>
</div>';
}
?>

</div>

<?php include 'partials/_footer.php'; ?>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
