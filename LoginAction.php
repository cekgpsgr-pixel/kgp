<?php
session_start();
$MobileNumber = $_POST['MobileNumber'];
$Password = MD5($_POST['password']);
$success = "No";
include 'connection.php';
$sql = "SELECT * FROM users WHERE `MobileNumber`=? AND `Password`=?";
$statement = $con->prepare($sql);
$statement->bind_param('ss', $MobileNumber, $Password);
$statement->execute();
$result = $statement->get_result();
$user = $result->num_rows;
//echo $user.'</br>';
if ($user == 1) {
    echo "hdsdsj";
    $user = $result->fetch_assoc();
    $_SESSION['OfficialMobileNumber'] = $MobileNumber;
    $_SESSION['Role'] = $user['Role'];
    header("Location:admission_ic/AdmissionInchargeHome.php");
    exit();
} else {
    header("Location:index.php");
    $_SESSION['msg'] = ' <strong>Error!</strong> Mobile Number or Password is Wrong.';
    exit();
}
