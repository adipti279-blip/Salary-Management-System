<?php
$conn = new mysqli("localhost","root","","SMS1");

$emp_id = $_POST['emp_id'];

$sql = "DELETE FROM SALARY WHERE emp_id='$emp_id'";

if($conn->query($sql))
    echo "Deleted Successfully";
else
    echo $conn->error;

echo "<br><a href='index.html'>Back</a>";
?>