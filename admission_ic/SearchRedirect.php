<?php
include 'CheckLogIn.php';
$RollNumber=$_POST['RollNumber'];
$_SESSION['RollNumber']=$RollNumber;
$Action=$_POST['Action'];
//echo $RollNumber.'<br>'.$Action;
if($Action=="View"){
    $_SESSION['Success']='Candidate Details With Roll Number :<font color="red">'.$RollNumber.'</font>';
    header("Location:AddStudentFormSuccess.php");
    exit;
}
if($Action=="update")
{
    $_SESSION['Update']='UpdateThroughSearch';
    header("Location:UpdateSearchForm.php");
    exit;  
}
if($Action=="CancelAdmission")
{
    $_SESSION['ERROR1']='CancelThroughSearch';
    header("Location:CancelAdmissionForm.php");
    exit;  
}
?>