<?php
include 'db.php';
$result = $conn->query("SELECT UPPER(fullname) AS name FROM employees");

while ($row = $result->fetch_assoc()) {
    echo $row['name'] . "<br>";
}
