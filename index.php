<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>iDiscuss — Developer Forums</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="style.css" rel="stylesheet">
</head>
<body>

<?php
include 'partials/_header.php';
include 'partials/_dbconnect.php';
?>

<!-- Carousel -->
<div class="container my-4 fade-up">
    <div class="carousel-wrapper">
        <div id="mainCarousel" class="carousel slide" data-bs-ride="carousel">
            <div class="carousel-indicators">
                <button type="button" data-bs-target="#mainCarousel" data-bs-slide-to="0" class="active"></button>
                <button type="button" data-bs-target="#mainCarousel" data-bs-slide-to="1"></button>
                <button type="button" data-bs-target="#mainCarousel" data-bs-slide-to="2"></button>
            </div>
            <div class="carousel-inner">
                <div class="carousel-item active"><img src="images/coding6.jpg" alt="coding"></div>
                <div class="carousel-item"><img src="images/coding2.jpg" alt="coding"></div>
                <div class="carousel-item"><img src="images/coding4.jpg" alt="coding"></div>
            </div>
            <button class="carousel-control-prev" type="button" data-bs-target="#mainCarousel" data-bs-slide="prev">
                <span class="carousel-control-prev-icon"></span>
            </button>
            <button class="carousel-control-next" type="button" data-bs-target="#mainCarousel" data-bs-slide="next">
                <span class="carousel-control-next-icon"></span>
            </button>
        </div>
    </div>
</div>

<!-- Categories -->
<div class="container my-5">
    <div class="d-flex align-items-center justify-content-between mb-4">
        <h2 class="section-title mb-0">Browse <span>Categories</span></h2>
        <span class="text-muted small">Pick a topic and dive in</span>
    </div>
    <div class="row g-4">
        <?php
        $sql    = "SELECT * FROM `categories`";
        $result = mysqli_query($conn, $sql);
        while ($row = mysqli_fetch_assoc($result)):
            $cat  = htmlspecialchars($row['category_name']);
            $id   = $row['category_id'];
            $img  = htmlspecialchars($row['category_img']);
            $desc = htmlspecialchars(substr($row['category_description'], 0, 88));
        ?>
        <div class="col-md-4 fade-up">
            <div class="cat-card">
                <img src="images/<?php echo $img; ?>" class="cat-card-img" alt="<?php echo $cat; ?>">
                <div class="cat-card-body">
                    <div class="cat-card-title"><a href="threadlist.php?catid=<?php echo $id; ?>"><?php echo $cat; ?></a></div>
                    <p class="cat-card-text"><?php echo $desc; ?>...</p>
                    <a href="threadlist.php?catid=<?php echo $id; ?>" class="btn btn-primary w-100">View Threads </a>
                </div>
            </div>
        </div>
        <?php endwhile; ?>
    </div>
</div>

<?php include 'partials/_footer.php'; ?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
    new bootstrap.Carousel(document.querySelector('#mainCarousel'), { interval: 3500, ride: 'carousel' });
</script>
</body>
</html>
