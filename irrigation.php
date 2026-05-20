<?php
session_start();

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}

include "config.php";

/* ================= WEATHER API ================= */

$apiKey = "93af9e3cd888f2afac014e7571cedb10";

$city = "Nairobi";

$url = "https://api.openweathermap.org/data/2.5/weather?q=$city&appid=$apiKey&units=metric";

$response = @file_get_contents($url);

if($response){

    $weather = json_decode($response, true);

    $temp = $weather['main']['temp'] ?? 0;

    $humidity = $weather['main']['humidity'] ?? 0;

    $condition = $weather['weather'][0]['description'] ?? "unknown";

}else{

    $temp = 0;

    $humidity = 0;

    $condition = "API error";
}

$message = "";

/* ================= SMART DECISION ================= */

if(isset($_POST['check'])){

    $crop = $_POST['crop_name'];

    $soil = $_POST['soil_moisture'];

    $pump = "OFF";

    $recommendation = "";

    /* DRY SOIL */
    if($soil < 40){

        $pump = "ON";

        $recommendation =
        "Soil is dry. Irrigation activated.";
    }

    /* RAINY WEATHER */
    if(strpos($condition, "rain") !== false){

        $pump = "OFF";

        $recommendation =
        "Rain detected. Irrigation stopped.";
    }

    /* NORMAL CONDITION */
    if($soil >= 40 &&
       strpos($condition, "rain") === false){

        $pump = "OFF";

        $recommendation =
        "Soil moisture is sufficient.";
    }

    /* SAVE */

    $sql = "INSERT INTO irrigation
    (crop_name, soil_moisture,
    weather_condition, pump_status,
    recommendation)

    VALUES

    ('$crop','$soil','$condition',
    '$pump','$recommendation')";

    if($conn->query($sql)){

        $message = "
        <div class='alert alert-success'>
        Decision saved successfully!
        </div>
        ";

    }else{

        $message = "
        <div class='alert alert-danger'>
        Error saving data!
        </div>
        ";
    }
}

/* HISTORY */

$data = $conn->query("
SELECT * FROM irrigation
ORDER BY id DESC
");
?>

<!DOCTYPE html>
<html>
    <head>

        <title>Smart Irrigation System</title>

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

        </style>

    </head>

    <body>

        <div class="container-box">

            <!-- TOP BUTTONS -->

            <div class="d-flex justify-content-between mb-4">

                <a href="dashboard.php"
                    class="btn btn-success">

                    ← Dashboard

                </a>

                <a href="weather.php"
                    class="btn btn-primary">

                    Weather →

                </a>

            </div>

            <h2 class="text-success">
                SMART IRRUGATION SYSTEM
            </h2>

            <p>

                🌦 Weather:
                <b><?= $condition ?></b>

                |

                🌡 Temp:
                <b><?= $temp ?>°C</b>

                |

                💧 Humidity:
                <b><?= $humidity ?>%</b>

            </p>

            <?= $message ?>

            <!-- FORM -->

            <form method="POST" class="card p-4">

                <label>Crop Name</label>

                <input
                    type="text"
                    name="crop_name"
                    class="form-control"
                    required>

                <label class="mt-3">
                    Soil Moisture (%)
                </label>

                <input
                    type="number"
                    name="soil_moisture"
                    class="form-control"
                    required>

                <button
                    class="btn btn-success mt-3"
                    name="check">

                    Run Smart Irrigation

                </button>

            </form>

            <!-- TABLE -->

            <div class="mt-5">

            <h4>Irrigation History</h4>

            <table class="table table-bordered">

                <tr>

                    <th>Crop</th>
                    <th>Soil</th>
                    <th>Weather</th>
                    <th>Pump</th>
                    <th>Recommendation</th>

                </tr>

                <?php while($row = $data->fetch_assoc()){ ?>

                    <tr>

                        <td><?= $row['crop_name'] ?></td>

                        <td><?= $row['soil_moisture'] ?>%</td>

                        <td><?= $row['weather_condition'] ?></td>

                        <td>

                            <?php

                                if($row['pump_status']=="ON"){

                                    echo "
                                        <span class='badge bg-danger'>
                                            ON
                                        </span>
                                    ";

                                }else{

                                    echo "
                                        <span class='badge bg-success'>
                                            OFF
                                        </span>
                                    ";
                                }

                            ?>

                        </td>

                        <td><?= $row['recommendation'] ?></td>

                    </tr>

                    <?php } ?>

                </table>

            </div>

        </div>

    </body>
</html>