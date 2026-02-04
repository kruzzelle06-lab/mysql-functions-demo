<!DOCTYPE html>
<html>

<head>
    <title>MySQL Functions Demo</title>
    <style>
        table {
            border-collapse: collapse;
            width: 100%;
        }

        th,
        td {
            border: 1px solid #000;
            padding: 8px;
        }

        th {
            background: #f2f2f2;
        }

        code {
            background: #eee;
            padding: 4px;
            display: block;
        }
    </style>
</head>

<body>

    <h2>MySQL Functions Demonstration</h2>

    <table>
        <tr>
            <th>SQL Function</th>
            <th>Description</th>
            <th>Example Code</th>
            <th>Example Output</th>
        </tr>

        <tr>
            <td>COUNT()</td>
            <td>Returns total number of employees</td>
            <td><code>SELECT COUNT(*) AS total_employees FROM employees;</code></td>
            <td><a href="count.php" target="_blank">View Output</a></td>
        </tr>

        <tr>
            <td>AVG()</td>
            <td>Calculates average salary</td>
            <td><code>SELECT AVG(salary) AS avg_salary FROM employees;</code></td>
            <td><a href="avg.php" target="_blank">View Output</a></td>
        </tr>

        <tr>
            <td>MAX()</td>
            <td>Finds highest salary</td>
            <td><code>SELECT MAX(salary) AS max_salary FROM employees;</code></td>
            <td><a href="max.php" target="_blank">View Output</a></td>
        </tr>

        <tr>
            <td>UPPER()</td>
            <td>Converts employee name to uppercase</td>
            <td><code>SELECT UPPER(fullname) AS name FROM employees;</code></td>
            <td><a href="upper.php" target="_blank">View Output</a></td>
        </tr>

    </table>

</body>

</html>