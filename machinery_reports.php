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

$userQuery = $conn->query("
SELECT * FROM users
WHERE id='$user_id'
");

$user = $userQuery->fetch_assoc();

$fullname = $user['fullname'] ?? '';

$role = $user['role'] ?? '';

$department = $user['department'] ?? '';

$machinery_section =
$user['machinery_section'] ?? '';

$machinery_role =
$user['machinery_role'] ?? '';

/* ================= ACCESS CONTROL ================= */

if(
    $role != "admin"
    &&
    $department != "Farm Machinery & Maintenance"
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

$message = "";

/* ================= SUBMIT REPORT ================= */

if(isset($_POST['submit_report'])){

    $activity =
    mysqli_real_escape_string(
        $conn,
        $_POST['activity']
    );

    if($activity != ""){

        $insert = $conn->query("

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
            '$machinery_section',
            '$machinery_role',
            '$activity',
            NOW()
        )

        ");

        if($insert){

            $message = "

            <div class='alert alert-success'>

            Machinery report submitted successfully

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
}

/* ================= FILTER ================= */

$where = "
WHERE department='Farm Machinery & Maintenance'
";

/* ================= MEMBER VIEW ================= */

if($role != "admin"){

    $where .= "
    AND fullname='$fullname'
    ";
}

/* ================= ADMIN FILTER ================= */

if($role == "admin"){

    if(isset($_GET['member'])
    && $_GET['member'] != ""){

        $member =
        mysqli_real_escape_string(
            $conn,
            $_GET['member']
        );

        $where .= "
        AND fullname='$member'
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

/* ================= MACHINERY MEMBERS ================= */

$members = $conn->query("

SELECT *
FROM users

WHERE department='Farm Machinery & Maintenance'

ORDER BY fullname ASC

");

?>

<!DOCTYPE html>
<html>
<head>

<title>Machinery Reports</title>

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

.top-box{
display:flex;
justify-content:space-between;
align-items:center;
margin-bottom:20px;
}

.card-box{
background:#198754;
color:white;
padding:20px;
border-radius:15px;
margin-bottom:20px;
}

textarea{
resize:none;
}

</style>

</head>

<body>

<div class="container-box">

<div class="top-box">

<h2 class="text-success">

🚜 Machinery Reports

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

<?= $message ?>

<!-- ================= MEMBER INFO ================= -->

<?php if($role != "admin"){ ?>

<div class="card-box">

<h5>

Department:
<b>
<?= $department ?>
</b>

</h5>

<h5>

Section:
<b>
<?= $machinery_section ?>
</b>

</h5>

<h5>

Role:
<b>
<?= $machinery_role ?>
</b>

</h5>

</div>

<?php } ?>

<!-- ================= REPORT FORM ================= -->

<?php if($role != "admin"){ ?>

<div class="card p-4 shadow border-0 mb-4">

<h4 class="text-success mb-3">

Submit Machinery Report

</h4>

<form method="POST">

<label class="mb-2">

Describe today's machinery work

</label>

<textarea
name="activity"
class="form-control mb-3"
rows="5"
required></textarea>

<button
type="submit"
name="submit_report"
class="btn btn-success">

Submit Report

</button>

</form>

</div>

<?php } ?>

<!-- ================= ADMIN FILTER ================= -->

<?php if($role == "admin"){ ?>

<form method="GET" class="row mb-4">

<div class="col-md-10">

<select
name="member"
class="form-control">

<option value="">
All Machinery Members
</option>

<?php while($m = $members->fetch_assoc()){ ?>

<option
value="<?= $m['fullname'] ?>">

<?= $m['fullname'] ?>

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

<!-- ================= REPORT TABLE ================= -->

<table class="table table-bordered table-hover">

<thead>

<tr>

<th>ID</th>

<th>Member</th>

<th>Department</th>

<th>Section</th>

<th>Role</th>

<th>Report</th>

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

<?= $row['machinery_section'] ?>

</td>

<td>

<?= $row['machinery_role'] ?>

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

<td colspan="7"
class="text-center text-danger">

No machinery reports found

</td>

</tr>

<?php } ?>

</tbody>

</table>

</div>

</body>
</html>