<?php
session_start();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') exit();

include '_dbconnect.php';

$email    = $_POST['loginEmail'];
$password = $_POST['loginPassword'];

// figure out where index.php is relative to this file
$home = '../index.php';

$result = mysqli_query($conn, "SELECT * FROM user WHERE user_email = '$email'");

if (mysqli_num_rows($result) === 0) {
    $_SESSION['flash'] = ['type' => 'danger', 'msg' => 'No account found with that email address.'];
    header("Location: $home");
    exit();
}

$user = mysqli_fetch_assoc($result);

if (!password_verify($password, $user['user_pass'])) {
    $_SESSION['flash'] = ['type' => 'danger', 'msg' => 'Incorrect password. Please try again.'];
    header("Location: $home");
    exit();
}

$_SESSION['loggedin']  = 'true';
$_SESSION['useremail'] = $email;
$_SESSION['flash']     = ['type' => 'success', 'msg' => "Welcome back, $email!"];
header("Location: $home");
exit();
