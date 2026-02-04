<?php
include 'db.php';
$result = $conn->query("SELECT MAX(salary) AS max_salary FROM employees");
$row = $result->fetch_assoc();
echo "Highest Salary: $" . number_format($row['max_salary'], 2);
