<?php
session_start();
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        include '../connection.php';
        $RollNumber = $_POST['RollNumber'];
        $Reason = $_POST['reason'];
       // echo $RollNumber . "/" . $Reason;
        $AdmissionStatus = "Cancelled";
        if (empty($Reason)) {
            $_SESSION['RollNumber'] = $RollNumber;
            $_SESSION['ERROR1'] = "<i class='bg-warning'>Enter The Reason For Cancellation </i>";
            header("Location:CancelAdmissionForm.php");
            exit;
        } else {

            $sql3 = "UPDATE `admissions` SET `AdmissionStatus`=?, AdmissionCancellationReason=? WHERE AdmissionNumber=?";
            $stmt3 = $con->prepare($sql3);
            $stmt3->bind_param('sss', $AdmissionStatus, $Reason, $RollNumber);
            $stmt3->execute();
            unset( $_SESSION['RollNumber']);
            unset($_SESSION['ERROR1']);
            $_SESSION['msg'] = '<Font color="Red"><h3>Admission Cancelled For The Roll Number :' . $RollNumber . '</font></h3>';
            header("Location:CancelAdmissionForm.php");
            exit();
        }
    }
