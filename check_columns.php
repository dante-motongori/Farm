<?php
include 'config.php';
$res = $conn->query('SELECT role, department, COUNT(*) as count FROM users GROUP BY role, department');
if ($res) {
    while($row = $res->fetch_assoc()) {
        echo "Role: " . $row['role'] . " | Dept: " . $row['department'] . " | Count: " . $row['count'] . "\n";
    }
} else {
    echo "Query failed";
}
?>
