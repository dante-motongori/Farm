<?php
session_start();
include "config.php";

$message = "";

if(isset($_POST['register'])){

    $fullname = $_POST['fullname'];
    $email = $_POST['email'];
    $password = md5($_POST['password']);
    $gender = $_POST['gender'];
    $department = $_POST['department'];

    $check = $conn->query("SELECT * FROM users WHERE email='$email'");

    if($check->num_rows > 0){

        $message = "
                <div class='alert alert-danger'>
            Email already exists!
        </div>
        ";

    }else{

        $sql = "INSERT INTO users(fullname,email,password,gender,department)
                VALUES('$fullname','$email','$password','$gender','$department')";

        if($conn->query($sql)){

            $message = "
            <div class='alert alert-success'>
                Registration successful!
            </div>
            ";

        }else{

            $message = "
            <div class='alert alert-danger'>
                Registration failed!
            </div>
            ";
        }
    }
}
?>

<!DOCTYPE html>
<html>
    <head>
        <title>Register</title>
    
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

        <style>

            body{
                background:#f4fff4;
                font-family:Arial;
            }

            .register-box{
                width:500px;
                margin:40px auto;
                background:white;
                padding:30px;
                border-radius:15px;
                box-shadow:0px 0px 10px rgba(0,0,0,0.1);
            }

        </style>
    </head>
    <body>

        <div class="register-box">

            <h2 class="text-success text-center mb-4">
                SMART FARMING REGISTRATION
            </h2>

            <?php echo $message; ?>

            <form method="POST">
    
                <div class="mb-3">
                    <label>Full Name</label>
                    <input type="text" name="fullname" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label>Email</label>
                    <input type="email" name="email" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label>Password</label>
                    <input type="password" name="password" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label>Gender</label>

                    <select name="gender" class="form-control" required>
                        <option value="">Select Gender</option>
                        <option value="Male">Male</option>
                        <option value="Female">Female</option>
                    </select>
                </div>

                <select name="department" class="form-control" required>
                    <option value="">Select Department</option>
                    <option value="Livestock">Livestock</option>
                    <option value="Garden">Garden</option>
                    <option value="Security">Security</option>
                    <option value="Irrigation">Irrigation</option>
                    <option value="Fishery">Fishery</option>
                    <option value="Food">Food</option>
                    <option value="Admission">Admission</option>
                </select>

                <button type="submit" name="register" class="btn btn-success w-100">
                    Register
                </button>

            </form>

            <div class="text-center mt-3">
                Already have an account?
                <a href="login.php">Login</a>
            </div>

        </div>

    </body>
</html>