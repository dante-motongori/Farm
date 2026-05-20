<?php
session_start();
include "config.php";

$message = "";

if(isset($_POST['login'])){

    $email = $_POST['email'];
    $password = md5($_POST['password']);

    $sql = "SELECT * FROM users 
            WHERE email='$email' 
            AND password='$password'
            AND role='admin'";

    $result = $conn->query($sql);

    if($result->num_rows > 0){

        $user = $result->fetch_assoc();

        $_SESSION['user_id'] = $user['id'];
        $_SESSION['fullname'] = $user['fullname'];
        $_SESSION['role'] = $user['role'];

        header("Location: admin_dashboard.php");
        exit();

    }else{

        $message = "
        <div class='alert alert-danger'>
            Invalid Admin Login Details!
        </div>
        ";
    }
}
?>

<!DOCTYPE html>
<html lang="en">

    <head>

        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">

        <title>Admin Login</title>

        <!-- Bootstrap -->
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

        <!-- Bootstrap Icons -->
        <link rel="stylesheet"
            href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

        <style>

            body{
                background:#e8fff1;
                font-family:Arial, sans-serif;
            }

            .login-box{
                width:420px;
                margin:80px auto;
                background:white;
                padding:35px;
                border-radius:15px;
                box-shadow:0px 0px 15px rgba(0,0,0,0.1);
            }

            .login-box h2{
                text-align:center;
                color:#198754;
                margin-bottom:25px;
            }

            .login-icon{
                text-align:center;
                font-size:60px;
                color:#198754;
                margin-bottom:15px;
            }

        </style>

    </head>

    <body>

        <div class="login-box">

            <div class="login-icon">
                <i class="bi bi-person-lock"></i>
            </div>

            <h2>Admin Login</h2>

            <?php echo $message; ?>

            <form method="POST">

                <div class="mb-3">

                    <label>Email Address</label>

                    <input type="email"
                    name="email"
                    class="form-control"
                    required>

                </div>

                <div class="mb-3">

                    <label>Password</label>

                    <input type="password"
                    name="password"
                    class="form-control"
                    required>

                </div>

                <button type="submit"
                    name="login"
                    class="btn btn-success w-100">

                    <i class="bi bi-box-arrow-in-right"></i>
                    Login

                </button>

            </form>

            <div class="text-center mt-3">

                <a href="login.php">
                    User Login
                </a>

            </div>

        </div>

    </body>
</html>