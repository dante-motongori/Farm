<?php
session_start();
include "config.php";

if(!isset($_SESSION['user_id']) || $_SESSION['role'] != "admin"){
    header("Location: login.php");
    exit();
}

$data = $conn->query("SELECT * FROM irrigation ORDER BY id DESC");
?>

<!DOCTYPE html>
<html>
    <head>
        <title>Admin Irrigation</title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    </head>

    <body class="bg-light">

        <div class="container mt-4">

            <h2 class="text-success">Irrigation Records</h2>

            <a href="admin_dashboard.php" class="btn btn-success mb-3">Back</a>

            <table class="table table-bordered">

                <tr>
                    <th>Crop</th>
                    <th>Soil</th>
                    <th>Weather</th>
                    <th>Pump</th>
                    <th>Recommendation</th>
                </tr>

                <?php while($r = $data->fetch_assoc()){ ?>

                <tr>
                    <td><?= $r['crop_name'] ?></td>
                    <td><?= $r['soil_moisture'] ?>%</td>
                    <td><?= $r['weather_condition'] ?></td>
                    <td><?= $r['pump_status'] ?></td>
                    <td><?= $r['recommendation'] ?></td>
                </tr>

                <?php } ?>

            </table>

        </div>

    </body>
</html>