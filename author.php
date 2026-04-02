<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>




    <?php include 'partials/_header.php'; ?>
    <?php include 'partials/_dbconnect.php'; ?>



    <?php
    if (isset($_GET['id'])) {
        $id = (int)$_GET['id'];

        $sql = "SELECT * FROM `user` WHERE sno=$id";
        $result = mysqli_query($conn, $sql);

        if ($result && mysqli_num_rows($result) > 0) {

            $row = mysqli_fetch_assoc($result);
            $name = $row['user_name'];
            $email = $row['user_email'];
            $password = $row['user_pass'];
            $timestamp = date('d M Y, h:i A', strtotime($row['timestamp']));
        } else {
            echo "User not found";
        }
    } else {
        echo "ID missing in URL";
    }


    ?>

    <div class="container my-4 fade-up">
        <div class="hero-section">
            <span class="badge-cat">Thread</span>
            <h1 class="mt-3"><?php echo $name; ?></h1>
            <p class="mt-2"><?php echo $email; ?></p>
            <hr style="border-color:#cdd5f8; margin:1.2rem 0;">
            <div class="d-flex align-items-center gap-3">
                <img src="images/user-default.jpg"
                    style="width:36px;height:36px;border-radius:50%;object-fit:cover;border:2px solid #c7d2fe;"
                    alt="user avatar">
                <span class="small text-muted">
                    Posted by <strong style="color:var(--primary)"><?php echo $timestamp; ?></strong>

                </span>
            </div>
        </div>
    </div>




</body>

</html>