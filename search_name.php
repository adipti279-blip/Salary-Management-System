<?php
$conn = new mysqli("localhost","root","","SMS1");

if($conn->connect_error){
    die("Connection Failed: ".$conn->connect_error);
}

// Convert input to uppercase
$emp_name = strtoupper($_POST['emp_name']);

// Case-insensitive search
$sql = "SELECT * FROM SALARY WHERE UPPER(emp_name) LIKE '%$emp_name%'";
$result = $conn->query($sql);

if($result->num_rows == 0){
    echo "<h2>No Record Found</h2>";
    echo "<a href='index1.html'>Back</a>";
    exit();
}
?>


<html>
<head>
    <title>Search Result</title>

    <style>
        body {
            font-family: Arial;
            background-color: #f2f2f2;
        }

        .container {
            width: 700px;
            margin: auto;
            margin-top: 50px;
            background: white;
            padding: 20px;
            box-shadow: 0px 0px 10px gray;
            border-radius: 10px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th, td {
            padding: 10px;
            text-align: center;
            border: 1px solid #ccc;
        }

        button {
            padding: 5px 10px;
            margin: 2px;
            border: none;
            color: white;
            cursor: pointer;
            border-radius: 5px;
        }

        .edit { background-color: #28a745; }
        .delete { background-color: #dc3545; }

        a {
            display: block;
            margin-top: 15px;
            text-align: center;
        }
    </style>
</head>

<body>

<div class="container">

<h2>Search Results</h2>

<table>
<tr>
    <th>Emp ID</th>
    <th>Name</th>
    <th>Basic</th>
    <th>Gross</th>
    <th>Net</th>
    <th>Action</th>
</tr>

<?php while($row = $result->fetch_assoc()) { ?>

<tr>
    <td><?php echo $row['emp_id']; ?></td>
    <td><?php echo $row['emp_name']; ?></td>
    <td><?php echo $row['basic_salary']; ?></td>
    <td><?php echo $row['gross']; ?></td>
    <td><?php echo $row['net']; ?></td>

    <td>
        <!-- EDIT (goes to search.php for update form) -->
        <form action="search.php" method="POST" style="display:inline;">
            <input type="hidden" name="emp_id" value="<?php echo $row['emp_id']; ?>">
            <button type="submit" class="edit">Edit</button>
        </form>

        <!-- DELETE -->
        <form action="delete.php" method="POST" style="display:inline;">
            <input type="hidden" name="emp_id" value="<?php echo $row['emp_id']; ?>">
            <button type="submit" class="delete">Delete</button>
        </form>
    </td>
</tr>

<?php } ?>

</table>

<a href="index1.html">Back</a>

</div>

</body>
</html>