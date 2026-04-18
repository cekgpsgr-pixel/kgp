<?php
session_start();
unset($_SESSION['OfficialMobileNumber']);
session_destroy();
header("Location:../index.php");
exit();
?>