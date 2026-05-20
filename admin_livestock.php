<?php
session_start();
include "config.php";

if($_SESSION['role'] != "admin"){
    header("Location: dashboard.php");
    exit();
}

/* ADD ANIMAL */

if(isset($_POST['add_animal'])){

    $animal = $_POST['animal_name'];

    $description = $_POST['description'];

    $conn->query("
    INSERT INTO livestock(animal_name,description)
    VALUES('$animal','$description')
    ");
}

$animals = $conn->query("
SELECT * FROM livestock
ORDER BY id ASC
");
?>

<!DOCTYPE html>
<html>
<head>

<title>Livestock Management</title>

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
🐄 Livestock Management
</h2>

<a href="admin_dashboard.php"
class="btn btn-success">

Dashboard

</a>

</div>

<form method="POST" class="card p-4 mb-4">

<input type="text"
name="animal_name"
class="form-control mb-3"
placeholder="Animal Name"
required>

<textarea
name="description"
class="form-control mb-3"
placeholder="Animal Description"
required></textarea>

<button
name="add_animal"
class="btn btn-success">

Add Animal

</button>

</form>

<table class="table table-bordered">

<tr>
<th>ID</th>
<th>Animal</th>
<th>Description</th>
</tr>

<?php while($row = $animals->fetch_assoc()){ ?>

<tr>

<td><?= $row['id'] ?></td>

<td><?= $row['animal_name'] ?></td>

<td><?= $row['description'] ?></td>

</tr>

<?php } ?>

</table>

</div>

</body>
</html>