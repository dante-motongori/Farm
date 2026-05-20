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

/* ================= ADD MEMBER ================= */

if(isset($_POST['add_member'])){

    $fullname = mysqli_real_escape_string(
        $conn,
        trim($_POST['fullname'])
    );

    $email = mysqli_real_escape_string(
        $conn,
        trim($_POST['email'])
    );

    $gender = mysqli_real_escape_string(
        $conn,
        trim($_POST['gender'])
    );

    $password_plain = trim($_POST['password']);

    $password = md5($password_plain);

    $department = mysqli_real_escape_string(
        $conn,
        trim($_POST['department'])
    );

    /* DEFAULT VALUES */

    $animal = "";

    $machinery_section = "";

    $machinery_role = "";

    /* ================= LIVESTOCK ================= */

    if(
        $department == "Livestock Production"
        &&
        isset($_POST['animal'])
    ){

        $animal = mysqli_real_escape_string(
            $conn,
            trim($_POST['animal'])
        );
    }

    /* ================= MACHINERY ================= */

    if(
        $department == "Farm Machinery & Maintenance"
    ){

        $machinery_section = mysqli_real_escape_string(
            $conn,
            trim($_POST['machinery_section'])
        );

        $machinery_role = mysqli_real_escape_string(
            $conn,
            trim($_POST['machinery_role'])
        );
    }

    $role = "member";

    /* ================= CHECK EMAIL ================= */

    $check = $conn->query("
    SELECT *
    FROM users
    WHERE email='$email'
    ");

    if(!$check){

        die("Database Error: " . $conn->error);
    }

    if($check->num_rows > 0){

        $message = "

        <div class='alert alert-danger'>

        Email already exists

        </div>

        ";

    }else{

        /* ================= INSERT MEMBER ================= */

        $insert = $conn->query("

        INSERT INTO users
        (
            fullname,
            email,
            gender,
            password,
            role,
            department,
            animal,
            machinery_section,
            machinery_role,
            status
        )

        VALUES
        (
            '$fullname',
            '$email',
            '$gender',
            '$password',
            '$role',
            '$department',
            '$animal',
            '$machinery_section',
            '$machinery_role',
            'offline'
        )

        ");

        /* ================= CHECK INSERT ================= */

        if(!$insert){

            die("Insert Failed: " . $conn->error);
        }

        /* ================= SEND EMAIL ================= */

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
            'Smart Farming Account Created';

            $body = "

            <h2>Hello $fullname</h2>

            <p>
            Your Smart Farming account
            has been created successfully.
            </p>

            <hr>

            <p>
            <b>Email:</b> $email
            </p>

            <p>
            <b>Password:</b> $password_plain
            </p>

            <p>
            <b>Department:</b> $department
            </p>

            ";

            /* LIVESTOCK */

            if(
                $department ==
                "Livestock Production"
            ){

                $body .= "

                <p>
                <b>Assigned Animal:</b>
                $animal
                </p>

                ";
            }

            /* MACHINERY */

            if(
                $department ==
                "Farm Machinery & Maintenance"
            ){

                $body .= "

                <p>
                <b>Machinery Section:</b>
                $machinery_section
                </p>

                <p>
                <b>Assigned Role:</b>
                $machinery_role
                </p>

                ";
            }

            $body .= "

            <hr>

            <p>
            Please login and continue
            using the system.
            </p>

            <br>

            <p>
            Regards,<br>
            Smart Farming Administration
            </p>

            ";

            $mail->Body = $body;

            $mail->send();

        }catch(Exception $e){

            /* EMAIL ERROR ONLY */

            $message = "

            <div class='alert alert-warning'>

            Member added successfully
            BUT email failed to send.

            <br><br>

            Error:
            ".$mail->ErrorInfo."

            </div>

            ";
        }

        /* SUCCESS */

        if($message == ""){

            $message = "

            <div class='alert alert-success'>

            Member added successfully
            and email sent.

            </div>

            ";
        }
    }
}

/* ================= GET DEPARTMENTS ================= */

$departments = $conn->query("
SELECT *
FROM departments
ORDER BY department_name ASC
");

/* ================= GET ANIMALS ================= */

$animals = $conn->query("
SELECT *
FROM livestock
ORDER BY animal_name ASC
");

?>

<!DOCTYPE html>
<html>
<head>

<title>Add Member</title>

<link
href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css"
rel="stylesheet">

<style>

body{
background:#f4fff4;
font-family:Arial;
}

.form-box{
width:750px;
margin:30px auto;
background:white;
padding:30px;
border-radius:20px;
box-shadow:0px 5px 15px rgba(0,0,0,0.1);
}

</style>

</head>

<body>

<div class="form-box">

<div class="d-flex justify-content-between mb-4">

<h2 class="text-success">

Add Member

</h2>

<a href="admin_dashboard.php"
class="btn btn-success">

Dashboard

</a>

</div>

<?= $message ?>

<form method="POST">

<div class="mb-3">

<label>Full Name</label>

<input
type="text"
name="fullname"
class="form-control"
required>

</div>

<div class="mb-3">

<label>Email</label>

<input
type="email"
name="email"
class="form-control"
required>

</div>

<div class="mb-3">

<label>Gender</label>

<select
name="gender"
class="form-control"
required>

<option value="">
Select Gender
</option>

<option value="Male">
Male
</option>

<option value="Female">
Female
</option>

</select>

</div>

<div class="mb-3">

<label>Password</label>

<input
type="text"
name="password"
class="form-control"
required>

</div>

<div class="mb-3">

<label>Department</label>

<select
name="department"
id="department"
class="form-control"
required>

<option value="">
Select Department
</option>

<?php while($dept = $departments->fetch_assoc()){ ?>

<option
value="<?= $dept['department_name'] ?>">

<?= $dept['department_name'] ?>

</option>

<?php } ?>

</select>

</div>

<!-- ================= LIVESTOCK ================= -->

<div
id="animal_section"
style="display:none;">

<div class="mb-3">

<label>Assign Animal</label>

<select
name="animal"
class="form-control">

<option value="">
Select Animal
</option>

<?php while($animal = $animals->fetch_assoc()){ ?>

<option
value="<?= $animal['animal_name'] ?>">

<?= $animal['animal_name'] ?>

</option>

<?php } ?>

</select>

</div>

</div>

<!-- ================= MACHINERY ================= -->

<div
id="machinery_section_box"
style="display:none;">

<div class="mb-3">

<label>Machinery Section</label>

<select
name="machinery_section"
class="form-control">

<option value="">
Select Section
</option>

<option value="Primary Movers">
Primary Movers
</option>

<option value="Towed Implements">
Towed Implements
</option>

<option value="Small Engines">
Small Engines
</option>

<option value="Transport">
Transport
</option>

</select>

</div>

<div class="mb-3">

<label>Assigned Role</label>

<select
name="machinery_role"
class="form-control">

<option value="">
Select Role
</option>

<option value="Tractor Operator">
Tractor Operator
</option>

<option value="Bulldozer Operator">
Bulldozer Operator
</option>

<option value="Harvester Operator">
Harvester Operator
</option>

<option value="Mechanic">
Mechanic
</option>

<option value="Driver">
Driver
</option>

<option value="Pump Technician">
Pump Technician
</option>

<option value="Chainsaw Operator">
Chainsaw Operator
</option>

</select>

</div>

</div>

<button
type="submit"
name="add_member"
class="btn btn-success w-100">

Add Member

</button>

</form>

</div>

<script>

const department =
document.getElementById("department");

const animalSection =
document.getElementById("animal_section");

const machinerySection =
document.getElementById("machinery_section_box");

department.addEventListener(
"change",
function(){

    /* LIVESTOCK */

    if(
        this.value ===
        "Livestock Production"
    ){

        animalSection.style.display =
        "block";

    }else{

        animalSection.style.display =
        "none";
    }

    /* MACHINERY */

    if(
        this.value ===
        "Farm Machinery & Maintenance"
    ){

        machinerySection.style.display =
        "block";

    }else{

        machinerySection.style.display =
        "none";
    }

});

</script>

</body>
</html>