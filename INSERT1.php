<?php
$conn = new mysqli("localhost","root","","SMS1");

$emp_id = $_POST['emp_id'];
$emp_name = $_POST['emp_name'];
$department = $_POST['department'];

$sql = "INSERT INTO SALARY 
(emp_id, emp_name, basic_salary, da, hra, pf, medical, tds, gross, net, department)
VALUES(
'$emp_id','$emp_name',
'{$_POST['basic']}','{$_POST['da']}','{$_POST['hra']}',
'{$_POST['pf']}','{$_POST['medical']}','{$_POST['tds']}',
'{$_POST['gross']}','{$_POST['net']}',
'$department'
)";

if($conn->query($sql))
    echo "Inserted Successfully";
else
    echo $conn->error;

echo "<br><a href='index1.html'>Back</a>";
?>