<?php
session_start();
include "config.php";

/* ================= LOGIN CHECK ================= */

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}

/* ================= USER DETAILS ================= */

$user_id = $_SESSION['user_id'];

$fullname = $_SESSION['fullname'];

$department = $_SESSION['department'];

$role = $_SESSION['role'];

/* ================= FILTER REPORTS ================= */

/*
ADMIN:
can select any department

MEMBER:
can ONLY see his/her own department
*/

$where = "";

/* MEMBER FILTER */

if($role != "admin"){

    $where = "
    WHERE department='$department'
    ";
}

/* ADMIN FILTER */

if($role == "admin" && isset($_GET['department'])){

    $selected_department =
    mysqli_real_escape_string(
        $conn,
        $_GET['department']
    );

    if($selected_department != ""){

        $where = "
        WHERE department='$selected_department'
        ";
    }
}

/* ================= GET REPORTS ================= */

$reports = $conn->query("

SELECT *
FROM reports

$where

ORDER BY id DESC

");

/* ================= GET DEPARTMENTS ================= */

$departments = $conn->query("
SELECT *
FROM departments
ORDER BY department_name ASC
");

?>

<!DOCTYPE html>
<html>
<head>

<title>Department Reports</title>

<link
href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css"
rel="stylesheet">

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

Department Reports

</h2>

<?php if($role == "admin"){ ?>

<a href="admin_dashboard.php"
class="btn btn-success">

Dashboard

</a>

<?php }else{ ?>

<a href="dashboard.php"
class="btn btn-success">

Dashboard

</a>

<?php } ?>

</div>

<!-- ================= ADMIN FILTER ================= -->

<?php if($role == "admin"){ ?>

<form method="GET" class="row mb-4">

<div class="col-md-10">

<select
name="department"
class="form-control">

<option value="">
Select Department Report
</option>

<?php while($dept = $departments->fetch_assoc()){ ?>

<option
value="<?= $dept['department_name'] ?>">

<?= $dept['department_name'] ?>

</option>

<?php } ?>

</select>

</div>

<div class="col-md-2">

<button
class="btn btn-success w-100">

Generate

</button>

</div>

</form>

<?php } ?>

<!-- ================= MEMBER NOTICE ================= -->

<?php if($role != "admin"){ ?>

<div class="alert alert-info">

You are viewing reports for:

<b><?= $department ?></b>

department only.

</div>

<?php } ?>

<!-- ================= REPORT TABLE ================= -->

<table class="table table-bordered table-hover">

<thead>

<tr>

<th>ID</th>

<th>Member</th>

<th>Department</th>

<th>Activity</th>

<th>Date</th>

</tr>

</thead>

<tbody>

<?php

if($reports && $reports->num_rows > 0){

while($row = $reports->fetch_assoc()){

?>

<tr>

<td>

<?= $row['id'] ?>

</td>

<td>

<?= $row['fullname'] ?>

</td>

<td>

<?= $row['department'] ?>

</td>

<td>

<?= $row['activity'] ?>

</td>

<td>

<?= $row['created_at'] ?>

</td>

</tr>

<?php

}

}else{

?>

<tr>

<td colspan="5" class="text-center">

No reports found

</td>

</tr>

<?php } ?>

</tbody>

</table>

</div>

</body>
</html>