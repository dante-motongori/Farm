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

if(!$user){
    session_destroy();
    header("Location: login.php");
    exit();
}

$role = $user['role'];
$department = $user['department'];

/* ================= ACCESS ================= */

if(
$department != "Finance"
&&
$role != "admin"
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

/* ================= DATA ================= */

$sales = $conn->query("
SELECT *
FROM finance_sales
ORDER BY id DESC
");

$expenses = $conn->query("
SELECT *
FROM finance_expenses
ORDER BY id DESC
");

$salary = $conn->query("
SELECT *
FROM salary_payments
ORDER BY id DESC
");

$penalties = $conn->query("
SELECT *
FROM finance_penalties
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
margin:0;
background:#f4fff4;
font-family:Arial;
}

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
padding:15px 25px;
color:white;
text-decoration:none;
transition:0.3s;
}

.sidebar a:hover{
background:white;
color:#198754;
}

.main-content{
margin-left:250px;
padding:30px;
}

.card-box{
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

<!-- SIDEBAR -->

<div class="sidebar">

<h2>
Smart Farming
</h2>

<?php if($role == "admin"){ ?>

<a href="admin_dashboard.php">
🏠 Admin Dashboard
</a>

<?php } ?>

<?php if($department == "Finance"){ ?>

<a href="finance.php">
💰 Finance Dashboard
</a>

<?php } ?>

<a href="finance_reports.php">
📑 Finance Reports
</a>

<a href="logout.php">
🚪 Logout
</a>

</div>

<!-- MAIN -->

<div class="main-content">

<h2 class="text-success mb-4">

📑 Finance Reports

</h2>

<!-- SALES -->

<div class="card-box">

<h4 class="mb-3">
💵 Sales Reports
</h4>

<table class="table table-bordered">

<thead>

<tr>

<th>ID</th>
<th>Amount</th>
<th>Source</th>
<th>Department</th>
<th>Date</th>

</tr>

</thead>

<tbody>

<?php
if($sales && $sales->num_rows > 0){

while($row = $sales->fetch_assoc()){
?>

<tr>

<td><?= $row['id'] ?></td>

<td>
KES <?= number_format($row['amount'],2) ?>
</td>

<td><?= $row['source'] ?></td>

<td><?= $row['department'] ?></td>

<td><?= $row['created_at'] ?></td>

</tr>

<?php
}

}else{
?>

<tr>

<td colspan="5" class="text-center">
No sales records
</td>

</tr>

<?php } ?>

</tbody>

</table>

</div>

<!-- EXPENSES -->

<div class="card-box">

<h4 class="mb-3">
💸 Expenses Reports
</h4>

<table class="table table-bordered">

<thead>

<tr>

<th>ID</th>
<th>Amount</th>
<th>Reason</th>
<th>Department</th>
<th>Date</th>

</tr>

</thead>

<tbody>

<?php
if($expenses && $expenses->num_rows > 0){

while($row = $expenses->fetch_assoc()){
?>

<tr>

<td><?= $row['id'] ?></td>

<td>
KES <?= number_format($row['amount'],2) ?>
</td>

<td><?= $row['usage_reason'] ?></td>

<td><?= $row['department'] ?></td>

<td><?= $row['created_at'] ?></td>

</tr>

<?php
}

}else{
?>

<tr>

<td colspan="5" class="text-center">
No expense records
</td>

</tr>

<?php } ?>

</tbody>

</table>

</div>

<!-- SALARY -->

<div class="card-box">

<h4 class="mb-3">
👨‍🌾 Salary Payments
</h4>

<table class="table table-bordered">

<thead>

<tr>

<th>ID</th>
<th>Worker</th>
<th>Department</th>
<th>Amount</th>
<th>Payment Date</th>
<th>Paid By</th>

</tr>

</thead>

<tbody>

<?php
if($salary && $salary->num_rows > 0){

while($row = $salary->fetch_assoc()){
?>

<tr>

<td><?= $row['id'] ?></td>

<td><?= $row['employee_name'] ?></td>

<td><?= $row['department'] ?></td>

<td>
KES <?= number_format($row['amount'],2) ?>
</td>

<td><?= $row['payment_date'] ?></td>

<td><?= $row['paid_by'] ?></td>

</tr>

<?php
}

}else{
?>

<tr>

<td colspan="6" class="text-center">
No salary payments
</td>

</tr>

<?php } ?>

</tbody>

</table>

</div>

<!-- PENALTIES -->

<div class="card-box">

<h4 class="mb-3">
⚠ Penalty Reports
</h4>

<table class="table table-bordered">

<thead>

<tr>

<th>ID</th>
<th>Worker</th>
<th>Amount</th>
<th>Reason</th>
<th>Date</th>

</tr>

</thead>

<tbody>

<?php
if($penalties && $penalties->num_rows > 0){

while($row = $penalties->fetch_assoc()){
?>

<tr>

<td><?= $row['id'] ?></td>

<td><?= $row['worker_name'] ?></td>

<td>
KES <?= number_format($row['amount'],2) ?>
</td>

<td><?= $row['reason'] ?></td>

<td><?= $row['created_at'] ?></td>

</tr>

<?php
}

}else{
?>

<tr>

<td colspan="5" class="text-center">
No penalties recorded
</td>

</tr>

<?php } ?>

</tbody>

</table>

</div>

</div>

</body>
</html>