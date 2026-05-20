<?php
session_start();
include "config.php";

    if(!isset($_SESSION['user_id']) || $_SESSION['role'] != "admin"){
    header("Location: login.php");
    exit();
    }

    $crops = $conn->query("SELECT * FROM crops ORDER BY id DESC");
?>

<!DOCTYPE html>
<html>
    <head>
        <title>Admin Crops</title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    </head>

    <body class="bg-light">

        <div class="container mt-4">

            <h2 class="text-success">All Crops (Admin View)</h2>

            <a href="admin_dashboard.php" class="btn btn-success mb-3">Back</a>

            <table class="table table-bordered">

                <tr>
                    <th>ID</th>
                    <th>Crop Name</th>
                    <th>Planting Date</th>
                    <th>Harvest Date</th>
                    <th>Status</th>
                </tr>

              <?php while($c = $crops->fetch_assoc()){ ?>

                <tr>
                    <td><?= $c['id'] ?></td>
                    <td><?= $c['crop_name'] ?></td>
                    <td><?= $c['planting_date'] ?></td>
                    <td><?= $c['harvest_date'] ?></td>
                    <td><?= $c['status'] ?></td>
                </tr>

                <?php } ?>

            </table>

        </div>

    </body>
</html>