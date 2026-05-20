<?php
session_start();
include "config.php";

$msg = "";

if(isset($_POST['login'])){

    $email = mysqli_real_escape_string($conn,$_POST['email']);

    $password = md5($_POST['password']);

    $result = $conn->query("

    SELECT * FROM users

    WHERE email='$email'
    AND password='$password'

    ");

    if($result && $result->num_rows > 0){

        $user = $result->fetch_assoc();

        /* SESSION */

        $_SESSION['user_id'] = $user['id'];

        $_SESSION['fullname'] = $user['fullname'];

        $_SESSION['role'] = $user['role'];

        $_SESSION['department'] = $user['department'];

        $_SESSION['machinery_section'] =
        $user['machinery_section'];

        $_SESSION['machinery_role'] =
        $user['machinery_role'];

        $_SESSION['animal'] = $user['animal'];

        $_SESSION['email'] = $user['email'];

        /* STATUS */

        $conn->query("

        UPDATE users
        SET status='online'
        WHERE id=".$user['id']."

        ");

        /* ADMIN */

        if($user['role'] == "admin"){

            header("Location: admin_dashboard.php");
            exit();
        }

        /* MACHINERY */

        if(
            $user['department']
            ==
            "Farm Machinery & Maintenance"
        ){

            header("Location: machinery_dashboard.php");
            exit();
        }

        /* FINANCE */

        if($user['department'] == "Finance"){

            header("Location: finance.php");
            exit();
        }

        /* OTHER MEMBERS */

        header("Location: dashboard.php");
        exit();

    }else{

        $msg = "

        <div class='alert alert-danger'>

        Invalid login details

        </div>

        ";
    }
}
?>

<!DOCTYPE html>
<html>
<head>

<title>Login</title>

<link
href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css"
rel="stylesheet">

<style>

body{
background:#f4fff4;
font-family:Arial;
}

.login-box{
width:400px;
margin:80px auto;
background:white;
padding:30px;
border-radius:20px;
box-shadow:0px 5px 15px rgba(0,0,0,0.1);
}

</style>

</head>

<body>

<div class="login-box">

<h2 class="text-success text-center mb-4">

Smart Farming Login

</h2>

<?= $msg ?>

<form method="POST">

<input
type="email"
name="email"
class="form-control mb-3"
placeholder="Email"
required>

<input
type="password"
name="password"
class="form-control mb-3"
placeholder="Password"
required>

<button
name="login"
class="btn btn-success w-100">

Login

</button>

</form>

</div>

</body>
</html>