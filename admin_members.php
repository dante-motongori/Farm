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

/* ================= PHPMailer ================= */

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'src/Exception.php';
require 'src/PHPMailer.php';
require 'src/SMTP.php';

$message = "";

/* ================= UPDATE MEMBER ================= */

if(isset($_POST['update_member'])){

    $id = $_POST['id'];

    $department = $_POST['department'];

    $animal = "";

    if($department == "Livestock Production"){

        $animal = $_POST['animal'];

    }

    /* GET USER */

    $userQuery = $conn->query("
    SELECT * FROM users
    WHERE id='$id'
    ");

    $userData = $userQuery->fetch_assoc();

    $fullname = $userData['fullname'];

    $email = $userData['email'];

    /* UPDATE USER */

    $conn->query("
    UPDATE users
    SET
    department='$department',
    animal='$animal'
    WHERE id='$id'
    ");

    /* SEND EMAIL TO MEMBER */

    try{

        $mail = new PHPMailer(true);

        $mail->isSMTP();

        $mail->Host = 'smtp.gmail.com';

        $mail->SMTPAuth = true;

        $mail->Username =
        'motongoridaniel1@gmail.com';

        $mail->Password =
        'ftrqsncpbytoigwu';

        $mail->SMTPSecure =
        PHPMailer::ENCRYPTION_SMTPS;

        $mail->Port = 465;

        $mail->setFrom(
        'motongoridaniel1@gmail.com',
        'Smart Farming System'
        );

        $mail->addAddress(
        $email,
        $fullname
        );

        $mail->isHTML(true);

        $mail->Subject =
        'Department Updated';

        $body = "

        <h2>Hello $fullname</h2>

        <p>
        Your department has been updated
        in the Smart Farming System.
        </p>

        <p>
        <b>New Department:</b>
        $department
        </p>

        ";

        if($department == "Livestock Production"){

            $body .= "

            <p>
            <b>Assigned Animal:</b>
            $animal
            </p>

            ";
        }

        $body .= "

        <br>

        <p>
        Regards,<br>
        Smart Farming Administration
        </p>

        ";

        $mail->Body = $body;

        $mail->send();

    }catch(Exception $e){

        /* IGNORE EMAIL ERROR */

    }

    $message = "

    <div class='alert alert-success'>

    Member updated successfully

    </div>

    ";
}

/* ================= DELETE MEMBER ================= */

if(isset($_GET['delete'])){

    $id = $_GET['delete'];

    $member = $conn->query("
    SELECT * FROM users
    WHERE id='$id'
    ");

    if($member && $member->num_rows > 0){

        $user = $member->fetch_assoc();

        $fullname = $user['fullname'];

        $email = $user['email'];

        $department = $user['department'];

        /* DELETE USER */

        $conn->query("
        DELETE FROM users
        WHERE id='$id'
        ");

        $message = "

        <div class='alert alert-success'>

        Member deleted successfully

        </div>

        ";
    }
}

/* ================= GET MEMBERS ================= */

$result = $conn->query("

SELECT * FROM users
ORDER BY id ASC

");

/* ================= GET DEPARTMENTS ================= */

$departments = $conn->query("

SELECT * FROM departments
ORDER BY department_name ASC

");

/* ================= GET ANIMALS ================= */

$animals = $conn->query("

SELECT * FROM livestock
ORDER BY animal_name ASC

");
?>

<!DOCTYPE html>
<html>
<head>

<title>Manage Members</title>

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

.title-box{
display:flex;
justify-content:space-between;
align-items:center;
margin-bottom:20px;
}

.update-box{
background:#f8f9fa;
padding:15px;
border-radius:10px;
}

</style>

</head>

<body>

<div class="container-box">

<div class="title-box">

<h2 class="text-success">

Manage Members

</h2>

<div>

<a href="admin_add_member.php"
class="btn btn-primary">

Add Member

</a>

<a href="admin_dashboard.php"
class="btn btn-success">

Dashboard

</a>

</div>

</div>

<?= $message ?>

<table class="table table-bordered table-hover">

<thead>

<tr>

<th>ID</th>

<th>Full Name</th>

<th>Email</th>

<th>Role</th>

<th>Department</th>

<th>Animal</th>

<th>Status</th>

<th>Actions</th>

</tr>

</thead>

<tbody>

<?php

if($result && $result->num_rows > 0){

while($row = $result->fetch_assoc()){

?>

<tr>

<td><?= $row['id'] ?></td>

<td><?= $row['fullname'] ?></td>

<td><?= $row['email'] ?></td>

<td><?= $row['role'] ?></td>

<td><?= $row['department'] ?></td>

<td>

<?php

if($row['department']
== "Livestock Production"){

echo $row['animal'];

}else{

echo "-";

}

?>

</td>

<td>

<?php

if($row['status']=="online"){

echo "
<span class='badge bg-success'>
Online
</span>
";

}else{

echo "
<span class='badge bg-secondary'>
Offline
</span>
";

}

?>

</td>

<td>

<a
href="?delete=<?= $row['id'] ?>"
class="btn btn-danger btn-sm"
onclick="return confirm('Delete this member?')">

Delete

</a>

</td>

</tr>

<!-- UPDATE SECTION -->

<tr>

<td colspan="8">

<div class="update-box">

<form method="POST">

<input
type="hidden"
name="id"
value="<?= $row['id'] ?>">

<div class="row">

<div class="col-md-5">

<label>
Change Department
</label>

<select
name="department"
class="form-control department-select"
required>

<option value="">
Select Department
</option>

<?php

$departments2 = $conn->query("
SELECT * FROM departments
ORDER BY department_name ASC
");

while($dept = $departments2->fetch_assoc()){

?>

<option
value="<?= $dept['department_name'] ?>"

<?php

if($dept['department_name']
== $row['department']){

echo "selected";

}

?>>

<?= $dept['department_name'] ?>

</option>

<?php } ?>

</select>

</div>

<div class="col-md-4 animal-box"

<?php

if($row['department']
!= "Livestock Production"){

echo "style='display:none;'";

}

?>

>

<label>
Assign Animal
</label>

<select
name="animal"
class="form-control">

<option value="">
Select Animal
</option>

<?php

$animals2 = $conn->query("
SELECT * FROM livestock
ORDER BY animal_name ASC
");

while($animal = $animals2->fetch_assoc()){

?>

<option
value="<?= $animal['animal_name'] ?>"

<?php

if($animal['animal_name']
== $row['animal']){

echo "selected";

}

?>>

<?= $animal['animal_name'] ?>

</option>

<?php } ?>

</select>

</div>

<div class="col-md-3">

<label style="visibility:hidden;">
Button
</label>

<button
type="submit"
name="update_member"
class="btn btn-warning w-100">

Update Member

</button>

</div>

</div>

</form>

</div>

</td>

</tr>

<?php

}

}else{

?>

<tr>

<td colspan="8" class="text-center">

No members found

</td>

</tr>

<?php } ?>

</tbody>

</table>

</div>

<script>

const departmentSelects =
document.querySelectorAll(".department-select");

departmentSelects.forEach(function(select){

select.addEventListener("change", function(){

let parent =
this.closest(".row");

let animalBox =
parent.querySelector(".animal-box");

if(this.value === "Livestock Production"){

animalBox.style.display = "block";

}else{

animalBox.style.display = "none";

}

});

});

</script>

</body>
</html>