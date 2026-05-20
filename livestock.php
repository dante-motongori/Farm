<?php
session_start();
include "config.php";

/* ================= LOGIN CHECK ================= */

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}

/* ================= DEPARTMENT CHECK ================= */

if($_SESSION['department'] != "Livestock Production"){

    echo "

    <div style='padding:40px;
    font-family:Arial;
    color:red;'>

    Access Denied

    </div>

    ";

    exit();
}

$fullname = $_SESSION['fullname'];

$animal = $_SESSION['animal'];

$department = $_SESSION['department'];

$message = "";

/* ================= SAVE REPORT ================= */

if(isset($_POST['submit_report'])){

    $report = mysqli_real_escape_string(
        $conn,
        $_POST['report']
    );

    /* SAVE TO livestock_reports */

    $conn->query("
    INSERT INTO livestock_reports
    (
        member_name,
        animal_name,
        report
    )

    VALUES
    (
        '$fullname',
        '$animal',
        '$report'
    )
    ");

    /* SAVE TO GENERAL reports */

    $activity = "
    Animal:
    $animal
    | Report:
    $report
    ";

    $conn->query("
    INSERT INTO reports
    (
        fullname,
        department,
        activity
    )

    VALUES
    (
        '$fullname',
        '$department',
        '$activity'
    )
    ");

    $message = "
    <div class='alert alert-success'>
    Report submitted successfully
    </div>
    ";
}

/* ================= VIEW OWN REPORTS ================= */

$my_reports = $conn->query("
SELECT * FROM livestock_reports
WHERE member_name='$fullname'
ORDER BY id DESC
");
?>

<!DOCTYPE html>
<html>
<head>

<title>Livestock Department</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

body{
background:#f4fff4;
font-family:Arial;
}

.container-box{
width:90%;
margin:30px auto;
background:white;
padding:30px;
border-radius:20px;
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
🐄 Livestock Department
</h2>

<div>

<a href="weather.php"
class="btn btn-primary">

🌦 Weather

</a>

<a href="report.php"
class="btn btn-dark">

📄 Department Reports

</a>

<a href="dashboard.php"
class="btn btn-success">

Dashboard

</a>

</div>

</div>

<?= $message ?>

<div class="alert alert-info">

<h5>
Assigned Animal:
<b><?= $animal ?></b>
</h5>

</div>

<!-- REPORT FORM -->

<form method="POST" class="card p-4 mb-5">

<label>
What have you done today?
</label>

<textarea
name="report"
class="form-control mb-3"
rows="5"
required></textarea>

<button
name="submit_report"
class="btn btn-success">

Submit Report

</button>

</form>

<!-- OWN REPORTS -->

<h4 class="mb-3">

My Livestock Reports

</h4>

<table class="table table-bordered table-hover">

<thead>

<tr>

<th>ID</th>

<th>Animal</th>

<th>Report</th>

<th>Date</th>

</tr>

</thead>

<tbody>

<?php

if($my_reports->num_rows > 0){

while($row = $my_reports->fetch_assoc()){

?>

<tr>

<td><?= $row['id'] ?></td>

<td><?= $row['animal_name'] ?></td>

<td><?= $row['report'] ?></td>

<td><?= $row['created_at'] ?></td>

</tr>

<?php

}

}else{

?>

<tr>

<td colspan="4" class="text-center">

No reports available

</td>

</tr>

<?php } ?>

</tbody>

</table>

</div>

</body>
</html>