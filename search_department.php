<?php
$conn = new mysqli("localhost","root","","SMS1");

$department = $_POST['department'];

$sql = "SELECT * FROM SALARY 
WHERE UPPER(department)=UPPER('$department')";

$result = $conn->query($sql);
?>

<html>
<head>
<title>Search by Department</title>

<style>
body {
    font-family: Arial;
    background: linear-gradient(to right, #ffecd2, #fcb69f);
}

.container {
    width: 700px;
    margin: 50px auto;
    background: white;
    padding: 25px;
    border-radius: 10px;
    box-shadow: 0px 0px 15px gray;
}

h2 {
    text-align: center;
    background: #fd7e14;
    color: white;
    padding: 10px;
    border-radius: 5px;
}

table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 15px;
}

th, td {
    padding: 10px;
    text-align: center;
    border-bottom: 1px solid #ddd;
}

th {
    background: #f2f2f2;
    font-weight: bold;
}

tr:hover {
    background: #f9f9f9;
}

.back-btn {
    display: block;
    width: 100%;
    margin-top: 20px;
    padding: 10px;
    text-align: center;
    background: #dc3545;
    color: white;
    text-decoration: none;
    border-radius: 5px;
    font-weight: bold;
}
</style>

</head>

<body>

<div class="container">

<h2>Employees in Department: <?php echo strtoupper($department); ?></h2>

<table>
<tr>
    <th>Employee ID</th>
    <th>Name</th>
    <th>Department</th>
</tr>

<?php
if ($result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        echo "<tr>
                <td>{$row['emp_id']}</td>
                <td>{$row['emp_name']}</td>
                <td>{$row['department']}</td>
              </tr>";
    }
} else {
    echo "<tr><td colspan='3'>No records found</td></tr>";
}
?>

</table>

<a href="index1.html" class="back-btn">Back</a>

</div>

</body>
</html>