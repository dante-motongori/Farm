<?php
session_start();
include "config.php";

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}

if($_SESSION['role'] != "admin"){
    echo "Access Denied";
    exit();
}

$records = $conn->query("
SELECT * FROM finance_records
ORDER BY id DESC
");

$payments = $conn->query("
SELECT * FROM salary_payments
ORDER BY id DESC
");

$penalties = $conn->query("
SELECT * FROM penalties
ORDER BY id DESC
");
?>

<!DOCTYPE html>
<html>
<head>

<title>Finance Reports</title>

<link
href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css"
rel="stylesheet">

<style>

body{
background:#f4fff4;
font-family:Arial;
padding:30px;
}

.box{
background:white;
padding:25px;
border-radius:20px;
margin-bottom:30px;
box-shadow:0px 5px 15px rgba(0,0,0,0.1);
}

.table th{
background:#198754;
color:white;
}

</style>

</head>

<body>

<div class="box">

<h2 class="text-success">
Finance Reports
</h2>

<a href="admin_dashboard.php"
class="btn btn-success mb-3">
Dashboard
</a>

<table class="table table-bordered">

<tr>
<th>Type</th>
<th>Department</th>
<th>Amount</th>
<th>Description</th>
<th>Date</th>
</tr>

<?php while($r = $records->fetch_assoc()){ ?>

<tr>

<td><?= $r['record_type'] ?></td>
<td><?= $r['department'] ?></td>
<td><?= $r['amount'] ?></td>
<td><?= $r['description'] ?></td>
<td><?= $r['record_date'] ?></td>

</tr>

<?php } ?>

</table>

</div>

</body>
</html>