<?php
session_start();
include "config.php";

/* ================= LOGIN CHECK ================= */

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}

/* MACHINERY REDIRECT */

if($_SESSION['department']
== "Farm Machinery & Maintenance"){

    header("Location: machinery_dashboard.php");
    exit();
}

/* ================= USER DATA ================= */

$user_id = $_SESSION['user_id'];

$userQuery = $conn->query("
SELECT * FROM users
WHERE id='$user_id'
");

$user = $userQuery->fetch_assoc();

$fullname = $user['fullname'] ?? '';

$department = $user['department'] ?? '';

$animal = $user['animal'] ?? '';

/* ================= MACHINERY ================= */

$machinery_section =
$user['machinery_section'] ?? '';

$machinery_role =
$user['machinery_role'] ?? '';

/* ================= COUNTS ================= */

$total_crops = 0;

if($department == "Crop Production"){

    $cropQuery = $conn->query("
    SELECT * FROM crops
    WHERE added_by='$fullname'
    ");

    if($cropQuery){
        $total_crops = $cropQuery->num_rows;
    }
}

/* ================= MACHINERY REPORTS COUNT ================= */

$total_machinery_reports = 0;

if($department == "Farm Machinery & Maintenance"){

    $reportQuery = $conn->query("
    SELECT * FROM reports
    WHERE fullname='$fullname'
    AND department='Farm Machinery & Maintenance'
    ");

    if($reportQuery){
        $total_machinery_reports =
        $reportQuery->num_rows;
    }
}

?>

<!DOCTYPE html>
<html>
<head>

<title>Dashboard</title>

<link
href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css"
rel="stylesheet">

<style>

body{
background:#f4fff4;
font-family:Arial;
}

/* ================= SIDEBAR ================= */

.sidebar{
width:250px;
height:100vh;
background:#198754;
position:fixed;
left:0;
top:0;
padding-top:20px;
overflow:auto;
}

.sidebar h2{
color:white;
text-align:center;
margin-bottom:30px;
font-weight:bold;
}

.sidebar a{
display:block;
color:white;
padding:15px 25px;
text-decoration:none;
transition:0.3s;
font-size:16px;
}

.sidebar a:hover{
background:white;
color:#198754;
}

/* ================= MAIN ================= */

.main-content{
margin-left:250px;
padding:30px;
}

/* ================= TOPBAR ================= */

.topbar{
background:white;
padding:20px;
border-radius:15px;
box-shadow:0px 5px 15px rgba(0,0,0,0.1);
}

/* ================= CARDS ================= */

.card-box{
border-radius:20px;
padding:25px;
color:white;
box-shadow:0px 5px 15px rgba(0,0,0,0.1);
margin-bottom:20px;
}

.bg1{
background:#198754;
}

.bg2{
background:#0d6efd;
}

.bg3{
background:#dc3545;
}

.bg4{
background:#fd7e14;
}

.card{
border-radius:20px;
}

</style>

</head>

<body>

<!-- ================= SIDEBAR ================= -->

<div class="sidebar">

<h2>
Smart Farming
</h2>

<a href="dashboard.php">
🏠 Dashboard
</a>

<!-- ================= CROP PRODUCTION ================= -->

<?php if($department == "Crop Production"){ ?>

<a href="crops.php">
🌽 Crops
</a>

<a href="weather.php">
🌦 Weather
</a>

<a href="irrigation.php">
💧 Irrigation
</a>

<a href="reports.php">
📑 Reports
</a>

<?php } ?>

<!-- ================= LIVESTOCK ================= -->

<?php if($department == "Livestock Production"){ ?>

<a href="livestock.php">
🐄 Livestock
</a>

<a href="weather.php">
🌦 Weather
</a>

<a href="reports.php">
📑 Reports
</a>

<?php } ?>

<!-- ================= MACHINERY ================= -->

<?php if($department == "Farm Machinery & Maintenance"){ ?>

<a href="machinery_dashboard.php">
🚜 Machinery Dashboard
</a>

<a href="machinery_reports.php">
📑 Machinery Reports
</a>

<?php } ?>

<!-- ================= SOIL & IRRIGATION ================= -->

<?php if($department == "Soil & Irrigation"){ ?>

<a href="irrigation.php">
💧 Irrigation
</a>

<a href="weather.php">
🌦 Weather
</a>

<?php } ?>

<!-- ================= FINANCE ================= -->
<?php if($department == "Finance"){ ?>

<a href="finance.php">
💰 Finance Dashboard
</a>

<a href="finance_reports.php">
📑 Finance Reports
</a>

<?php } ?>

<!-- ================= SECURITY ================= -->

<?php if($department == "Security"){ ?>

<a href="security.php">
🔒 Security
</a>

<?php } ?>

<a href="logout.php">
🚪 Logout
</a>

</div>

<!-- ================= MAIN CONTENT ================= -->

<div class="main-content">

<!-- ================= TOPBAR ================= -->

<div class="topbar">

<h3 class="text-success">

Welcome,
<?= $fullname ?>

</h3>

<p>

Department:
<b><?= $department ?></b>

</p>

<!-- ================= LIVESTOCK ================= -->

<?php if($department == "Livestock Production"){ ?>

<p>

Assigned Animal:
<b><?= $animal ?></b>

</p>

<?php } ?>

<!-- ================= MACHINERY ================= -->

<?php if($department == "Farm Machinery & Maintenance"){ ?>

<p>

Machinery Section:
<b>

<?= $machinery_section != "" ? $machinery_section : "Not Assigned" ?>

</b>

</p>

<p>

Assigned Role:
<b>

<?= $machinery_role != "" ? $machinery_role : "Not Assigned" ?>

</b>

</p>

<?php } ?>

</div>

<!-- ================= DASHBOARD CARDS ================= -->

<div class="row mt-4">

<div class="col-md-4">

<div class="card-box bg1">

<h4>
Department
</h4>

<h3>
<?= $department ?>
</h3>

</div>

</div>

<div class="col-md-4">

<div class="card-box bg2">

<h4>
Status
</h4>

<h3>
Active
</h3>

</div>

</div>

<!-- ================= CROP CARD ================= -->

<?php if($department == "Crop Production"){ ?>

<div class="col-md-4">

<div class="card-box bg3">

<h4>
My Crops
</h4>

<h1>
<?= $total_crops ?>
</h1>

</div>

</div>

<?php } ?>

<!-- ================= MACHINERY CARD ================= -->

<?php if($department == "Farm Machinery & Maintenance"){ ?>

<div class="col-md-4">

<div class="card-box bg4">

<h4>
My Reports
</h4>

<h1>
<?= $total_machinery_reports ?>
</h1>

</div>

</div>

<?php } ?>

</div>

<!-- ================= DEPARTMENT PANELS ================= -->

<div class="row mt-5">

<!-- ================= CROP ================= -->

<?php if($department == "Crop Production"){ ?>

<div class="col-md-6 mb-4">

<div class="card p-4 shadow border-0">

<h3 class="text-success">
🌽 Crop Production
</h3>

<p>
Manage crops, irrigation,
weather and reports.
</p>

<a href="crops.php"
class="btn btn-success">

Open Department

</a>

</div>

</div>

<?php } ?>

<!-- ================= LIVESTOCK ================= -->

<?php if($department == "Livestock Production"){ ?>

<div class="col-md-6 mb-4">

<div class="card p-4 shadow border-0">

<h3 class="text-primary">
🐄 Livestock Production
</h3>

<p>
Manage livestock activities,
feeding and reports.
</p>

<a href="livestock.php"
class="btn btn-primary">

Open Department

</a>

</div>

</div>

<?php } ?>

<!-- ================= MACHINERY ================= -->

<?php if($department == "Farm Machinery & Maintenance"){ ?>

<div class="col-md-6 mb-4">

<div class="card p-4 shadow border-0">

<h3 class="text-warning">
🚜 Machinery & Maintenance
</h3>

<p>
Manage machinery activities
and submit machinery reports.
</p>

<p>

<b>Section:</b>
<?= $machinery_section ?>

</p>

<p>

<b>Role:</b>
<?= $machinery_role ?>

</p>

<a href="machinery_dashboard.php"
class="btn btn-warning text-white">

Open Machinery Department

</a>

</div>

</div>

<?php } ?>

<!-- ================= IRRIGATION ================= -->

<?php if($department == "Soil & Irrigation"){ ?>

<div class="col-md-6 mb-4">

<div class="card p-4 shadow border-0">

<h3 class="text-info">
💧 Soil & Irrigation
</h3>

<p>
Manage irrigation and
weather monitoring.
</p>

<a href="irrigation.php"
class="btn btn-info text-white">

Open Department

</a>

</div>

</div>

<?php } ?>

</div>

</div>

</body>
</html>