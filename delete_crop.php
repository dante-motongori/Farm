<?php
session_start();
include "config.php";

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

$id = $_GET['id'];

/* CHECK OWNER */
$check = $conn->query("
SELECT * FROM crops
WHERE id=$id AND user_id=$user_id
");

if($check->num_rows > 0){

$conn->query("
DELETE FROM crops
WHERE id=$id
");

}

header("Location: crops.php");
exit();
?>