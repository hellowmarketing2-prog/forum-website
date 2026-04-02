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
?>

    <?php
$id = (int)$_GET['catid'];

$sql = "SELECT * FROM categories WHERE category_id=$id";
$result = mysqli_query($conn,$sql);
$row = mysqli_fetch_assoc($result);

$catname = $row['category_name'];
$catdesc = $row['category_description'];
?>

    <div class="container my-5 ">
        <div class="p-5 bg-light rounded-3">

            <h1 class="display-5 fw-bold">
                Welcome to <?php echo $catname ?> forums
            </h1>

            <p class="fs-5"><?php echo $catdesc ?></p>

            <br>

            <p>
                Be respectful to all members. Post in correct categories.
                Avoid spam. Help others with useful answers.
            </p>

            <button class="btn btn-success my-3">Learn More</button>

        </div>
        <div class="container">
            <h2 class="my-4 text-2xl font-bold">Start a Discussion</h2>

            <form>
                <div class="mb-3">
                    <label for="exampleInputEmail1" class="form-label">Problem Title</label>
                    <input type="text" class="form-control" id="title" name="title" aria-describedby="title">
                    <div id="emailHelp" class="form-text">Keep you Title as short and crisp as possible</div>
                </div>

                <div class="mb-3">
                    <label for="exampleFormControlTextarea1" class="form-label">Elaborate your problem</label>
                    <textarea class="form-control" id="desc" name="desc" rows="3"></textarea>
                </div>
                <button type="submit" class="btn btn-primary">Submit</button>
            </form>
        </div>

        <!-- Threads -->
        <div class="container">
            <h2 class="my-4 text-2xl font-bold">Browse Questions</h2>

            <?php

$sql = "SELECT * FROM threads WHERE thread_cat_id=$id";
$result = mysqli_query($conn, $sql);
$noResult = true;
while($row = mysqli_fetch_assoc($result)){
$noResult = false;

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
<a class="no-underline hover:underline font-bold" 
href="thread.php?threadid='.$thread_id.'">
'.$title.'
</a>
</h4>

<p>'.$desc.'</p>

</div>
</div>
';
}
if($noResult){
    echo '<div class="bg-gray-100 py-16">

  <div class="max-w-7xl mx-auto px-6">


<p class="text-4xl md:text-5xl  mb-4">
  No Results Found
</p>

<p class="text-lg text-gray-700 max-w-2xl">
  <b> Be the first persont to ask a Question </b>
</p>




  </div>

</div>
    </div>';

}
?>



        </div>

        <?php include 'partials/_footer.php'; ?>

        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>