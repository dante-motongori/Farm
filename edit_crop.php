<?php
session_start();

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}

include "config.php";

$message = "";

/* GET CROP ID */
if(!isset($_GET['id'])){
    header("Location: crops.php");
    exit();
}

$id = $_GET['id'];

/* FETCH EXISTING DATA */
$result = $conn->query("SELECT * FROM crops WHERE id='$id'");
$crop = $result->fetch_assoc();

if(!$crop){
    header("Location: crops.php");
    exit();
}

/* UPDATE DATA */
if(isset($_POST['update_crop'])){

    $crop_name = $_POST['crop_name'];
    $planting_date = $_POST['planting_date'];
    $harvest_date = $_POST['harvest_date'];
    $status = $_POST['status'];

    $sql = "UPDATE crops SET 
            crop_name='$crop_name',
            planting_date='$planting_date',
            harvest_date='$harvest_date',
            status='$status'
            WHERE id='$id'";

    if($conn->query($sql)){
        $message = "<div class='alert alert-success'>Crop updated successfully!</div>";
        
        // refresh data
        $result = $conn->query("SELECT * FROM crops WHERE id='$id'");
        $crop = $result->fetch_assoc();
    }else{
        $message = "<div class='alert alert-danger'>Failed to update crop!</div>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Crop</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="stylesheet"
    href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

    <style>

        body{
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
            color:white;
            padding:15px;
            text-decoration:none;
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
            border-radius:15px;
            box-shadow:0px 0px 10px rgba(0,0,0,0.1);
        }

    </style>

</head>
<body>

<!-- SIDEBAR -->
<div class="sidebar">

    <h2>Smart Farming</h2>

    <a href="dashboard.php">Dashboard</a>
    <a href="add_crop.php">Add Crop</a>
    <a href="crops.php">View Crops</a>
    <a href="logout.php">Logout</a>

</div>

<!-- MAIN -->
<div class="main-content">

    <h3 class="text-success mb-3">
        <i class="bi bi-pencil-square"></i>
        Edit Crop
    </h3>

    <?php echo $message; ?>

    <div class="card-box">

        <form method="POST">

            <div class="mb-3">
                <label>Crop Name</label>
                <input type="text" name="crop_name"
                       class="form-control"
                       value="<?php echo $crop['crop_name']; ?>"
                       required>
            </div>

            <div class="mb-3">
                <label>Planting Date</label>
                <input type="date" name="planting_date"
                       class="form-control"
                       value="<?php echo $crop['planting_date']; ?>"
                       required>
            </div>

            <div class="mb-3">
                <label>Harvest Date</label>
                <input type="date" name="harvest_date"
                       class="form-control"
                       value="<?php echo $crop['harvest_date']; ?>"
                       required>
            </div>

            <div class="mb-3">
                <label>Status</label>
                <select name="status" class="form-control">

                    <option value="Growing"
                    <?php if($crop['status']=="Growing") echo "selected"; ?>>
                        Growing
                    </option>

                    <option value="Harvested"
                    <?php if($crop['status']=="Harvested") echo "selected"; ?>>
                        Harvested
                    </option>

                    <option value="Pending"
                    <?php if($crop['status']=="Pending") echo "selected"; ?>>
                        Pending
                    </option>

                </select>
            </div>

            <button type="submit"
                    name="update_crop"
                    class="btn btn-success w-100">

                Update Crop

            </button>

        </form>

    </div>

</div>

</body>
</html>