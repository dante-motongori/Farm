<?php
session_start();
include "config.php";

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}

$members = $conn->query("
SELECT fullname,email,gender,department
FROM users
ORDER BY id ASC
");
?>

<!DOCTYPE html>
<html>
    <head>
        <title>Members</title>

        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

        <style>

            body{
                background:#f4fff4;
                font-family:Arial;
            }

            .container-box{
                width:95%;
                margin:30px auto;
                background:white;
                padding:25px;
                border-radius:18px;
                box-shadow:0px 5px 15px rgba(0,0,0,0.1);
            }

            .table th{
                background:#198754;
                color:white;
            }

        </style>

    </head>

    <body>

        <div class="container-box">

            <div class="d-flex justify-content-between mb-4">

                <h2 class="text-success">
                    System Members
                </h2>

                <a href="dashboard.php"
                    class="btn btn-success">
                    Dashboard
                </a>

            </div>

            <table class="table table-bordered table-hover">

                <thead>

                    <tr>

                        <th>Full Name</th>
                        <th>Email</th>
                        <th>Gender</th>
                        <th>Department</th>

                    </tr>

                </thead>

                <tbody>

                    <?php

                        while($row = $members->fetch_assoc()){

                            echo "
                                <tr>

                                    <td>".$row['fullname']."</td>
                                    <td>".$row['email']."</td>
                                    <td>".$row['gender']."</td>
                                    <td>".$row['department']."</td>

                                </tr>
                            ";

                        }
                    ?>

                </tbody>

            </table>

        </div>

    </body>
</html>