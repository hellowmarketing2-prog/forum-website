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


    <?php include 'partials/_header.php'; ?>
    <?php include 'partials/_dbconnect.php'; ?>

    <!-- Category Info -->








<?php
$id = (int)$_GET['threadid'];

$sql = "SELECT * FROM threads WHERE thread_id=$id";
$result = mysqli_query($conn,$sql);

if($result && mysqli_num_rows($result) > 0){

$row = mysqli_fetch_assoc($result);
$title = $row['thread_title'];
$desc = $row['thread_desc'];

}else{

$title = "Thread Not Found";
$desc = "This thread does not exist.";

}
?>

<div class="container my-5">
    <div class="p-5 bg-light rounded-3">
        <h1 class="display-5 fw-bold"><?php echo $title ?></h1>
        <p class="fs-5"><?php echo $desc ?></p>

        <br>

        <p>
            Be respectful to all members. Post in correct categories. 
            Avoid spam. Help others with useful answers.
        </p>

        <button class="btn btn-success my-3">Learn More</button>
    </div>
</div>
  
    <?php include 'partials/_footer.php'; ?>

   
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>