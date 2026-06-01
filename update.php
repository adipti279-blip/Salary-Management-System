<?php
$conn = new mysqli("localhost","root","","SMS1");

$emp_id = $_POST['emp_id'];
$emp_name = strtoupper($_POST['emp_name']);
$basic = $_POST['basic'];

$da = 0.18 * $basic;
$hra = min(0.10 * $basic,12000);
$pf = 0.12 * $basic;
$medical = 500;

$gross = $basic + $da + $hra + $pf + $medical;
$tds = 0.10 * $gross;
$net = $gross - $pf - $tds;

$sql = "UPDATE SALARY SET
emp_name='$emp_name',
basic_salary='$basic',
da='$da',
hra='$hra',
pf='$pf',
medical='$medical',
tds='$tds',
gross='$gross',
net='$net'
WHERE emp_id='$emp_id'";

if($conn->query($sql))
    echo "Updated Successfully";
else
    echo $conn->error;

echo "<br><a href='index.html'>Back</a>";
?>