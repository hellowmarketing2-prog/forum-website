<?php
session_start();
session_unset();
session_destroy();

session_start();
$_SESSION['flash'] = ['type' => 'success', 'msg' => 'You have been logged out. See you next time!'];
header('Location: ../index.php');
exit();
?>