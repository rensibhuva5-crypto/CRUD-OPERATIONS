<?php
session_start();
if (empty($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}
?>

<?php include("header.php");?>

<?php include("footer.php");?>