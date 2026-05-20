<?php
session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);

include "config.php";

/* ================= LOGIN CHECK ================= */
if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}

/* ================= DEPARTMENT CHECK ================= */
if($_SESSION['department'] != "Crop Production"){
    echo "
    <div style='padding:40px;font-family:Arial;color:red;'>
        <h2>Access Denied</h2>
        Only Crop Production department can access this page.
    </div>";
    exit();
}

$message = "";
$fullname = $_SESSION['fullname'];

/* ================= ADD CROP ================= */
if(isset($_POST['add_crop'])){

    $crop_name = $_POST['crop_name'];
    $planting_date = $_POST['planting_date'];
    $duration = $_POST['duration'];
    $status = $_POST['status'];

    // Calculate harvest date automatically
    $harvest_date = date('Y-m-d', strtotime($planting_date . " + $duration months"));

    // Prepared statement (SECURE)
    $stmt = $conn->prepare("
        INSERT INTO crops
        (crop_name, planting_date, duration, harvest_date, status, added_by)
        VALUES (?, ?, ?, ?, ?, ?)
    ");

    $stmt->bind_param(
        "ssisss",
        $crop_name,
        $planting_date,
        $duration,
        $harvest_date,
        $status,
        $fullname
    );

    if($stmt->execute()){
        $message = "<div class='alert alert-success'>Crop added successfully 🎉</div>";
    } else {
        $message = "<div class='alert alert-danger'>Database Error: ".$stmt->error."</div>";
    }

    $stmt->close();
}

/* ================= DELETE CROP ================= */
if(isset($_GET['delete'])){
    $id = $_GET['delete'];

    $stmt = $conn->prepare("DELETE FROM crops WHERE id=? AND added_by=?");
    $stmt->bind_param("is", $id, $fullname);
    $stmt->execute();
    $stmt->close();

    header("Location: add_crop.php");
    exit();
}

/* ================= FETCH CROPS ================= */
$data = $conn->query("SELECT * FROM crops ORDER BY id DESC");
?>

<!DOCTYPE html>
<html>
<head>
<title>Crop Management</title>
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
    <h2 class="text-success">🌽 Crop Management</h2>
    <a href="dashboard.php" class="btn btn-success">← Dashboard</a>
</div>

<?= $message ?>

<!-- ================= ADD FORM ================= -->
<form method="POST" class="row mb-4">

<div class="col-md-2">
<input type="text" name="crop_name" class="form-control" placeholder="Crop Name" required>
</div>

<div class="col-md-2">
<input type="date" name="planting_date" class="form-control" required>
</div>

<div class="col-md-2">
<input type="number" name="duration" class="form-control" placeholder="Duration (Months)" required>
</div>

<div class="col-md-2">
<select name="status" class="form-control" required>
<option value="Growing">Growing</option>
<option value="Harvested">Harvested</option>
</select>
</div>

<div class="col-md-2">
<button type="submit" name="add_crop" class="btn btn-success w-100">
Add Crop
</button>
</div>

</form>

<!-- ================= CROPS TABLE ================= -->
<table class="table table-bordered table-hover">

<thead>
<tr>
<th>ID</th>
<th>Crop</th>
<th>Planting Date</th>
<th>Duration</th>
<th>Harvest Date</th>
<th>Status</th>
<th>Added By</th>
<th>Action</th>
</tr>
</thead>

<tbody>
<?php while($row = $data->fetch_assoc()){ ?>
<tr>
<td><?= $row['id'] ?></td>
<td><?= $row['crop_name'] ?></td>
<td><?= $row['planting_date'] ?></td>
<td><?= $row['duration'] ?> Months</td>
<td><?= $row['harvest_date'] ?></td>
<td><?= $row['status'] ?></td>
<td><?= $row['added_by'] ?></td>

<td>
<?php if($row['added_by'] == $fullname){ ?>
<a href="?delete=<?= $row['id'] ?>" 
class="btn btn-danger btn-sm"
onclick="return confirm('Delete crop?')">
Delete
</a>
<?php } ?>
</td>

</tr>
<?php } ?>
</tbody>

</table>

</div>
</body>
</html>