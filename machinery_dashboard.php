<?php
session_start();
include "config.php";

/* ================= LOGIN ================= */

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}

/* ================= USER ================= */

$user_id = $_SESSION['user_id'];

$user = $conn->query("

SELECT *
FROM users
WHERE id='$user_id'

")->fetch_assoc();

/* ================= ACCESS ================= */

if(
$user['department']
!=
"Farm Machinery & Maintenance"
){

    echo "
    <div style='padding:40px;
    color:red;
    font-family:Arial;'>

    Access Denied

    </div>
    ";

    exit();
}

/* ================= USER DETAILS ================= */

$fullname = $user['fullname'];

$section = $user['machinery_section'];

$role = $user['machinery_role'];

$message = "";

/* ================= TOTAL REPORTS ================= */

$total_reports = 0;

$count = $conn->query("

SELECT *
FROM reports

WHERE fullname='$fullname'
AND department='Farm Machinery & Maintenance'

");

if($count){

    $total_reports = $count->num_rows;
}

/* ================= SAVE REPORT ================= */

if(isset($_POST['submit_report'])){

    $report = mysqli_real_escape_string(
        $conn,
        $_POST['report']
    );

    $date = date("Y-m-d H:i:s");

    $save = $conn->query("

    INSERT INTO reports
    (
        fullname,
        department,
        machinery_section,
        machinery_role,
        activity,
        created_at
    )

    VALUES
    (
        '$fullname',
        'Farm Machinery & Maintenance',
        '$section',
        '$role',
        '$report',
        '$date'
    )

    ");

    if($save){

        $message = "

        <div class='alert alert-success'>

        Report submitted successfully

        </div>

        ";

    }else{

        $message = "

        <div class='alert alert-danger'>

        Failed to submit report

        <br><br>

        ".$conn->error."

        </div>

        ";
    }
}

/* ================= MY REPORTS ================= */

$reports = $conn->query("

SELECT *
FROM reports

WHERE fullname='$fullname'
AND department='Farm Machinery & Maintenance'

ORDER BY id DESC

");

?>

<!DOCTYPE html>
<html>
<head>

<title>Machinery Dashboard</title>

<link
href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css"
rel="stylesheet">

<style>

body{
background:#f4fff4;
font-family:Arial;
margin:0;
padding:0;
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

/* ================= MAIN CONTENT ================= */

.main-content{
margin-left:250px;
padding:30px;
}

/* ================= CONTAINER ================= */

.container-box{
background:white;
padding:30px;
border-radius:20px;
box-shadow:0px 5px 15px rgba(0,0,0,0.1);
}

/* ================= CARDS ================= */

.card-box{
padding:25px;
border-radius:20px;
color:white;
}

.bg1{
background:#198754;
}

.bg2{
background:#0d6efd;
}

.bg3{
background:#fd7e14;
}

/* ================= TABLE ================= */

.table th{
background:#198754;
color:white;
}

textarea{
resize:none;
}

</style>

</head>

<body>

<!-- ================= SIDEBAR ================= -->

<div class="sidebar">

<h2>
Smart Farming
</h2>

<a href="machinery_dashboard.php">
🚜 Machinery Dashboard
</a>

<a href="weather.php">
🌦 Weather
</a>

<a href="machinery_reports.php">
📑 Department Reports
</a>

<a href="logout.php">
🚪 Logout
</a>

</div>

<!-- ================= MAIN CONTENT ================= -->

<div class="main-content">

<div class="container-box">

<div class="d-flex justify-content-between mb-4">

<h2 class="text-success">

🚜 Machinery Dashboard

</h2>

</div>

<?= $message ?>

<!-- ================= CARDS ================= -->

<div class="row mb-4">

<div class="col-md-4">

<div class="card-box bg1">

<h5>
Section
</h5>

<h4>
<?= $section ?>
</h4>

</div>

</div>

<div class="col-md-4">

<div class="card-box bg2">

<h5>
Role
</h5>

<h4>
<?= $role ?>
</h4>

</div>

</div>

<div class="col-md-4">

<div class="card-box bg3">

<h5>
My Reports
</h5>

<h3>
<?= $total_reports ?>
</h3>

</div>

</div>

</div>

<!-- ================= REPORT FORM ================= -->

<div class="card p-4 shadow border-0 mb-5">

<h4 class="mb-3">

Submit Daily Report

</h4>

<form method="POST">

<textarea
name="report"
class="form-control mb-3"
rows="5"
placeholder="Write your daily machinery activity..."
required></textarea>

<button
type="submit"
name="submit_report"
class="btn btn-success">

Submit Report

</button>

</form>

</div>

<!-- ================= REPORTS TABLE ================= -->

<h4 class="mb-3">

My Submitted Reports

</h4>

<table class="table table-bordered table-hover">

<thead>

<tr>

<th>ID</th>
<th>Activity</th>
<th>Section</th>
<th>Role</th>
<th>Date</th>

</tr>

</thead>

<tbody>

<?php

if($reports && $reports->num_rows > 0){

while($row = $reports->fetch_assoc()){

?>

<tr>

<td><?= $row['id'] ?></td>

<td><?= $row['activity'] ?></td>

<td><?= $row['machinery_section'] ?></td>

<td><?= $row['machinery_role'] ?></td>

<td><?= $row['created_at'] ?></td>

</tr>

<?php

}

}else{

?>

<tr>

<td colspan="5" class="text-center text-danger">

No reports submitted

</td>

</tr>

<?php } ?>

</tbody>

</table>

</div>

</div>

</body>
</html>