<?php
session_start();
include "config.php";

/* ================= ADMIN CHECK ================= */

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}

if($_SESSION['role'] != "admin"){
    header("Location: dashboard.php");
    exit();
}

$message = "";

/* ================= ADD DEPARTMENT ================= */

if(isset($_POST['add_department'])){

    $department_name = trim($_POST['department_name']);

    /* CHECK DUPLICATE */

    $check = $conn->query("
    SELECT * FROM departments
    WHERE department_name='$department_name'
    ");

    if($check->num_rows > 0){

        $message = "

        <div class='alert alert-danger'>

        Department already exists!

        </div>

        ";

    }else{

        $insert = $conn->query("
        INSERT INTO departments(department_name)
        VALUES('$department_name')
        ");

        if($insert){

            $message = "

            <div class='alert alert-success'>

            Department added successfully.

            </div>

            ";
        }
    }
}

/* ================= DELETE DEPARTMENT ================= */

if(isset($_GET['delete'])){

    $id = $_GET['delete'];

    /* GET DEPARTMENT NAME */

    $dept = $conn->query("
    SELECT * FROM departments
    WHERE id='$id'
    ");

    $deptData = $dept->fetch_assoc();

    $department_name = $deptData['department_name'];

    /* DELETE DEPARTMENT */

    $conn->query("
    DELETE FROM departments
    WHERE id='$id'
    ");

    /* OPTIONAL:
    REMOVE DEPARTMENT FROM USERS */

    $conn->query("
    UPDATE users
    SET department=''
    WHERE department='$department_name'
    ");

    header("Location: admin_departments.php");
    exit();
}

/* ================= UPDATE DEPARTMENT ================= */

if(isset($_POST['update_department'])){

    $id = $_POST['id'];

    $new_department = trim($_POST['department_name']);

    /* GET OLD NAME */

    $old = $conn->query("
    SELECT * FROM departments
    WHERE id='$id'
    ");

    $oldData = $old->fetch_assoc();

    $old_department = $oldData['department_name'];

    /* UPDATE DEPARTMENT TABLE */

    $conn->query("
    UPDATE departments
    SET department_name='$new_department'
    WHERE id='$id'
    ");

    /* UPDATE USERS TABLE */

    $conn->query("
    UPDATE users
    SET department='$new_department'
    WHERE department='$old_department'
    ");

    $message = "

    <div class='alert alert-success'>

    Department updated successfully.

    </div>

    ";
}

/* ================= FETCH DEPARTMENTS ================= */

$departments = $conn->query("
SELECT * FROM departments
ORDER BY id ASC
");
?>

<!DOCTYPE html>
<html>
<head>

<title>Departments</title>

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
Departments Management
</h2>

<a href="admin_dashboard.php"
class="btn btn-success">

← Dashboard

</a>

</div>

<?= $message ?>

<!-- ================= ADD FORM ================= -->

<form method="POST" class="row mb-4">

<div class="col-md-10">

<input
type="text"
name="department_name"
class="form-control"
placeholder="Enter Department Name"
required>

</div>

<div class="col-md-2">

<button
type="submit"
name="add_department"
class="btn btn-success w-100">

Add

</button>

</div>

</form>

<!-- ================= TABLE ================= -->

<table class="table table-bordered table-hover">

<thead>

<tr>

<th>ID</th>
<th>Department</th>
<th>Total Members</th>
<th>Actions</th>

</tr>

</thead>

<tbody>

<?php

while($row = $departments->fetch_assoc()){

    $department = $row['department_name'];

    $count = $conn->query("
    SELECT * FROM users
    WHERE department='$department'
    ")->num_rows;

?>

<tr>

<td><?= $row['id'] ?></td>

<td><?= $department ?></td>

<td><?= $count ?></td>

<td>

<a href="department_members.php?department=<?= $department ?>"
class="btn btn-primary btn-sm">

View Members

</a>

<a href="admin_departments.php?delete=<?= $row['id'] ?>"
class="btn btn-danger btn-sm"
onclick="return confirm('Delete department?')">

Delete

</a>

</td>

</tr>

<!-- ================= UPDATE FORM ================= -->

<tr>

<td colspan="4">

<form method="POST" class="row">

<input
type="hidden"
name="id"
value="<?= $row['id'] ?>">

<div class="col-md-9">

<input
type="text"
name="department_name"
value="<?= $department ?>"
class="form-control"
required>

</div>

<div class="col-md-3">

<button
type="submit"
name="update_department"
class="btn btn-warning w-100">

Update Name

</button>

</div>

</form>

</td>

</tr>

<?php } ?>

</tbody>

</table>

</div>

</body>
</html>