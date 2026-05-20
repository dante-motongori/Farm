<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Smart Farming Management System</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body{
            background-color: #f4fff4;
            font-family: Arial, sans-serif;
        }

        .navbar{
            background-color: #198754;
        }

        .navbar-brand,
        .nav-link{
            color: white !important;
            font-weight: bold;
        }

        .hero{
            height: 90vh;
            background: linear-gradient(rgba(0,0,0,0.5), rgba(0,0,0,0.5)),
            url('farm.jpg');
            background-size: cover;
            background-position: center;
            display: flex;
            justify-content: center;
            align-items: center;
            text-align: center;
            color: white;
        }

        .hero h1{
            font-size: 55px;
            font-weight: bold;
        }

        .hero p{
            font-size: 20px;
        }

        .btn-custom{
            padding: 12px 30px;
            font-size: 18px;
            border-radius: 30px;
        }

        .feature-box{
            background: white;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0px 0px 10px rgba(0,0,0,0.1);
            transition: 0.3s;
        }

        .feature-box:hover{
            transform: scale(1.05);
        }

        footer{
            background: #198754;
            color: white;
            padding: 15px;
            text-align: center;
            margin-top: 40px;
        }
    </style>
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg">
    <div class="container">
        <a class="navbar-brand" href="#">Smart Farming System</a>

        <button class="navbar-toggler bg-light" type="button" data-bs-toggle="collapse" data-bs-target="#menu">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="menu">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item">
                    <a class="nav-link" href="index.php">Home</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="about.php">About</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="login.php">Login</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="register.php">Register</a>
                </li>
            </ul>
        </div>
    </div>
</nav>

<!-- Hero Section -->
<section class="hero">
    <div>
        <h1>Smart Farming Management System</h1>
        <p>
            Modern technology for efficient farming, crop monitoring,
            irrigation management and weather tracking.
        </p>

        <a href="register.php" class="btn btn-success btn-custom">
            Get Started
        </a>

        <a href="login.php" class="btn btn-outline-light btn-custom">
            Login
        </a>
    </div>
</section>

<!-- Features -->
<section class="container mt-5">
    <div class="text-center mb-5">
        <h2>System Features</h2>
        <p>Manage your farm activities efficiently</p>
    </div>

    <div class="row g-4">

        <div class="col-md-4">
            <div class="feature-box text-center">
                <h4>Crop Management</h4>
                <p>
                    Manage crops, planting dates,
                    harvesting records and crop monitoring.
                </p>
            </div>
        </div>

        <div class="col-md-4">
            <div class="feature-box text-center">
                <h4>Irrigation Control</h4>
                <p>
                    Schedule irrigation and monitor
                    water usage efficiently.
                </p>
            </div>
        </div>

        <div class="col-md-4">
            <div class="feature-box text-center">
                <h4>Weather Monitoring</h4>
                <p>
                    View temperature, humidity and
                    weather forecasts for better planning.
                </p>
            </div>
        </div>

        <div class="col-md-4">
            <div class="feature-box text-center">
                <h4>Reports</h4>
                <p>
                    Generate farming reports and
                    analyze farm productivity.
                </p>
            </div>
        </div>

        <div class="col-md-4">
            <div class="feature-box text-center">
                <h4>Notifications</h4>
                <p>
                    Receive alerts about irrigation,
                    weather changes and crop activities.
                </p>
            </div>
        </div>

        <div class="col-md-4">
            <div class="feature-box text-center">
                <h4>User Management</h4>
                <p>
                    Admin and farmers can securely
                    manage their accounts and activities.
                </p>
            </div>
        </div>

    </div>
</section>

<!-- About Section -->
<section class="container mt-5">
    <div class="row align-items-center">

        <div class="col-md-6">
            <img src="farm2.jpg" class="img-fluid rounded" alt="Farm Image">
        </div>

        <div class="col-md-6">
            <h2>About the System</h2>

            <p>
                The Smart Farming Management System helps farmers
                improve productivity through digital technology.
                Farmers can monitor crops, irrigation schedules,
                weather conditions and reports in one platform.
            </p>

            <a href="about.php" class="btn btn-success">
                Learn More
            </a>
        </div>

    </div>
</section>

<!-- Footer -->
<footer>
    <p>
        &copy; 2026 Smart Farming Management System |
        All Rights Reserved
    </p>
</footer>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>