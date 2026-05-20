<?php
session_start();
include "config.php";

if(isset($_SESSION['user_id'])){

    $conn->query("
    UPDATE users
    SET status='offline'
    WHERE id=".$_SESSION['user_id']."
    ");
}

session_destroy();

header("Location: login.php");
exit();
?>