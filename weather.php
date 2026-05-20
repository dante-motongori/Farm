<?php
session_start();

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}

$apiKey = "93af9e3cd888f2afac014e7571cedb10";
$city = "Nairobi";

$url = "https://api.openweathermap.org/data/2.5/weather?q=$city&appid=$apiKey&units=metric";

$data = file_get_contents($url);
$weather = json_decode($data, true);

$temp = $weather['main']['temp'];
$humidity = $weather['main']['humidity'];
$description = $weather['weather'][0]['description'];
$wind = $weather['wind']['speed'];
?>

<!DOCTYPE html>
<html>
    <head>

        <title>Weather</title>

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
                padding:30px;
                border-radius:20px;
                box-shadow:0px 5px 15px rgba(0,0,0,0.1);
            }

            .weather-card{
                border-radius:15px;
                padding:25px;
                color:white;
                text-align:center;
                transition:0.3s;
            }

            .weather-card:hover{
                transform:translateY(-5px);
            }

            .bg1{
                background:#0d6efd;
            }

            .bg2{
                background:#198754;
            }

            .bg3{
                background:#fd7e14;
            }

            .bg4{
                background:#dc3545;
            }

        </style>

    </head>

    <body>

        <div class="container-box">

            <!-- TOP BUTTONS -->
            <div class="d-flex justify-content-between mb-4">

                <a href="dashboard.php" class="btn btn-success">
                    ← Dashboard
                </a>

                <a href="irrigation.php" class="btn btn-primary">
                    Go to Irrigation →
                </a>

            </div>

            <h2 class="text-success mb-4">
                Live Weather - <?= $city ?>
            </h2>

            <div class="row g-4">

                <div class="col-md-3">

                    <div class="weather-card bg1">

                        <h5>Temperature</h5>

                        <h2><?= $temp ?> °C</h2>

                    </div>

                </div>

                <div class="col-md-3">

                    <div class="weather-card bg2">

                        <h5>Humidity</h5>

                        <h2><?= $humidity ?> %</h2>

                    </div>

                </div>

                <div class="col-md-3">

                    <div class="weather-card bg3">

                        <h5>Condition</h5>

                        <h5><?= $description ?></h5>

                    </div>

                </div>

                <div class="col-md-3">

                    <div class="weather-card bg4">

                        <h5>Wind Speed</h5>

                        <h2><?= $wind ?> m/s</h2>

                    </div>

                </div>

            </div>

        </div>

    </body>
</html>