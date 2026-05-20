<?php
session_start();

if(!isset($_SESSION['user_id']) || $_SESSION['role'] != "admin"){
    header("Location: login.php");
    exit();
}

$apiKey = "93af9e3cd888f2afac014e7571cedb10";
$city = "Nairobi";

$url = "https://api.openweathermap.org/data/2.5/weather?q=$city&appid=$apiKey&units=metric";

$data = file_get_contents($url);
$w = json_decode($data, true);

$temp = $w['main']['temp'];
$humidity = $w['main']['humidity'];
$desc = $w['weather'][0]['description'];
?>

<!DOCTYPE html>
<html>
    <head>
        <title>Admin Weather</title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    </head>

    <body class="bg-light">

        <div class="container mt-4">

            <h2 class="text-success">Live Weather (Admin View)</h2>

            <a href="admin_dashboard.php" class="btn btn-success mb-3">Back</a>

            <div class="row">

                <div class="col-md-4"><div class="card p-3">Temp: <?= $temp ?>°C</div></div>
                <div class="col-md-4"><div class="card p-3">Humidity: <?= $humidity ?>%</div></div>
                <div class="col-md-4"><div class="card p-3">Condition: <?= $desc ?></div></div>

            </div>

        </div>

    </body>
</html>