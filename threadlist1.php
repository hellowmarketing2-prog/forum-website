<!doctype html>
<html lang="en">

<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>iDiscuss - Forums</title>

<!-- Bootstrap CSS -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<!-- Tailwind -->
<script src="https://cdn.tailwindcss.com"></script>
</head>

<body>

<?php 
include 'partials/_header.php'; 
include 'partials/_dbconnect.php'; 
?>
    <?php
$id = $_GET['catid'];
$sql = "SELECT * FROM categories WHERE category_id=$id";
$result = mysqli_query($conn,$sql);
$row = mysqli_fetch_assoc($result);
$catname = $row['category_name'];
$catdesc = $row['category_description'];
?>

<div class="container my-5">
    <div class="p-5 bg-light rounded-3">
        <h1 class="display-5 fw-bold">Welcome to <?php echo $catname ?> forums</h1>
        <p class="fs-5"><?php echo $catdesc ?></p>

        <br>

        <p>
            Be respectful to all members. Post in correct categories. 
            Avoid spam. Help others with useful answers.
        </p>

        <button class="btn btn-success my-3">Learn More</button>
    </div>
</div>

<!-- Threads -->
<div class="container">
<h2 class="my-4 text-2xl font-bold">Browse Questions</h2>

<?php
$id = $_GET['catid'];

$sql = "SELECT * FROM threads WHERE thread_cat_id=$id";
$result = mysqli_query($conn, $sql);

while($row = mysqli_fetch_assoc($result)){

$thread_id = $row['thread_id'];
$title = $row['thread_title'];
$desc = $row['thread_desc'];

echo '
<div class="d-flex my-4">
    <div class="flex-shrink-0">
        <img src="images/user.jpg" width="70">
    </div>

    <div class="ms-3">
        <h4>
            <a class="no-underline hover:underline font-bold" href="thread.php?threadid='.$id.'" >'.$title.'
            </a>
        </h4>

        <p>'.$desc.'</p>
    </div>
</div>
';
}
?>

</div>

<?php include 'partials/_footer.php'; ?>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>