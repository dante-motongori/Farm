<?php
session_start();
include "config.php";

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}

/* CHECK ADMIN */
if($_SESSION['role'] != "admin"){
    header("Location: dashboard.php");
    exit();
}

/* TOTAL MEMBERS */
$members = $conn->query("SELECT * FROM users WHERE role='user'");
$total_members = $members->num_rows;

/* TOTAL CROPS */
$crops = $conn->query("SELECT * FROM crops");
$total_crops = $crops->num_rows;

/* TOTAL DEPARTMENTS */
$departments = $conn->query("
SELECT DISTINCT department FROM users
");
$total_departments = $departments->num_rows;

/* ACTIVE USERS */
$active_users = $conn->query("
SELECT * FROM users
WHERE status='online'
")->num_rows;
?>

<!DOCTYPE html>
<html>
    <head>

        <title>Admin Dashboard</title>

        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

        <link rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

        <style>

            *{
                margin:0;
                padding:0;
                box-sizing:border-box;
            }

            body{
                background:#f4fff4;
                font-family:Arial;
            }

            /* SIDEBAR */

            .sidebar{
                width:250px;
                height:100vh;
                background:#198754;
                position:fixed;
                left:0;
                top:0;
                padding-top:20px;
            }

            .sidebar h2{
                color:white;
                text-align:center;
                margin-bottom:30px;
            }

            .sidebar a{
                display:block;
                color:white;
                padding:15px 25px;
                text-decoration:none;
                transition:0.3s;
                font-size:17px;
            }

            .sidebar a:hover{
                background:white;
                color:#198754;
            }

            .sidebar i{
                margin-right:10px;
            }

            /* MAIN */

            .main-content{
                margin-left:250px;
                padding:25px;
            }

            /* TOPBAR */

            .topbar{
                background:white;
                padding:20px;
                border-radius:15px;
                display:flex;
                justify-content:space-between;
                align-items:center;
                box-shadow:0px 0px 10px rgba(0,0,0,0.1);
                margin-bottom:25px;
            }

            .topbar h4{
                color:#198754;
            }

            /* CARDS */

            .card-box{
                border:none;
                border-radius:20px;
                color:white;
                padding:25px;
                box-shadow:0px 5px 15px rgba(0,0,0,0.1);
                transition:0.3s;
            }

            .card-box:hover{
                transform:translateY(-5px);
            }

            .card-box i{
                font-size:45px;
            }

            .bg1{
                background:linear-gradient(45deg,#198754,#20c997);
            }

            .bg2{
                background:linear-gradient(45deg,#0d6efd,#4dabf7);
            }

            .bg3{
                background:linear-gradient(45deg,#fd7e14,#ffb347);
            }

            .bg4{
                background:linear-gradient(45deg,#dc3545,#ff6b6b);
            }

            /* WEATHER */

            .weather-box{
                background:white;
                padding:25px;
                border-radius:20px;
                margin-top:30px;
                box-shadow:0px 5px 15px rgba(0,0,0,0.1);
            }

            .weather-card{
                border-radius:15px;
                padding:20px;
                color:white;
                text-align:center;
            }

            .w1{
                background:#0d6efd;
            }

            .w2{
                background:#198754;
            }

            .w3{
                background:#fd7e14;
            }

            /* FOREST IMAGE */

            .forest-box{
                margin-top:30px;
            }

            .forest-box img{
                width:100%;
                height:350px;
                object-fit:cover;
                border-radius:20px;
                box-shadow:0px 5px 15px rgba(0,0,0,0.1);
            }

        </style>

    </head>

    <body>

        <!-- SIDEBAR -->
        <div class="sidebar">

            <h2>Smart Farming</h2>

            <a href="admin_dashboard.php">
                <i class="bi bi-speedometer2"></i>
                Dashboard
            </a>

            <a href="admin_add_member.php">
                <i class="bi bi-person-plus-fill"></i>
                Add Member
            </a>

            <a href="admin_members.php">
                <i class="bi bi-people-fill"></i>
                Members
            </a>

            <a href="admin_departments.php">
                <i class="bi bi-diagram-3-fill"></i>
                Departments
            </a>

            <a href="admin_crops.php">
                <i class="bi bi-tree-fill"></i>
                Crops
            </a>

            <a href="admin_livestock.php">
                🐄 Livestock Animals
            </a>

            <a href="admin_irrigation.php">
                <i class="bi bi-droplet-fill"></i>
                Irrigation
            </a>

            <a href="admin_weather.php">
                <i class="bi bi-cloud-sun-fill"></i>
                Weather
            </a>

            <a href="reports.php">
                <i class="bi bi-file-earmark-bar-graph-fill"></i>
                Reports
            </a>

            <a href="finance_reports.php">
                <i class="bi bi-currency-dollar"></i>
                Finance Reports
            </a>

            <a href="logout.php">
                <i class="bi bi-box-arrow-right"></i>
                Logout
            </a>

        </div>

        <!-- MAIN CONTENT -->
        <div class="main-content">

            <!-- TOPBAR -->
            <div class="topbar">

                <h4>
                    Welcome Admin,
                    <?= $_SESSION['fullname']; ?>
                </h4>

                <span>
                    <b>Date:</b>
                    <?= date("d M Y"); ?>
                </span>

            </div>

            <!-- CARDS -->
            <div class="row g-4">

                <div class="col-md-3">

                    <div class="card-box bg1">

                        <div class="d-flex justify-content-between">

                            <div>
                                <h5>Total Members</h5>
                                <h2><?= $total_members ?></h2>
                            </div>

                        <div>
                        <i class="bi bi-people-fill"></i>
                    </div>

                </div>

            </div>

        </div>

        <div class="col-md-3">

            <div class="card-box bg2">

                <div class="d-flex justify-content-between">

                    <div>
                        <h5>Total Crops</h5>
                        <h2><?= $total_crops ?></h2>
                    </div>

                    <div>
                        <i class="bi bi-tree-fill"></i>
                    </div>

                </div>

            </div>

        </div>

        <div class="col-md-3">

            <div class="card-box bg3">

                <div class="d-flex justify-content-between">

                    <div>
                        <h5>Departments</h5>
                        <h2><?= $total_departments ?></h2>
                    </div>

                    <div>
                        <i class="bi bi-building"></i>
                    </div>

                </div>

            </div>

        </div>

        <div class="col-md-3">

            <div class="card-box bg4">

                <div class="d-flex justify-content-between">

                    <div>
                        <h5>Active Users</h5>
                        <h2><?= $active_users ?></h2>
                    </div>

                    <div>
                        <i class="bi bi-check-circle-fill"></i>
                    </div>

                </div>

            </div>

        </div>


        <!-- WEATHER REPORT -->
        <div class="weather-box">

            <h3 class="text-success mb-4">
                Weather Report
            </h3>

            <div class="row">

                <div class="col-md-4">

                    <div class="weather-card w1">

                        <h5>Humidity</h5>

                        <h2>75%</h2>

                    </div>

                </div>

                <div class="col-md-4">

                    <div class="weather-card w2">

                        <h5>Wind Speed</h5>

                        <h2>14 km/h</h2>

                    </div>

                </div>

                <div class="col-md-4">

                    <div class="weather-card w3">

                    <h5>Temperature</h5>

                    <h2>26°C</h2>

                </div>

            </div>

        </div>

        <!-- FOREST IMAGE -->
        <div class="forest-box">

            <img src="https://images.unsplash.com/photo-1448375240586-882707db888b?q=80&w=1400&auto=format&fit=crop"
            alt="Forest">

        </div>

    </body>
</html>