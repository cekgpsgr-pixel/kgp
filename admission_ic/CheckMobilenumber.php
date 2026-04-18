<?php
include '../connection.php';
$MobileNumber=$_GET['q'];
$sql = "SELECT count(*) FROM  admissions WHERE MobieNumber=?";
$statement = $con->prepare($sql);
$statement->bind_param('s', $MobileNumber);
$statement->execute();
$result = $statement->get_result();
$row = $result->fetch_row();
$user = $row[0];
if ($user == 1) {
    echo "1";
}else
{
    echo "0";
}
?>