<?php

$conn = new mysqli("localhost", "root", "", "smart_farming_db");

if($conn->connect_error){
    die("Connection Failed: " . $conn->connect_error);
}

?>