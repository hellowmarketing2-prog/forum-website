<?php
session_start();
include '_dbconnect.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') exit();

$email  = $_POST['signupemail'];
$name   = $_POST['signupusername'];
$pass   = $_POST['signuppassword'];
$cpass  = $_POST['signupcpassword'];
$username  = $_POST['signupusername'];

// check if this email is already registered
$check = mysqli_query($conn, "SELECT sno FROM user WHERE user_email = '$email'");
if (mysqli_num_rows($check) > 0) {
    $_SESSION['flash'] = ['type' => 'danger', 'msg' => 'This email is already registered. Try logging in.'];
    header('Location: ../index.php');
    exit();
}

if ($pass !== $cpass) {
    $_SESSION['flash'] = ['type' => 'danger', 'msg' => 'Passwords do not match. Please try again.'];
    header('Location: ../index.php');
    exit();
}

$hash = password_hash($pass, PASSWORD_DEFAULT);
$sql  = "INSERT INTO user (sno, user_email, user_pass, user_name, timestamp)
         VALUES (NULL, '$email', '$hash', '$username', current_timestamp())";

if (mysqli_query($conn, $sql)) {
    $_SESSION['loggedin']  = 'true';
    $_SESSION['useremail'] = $email;
    $_SESSION['flash']     = ['type' => 'success', 'msg' => "Welcome to iDiscuss, $username! Your account is ready."];
    header('Location: ../index.php');
} else {
    $_SESSION['flash'] = ['type' => 'danger', 'msg' => 'Something went wrong. Please try again.'];
    header('Location: ../index.php');
}
exit();
