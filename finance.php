<?php
session_start();
include "config.php";

/* ================= LOGIN CHECK ================= */

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}

/* ================= USER ================= */

$user_id = $_SESSION['user_id'];

$user = $conn->query("
SELECT *
FROM users
WHERE id='$user_id'
")->fetch_assoc();

if(!$user){
    session_destroy();
    header("Location: login.php");
    exit();
}

/* ================= ACCESS ================= */

if($user['department'] != "Finance"){
    echo "
    <div style='padding:40px;
    color:red;
    font-family:Arial;'>
    Access Denied
    </div>
    ";
    exit();
}

$fullname = $user['fullname'];

$message = "";

/* ================= SALES ================= */

if(isset($_POST['add_sale'])){

    $amount = mysqli_real_escape_string(
        $conn,
        $_POST['sale_amount']
    );

    $source = mysqli_real_escape_string(
        $conn,
        $_POST['sale_source']
    );

    $department = mysqli_real_escape_string(
        $conn,
        $_POST['sale_department']
    );

    $insert = $conn->query("

    INSERT INTO finance_sales
    (
        amount,
        source,
        department
    )

    VALUES
    (
        '$amount',
        '$source',
        '$department'
    )

    ");

    if($insert){

        $message = "
        <div class='alert alert-success'>
        Sale recorded successfully
        </div>
        ";
    }
}

/* ================= EXPENSES ================= */

if(isset($_POST['add_expense'])){

    $amount = mysqli_real_escape_string(
        $conn,
        $_POST['expense_amount']
    );

    $reason = mysqli_real_escape_string(
        $conn,
        $_POST['usage_reason']
    );

    $department = mysqli_real_escape_string(
        $conn,
        $_POST['expense_department']
    );

    $insert = $conn->query("

    INSERT INTO finance_expenses
    (
        amount,
        usage_reason,
        department
    )

    VALUES
    (
        '$amount',
        '$reason',
        '$department'
    )

    ");

    if($insert){

        $message = "
        <div class='alert alert-success'>
        Expense recorded successfully
        </div>
        ";
    }
}

/* ================= SALARY ================= */

if(isset($_POST['pay_worker'])){

    $worker_name = mysqli_real_escape_string(
        $conn,
        $_POST['worker_name']
    );

    $department = mysqli_real_escape_string(
        $conn,
        $_POST['worker_department']
    );

    $amount = mysqli_real_escape_string(
        $conn,
        $_POST['payment_amount']
    );

    $payment_date = date("Y-m-d");

    $insert = $conn->query("

    INSERT INTO salary_payments
    (
        employee_name,
        department,
        amount,
        payment_date,
        paid_by
    )

    VALUES
    (
        '$worker_name',
        '$department',
        '$amount',
        '$payment_date',
        '$fullname'
    )

    ");

    if($insert){

        $message = "
        <div class='alert alert-success'>
        Salary recorded successfully
        </div>
        ";
    }
}

/* ================= PENALTIES ================= */

if(isset($_POST['add_penalty'])){

    $worker_name = mysqli_real_escape_string(
        $conn,
        $_POST['penalty_worker']
    );

    $amount = mysqli_real_escape_string(
        $conn,
        $_POST['penalty_amount']
    );

    $reason = mysqli_real_escape_string(
        $conn,
        $_POST['penalty_reason']
    );

    $insert = $conn->query("

    INSERT INTO finance_penalties
    (
        worker_name,
        amount,
        reason
    )

    VALUES
    (
        '$worker_name',
        '$amount',
        '$reason'
    )

    ");

    if($insert){

        $message = "
        <div class='alert alert-success'>
        Penalty added successfully
        </div>
        ";
    }
}

/* ================= TOTALS ================= */

$total_sales = 0;
$total_expenses = 0;
$total_salary = 0;
$total_penalties = 0;

$sales = $conn->query("
SELECT SUM(amount) as total
FROM finance_sales
");

if($sales){
    $s = $sales->fetch_assoc();
    $total_sales = $s['total'] ?? 0;
}

$expenses = $conn->query("
SELECT SUM(amount) as total
FROM finance_expenses
");

if($expenses){
    $e = $expenses->fetch_assoc();
    $total_expenses = $e['total'] ?? 0;
}

$salary = $conn->query("
SELECT SUM(amount) as total
FROM salary_payments
");

if($salary){
    $p = $salary->fetch_assoc();
    $total_salary = $p['total'] ?? 0;
}

$penalty = $conn->query("
SELECT SUM(amount) as total
FROM finance_penalties
");

if($penalty){
    $pn = $penalty->fetch_assoc();
    $total_penalties = $pn['total'] ?? 0;
}

/* ================= MEMBERS ================= */

$members = $conn->query("
SELECT *
FROM users
WHERE role != 'admin'
ORDER BY fullname ASC
");

/* ================= DEPARTMENTS ================= */

$departments_query = $conn->query("
SELECT *
FROM departments
ORDER BY department_name ASC
");

?>

<!DOCTYPE html>
<html>
<head>

<title>Finance Dashboard</title>

<link
href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css"
rel="stylesheet">

<style>

body{
margin:0;
background:#f4fff4;
font-family:Arial;
}

/* SIDEBAR */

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
padding:15px 25px;
color:white;
text-decoration:none;
transition:0.3s;
}

.sidebar a:hover{
background:white;
color:#198754;
}

/* MAIN */

.main-content{
margin-left:250px;
padding:30px;
}

/* TOP */

.topbar{
background:white;
padding:25px;
border-radius:20px;
margin-bottom:25px;
box-shadow:0px 5px 15px rgba(0,0,0,0.1);
}

/* CARDS */

.card-box{
padding:25px;
border-radius:20px;
color:white;
margin-bottom:20px;
}

.bg1{
background:#198754;
}

.bg2{
background:#dc3545;
}

.bg3{
background:#0d6efd;
}

.bg4{
background:#fd7e14;
}

.form-card{
background:white;
padding:25px;
border-radius:20px;
margin-bottom:30px;
box-shadow:0px 5px 15px rgba(0,0,0,0.1);
}

</style>

</head>

<body>

<!-- SIDEBAR -->

<div class="sidebar">

<h2>
Smart Farming
</h2>

<a href="finance.php">
💰 Finance Dashboard
</a>

<a href="finance_reports.php">
📑 Finance Reports
</a>

<a href="logout.php">
🚪 Logout
</a>

</div>

<!-- MAIN -->

<div class="main-content">

<div class="topbar">

<h2 class="text-success">

Welcome,
<?= $fullname ?>

</h2>

<p>

Department:
<b>Finance</b>

</p>

</div>

<?= $message ?>

<!-- TOTALS -->

<div class="row">

<div class="col-md-3">

<div class="card-box bg1">

<h5>Total Sales</h5>

<h3>
KES <?= number_format($total_sales,2) ?>
</h3>

</div>

</div>

<div class="col-md-3">

<div class="card-box bg2">

<h5>Total Expenses</h5>

<h3>
KES <?= number_format($total_expenses,2) ?>
</h3>

</div>

</div>

<div class="col-md-3">

<div class="card-box bg3">

<h5>Salary Payments</h5>

<h3>
KES <?= number_format($total_salary,2) ?>
</h3>

</div>

</div>

<div class="col-md-3">

<div class="card-box bg4">

<h5>Total Penalties</h5>

<h3>
KES <?= number_format($total_penalties,2) ?>
</h3>

</div>

</div>

</div>

<!-- SALES -->

<div class="form-card">

<h4 class="mb-4">
💵 Record Sales
</h4>

<form method="POST">

<div class="row">

<div class="col-md-3">

<input
type="number"
step="0.01"
name="sale_amount"
class="form-control"
placeholder="Amount"
required>

</div>

<div class="col-md-4">

<input
type="text"
name="sale_source"
class="form-control"
placeholder="Source of Income"
required>

</div>

<div class="col-md-3">

<input
type="text"
name="sale_department"
class="form-control"
placeholder="Department"
required>

</div>

<div class="col-md-2">

<button
type="submit"
name="add_sale"
class="btn btn-success w-100">

Save

</button>

</div>

</div>

</form>

</div>

<!-- EXPENSE -->

<div class="form-card">

<h4 class="mb-4">
💸 Record Expenses
</h4>

<form method="POST">

<div class="row">

<div class="col-md-3">

<input
type="number"
step="0.01"
name="expense_amount"
class="form-control"
placeholder="Amount"
required>

</div>

<div class="col-md-4">

<input
type="text"
name="usage_reason"
class="form-control"
placeholder="Reason"
required>

</div>

<div class="col-md-3">

<input
type="text"
name="expense_department"
class="form-control"
placeholder="Department"
required>

</div>

<div class="col-md-2">

<button
type="submit"
name="add_expense"
class="btn btn-danger w-100">

Save

</button>

</div>

</div>

</form>

</div>

<!-- SALARY -->

<div class="form-card">

<h4 class="mb-4">
👨‍🌾 Worker Salary Payment
</h4>

<form method="POST">

<div class="row">

<div class="col-md-3">

<select
name="worker_department"
id="worker_department"
class="form-control"
onchange="updateWorkers()"
required>

<option value="">
Select Department
</option>

<?php
if($departments_query && $departments_query->num_rows > 0){
    $departments_query->data_seek(0);
    while($d = $departments_query->fetch_assoc()){
?>
<option value="<?= $d['department_name'] ?>">
<?= $d['department_name'] ?>
</option>
<?php 
    }
} 
?>

</select>

</div>

<div class="col-md-4">

<select
name="worker_name"
id="worker_name"
class="form-control"
required>

<option value="">
Select Worker
</option>

</select>

</div>

<div class="col-md-3">

<input
type="number"
step="0.01"
name="payment_amount"
class="form-control"
placeholder="Amount"
required>

</div>

<div class="col-md-2">

<button
type="submit"
name="pay_worker"
class="btn btn-primary w-100">

Pay

</button>

</div>

</div>

</form>

</div>

<!-- PENALTY -->

<div class="form-card">

<h4 class="mb-4">
⚠ Worker Penalty
</h4>

<form method="POST">

<div class="row">

<div class="col-md-3">

<select
name="penalty_worker"
class="form-control"
required>

<option value="">
Select Worker
</option>

<?php
$members->data_seek(0);

while($m = $members->fetch_assoc()){
?>

<option
value="<?= $m['fullname'] ?>">

<?= $m['fullname'] ?>

</option>

<?php } ?>

</select>

</div>

<div class="col-md-3">

<input
type="number"
step="0.01"
name="penalty_amount"
class="form-control"
placeholder="Penalty Amount"
required>

</div>

<div class="col-md-4">

<input
type="text"
name="penalty_reason"
class="form-control"
placeholder="Reason"
required>

</div>

<div class="col-md-2">

<button
type="submit"
name="add_penalty"
class="btn btn-warning w-100">

Add

</button>

</div>

</div>

</form>

</div>

</div>

<script>
const membersData = [
<?php
$members->data_seek(0);
while($m = $members->fetch_assoc()){
    echo "{ fullname: '".addslashes($m['fullname'])."', department: '".addslashes($m['department'])."' },\n";
}
?>
];

function updateWorkers() {
    const deptSelect = document.getElementById("worker_department");
    const workerSelect = document.getElementById("worker_name");
    const selectedDept = deptSelect.value;
    
    // Clear current options
    workerSelect.innerHTML = '<option value="">Select Worker</option>';
    
    // Filter members
    const filtered = membersData.filter(m => m.department.toLowerCase() === selectedDept.toLowerCase());
    
    // Add new options
    filtered.forEach(m => {
        const opt = document.createElement("option");
        opt.value = m.fullname;
        opt.textContent = m.fullname;
        workerSelect.appendChild(opt);
    });
}
</script>

</body>
</html>