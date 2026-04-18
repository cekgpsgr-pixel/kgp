<?php
session_start();
if (!isset($_SESSION['OfficialMobileNumber']) || $_SESSION['OfficialMobileNumber'] == '')
{
session_destroy();
header("Location:../index.php");
}
