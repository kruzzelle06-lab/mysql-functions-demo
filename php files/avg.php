<?php
include 'db.php';
$result = $conn->query("SELECT AVG(salary) AS avg_salary FROM employees");
$row = $result->fetch_assoc();
echo "Average Salary: $" . number_format($row['avg_salary'], 2);
