<?php
include 'db.php';
$result = $conn->query("SELECT COUNT(*) AS total_employees FROM employees");
$row = $result->fetch_assoc();
echo "Total Employees: " . $row['total_employees'];
