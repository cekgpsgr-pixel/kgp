<?php
include '../connection.php';
session_start();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Check form token to prevent CSRF
    if (!isset($_POST['form_token']) || !isset($_SESSION['form_token']) || $_POST['form_token'] !== $_SESSION['form_token']) {
        unset($_SESSION['form_token']);
        $_SESSION['ERROR'] = "Something went wrong...!  Invalid form submission.";
        header("Location: BranchChange1.php");
        exit();
    }

    // Initialize variables
    $OldRollNumber = $_SESSION['RollNumber'];
    $OldBranchCode = $_POST['AlredyAllotedBranch'];
    $NewBranchCode = $_POST['NewBranchCode'];
    $BranchChangeNoticeNumber = $_POST['BranchchangeOrderNumber'] ?? 'NA';
    $NoticeDate = $_POST['OrderDate'] ?? 'NA';

    date_default_timezone_set("Asia/Kolkata");
    $today = date("d-m-Y");

    // Generate new roll number
    $year = (int)date('y');
    $RollNumberPart = $year . $NewBranchCode;
    $RollNumberLike = $RollNumberPart . "%";
    // Generate new roll number sequence
    $sql2 = "SELECT MAX(CAST(RIGHT(AdmissionNumber, 2) AS UNSIGNED)) FROM admissions WHERE AdmissionNumber LIKE ? AND AdmissionStatus = 'Active'";
    $stmt2 = $con->prepare($sql2);
    $stmt2->bind_param('s', $RollNumberLike);
    $stmt2->execute();
    $result2 = $stmt2->get_result();

    $row2 = $result2->fetch_array(MYSQLI_NUM);
    $sequence = (int)$row2[0] + 1;
    $NewRollNumber = $RollNumberPart . sprintf("%02d", $sequence);

    // Handle file upload
    $fileName = "";
    if (isset($_FILES['UploadOrder']) && $_FILES['UploadOrder']['error'] === UPLOAD_ERR_OK) {
        $fileTmpPath = $_FILES['UploadOrder']['tmp_name'];
        $fileName = "Brnch" . $NewRollNumber . ".pdf";
        $uploadDir = 'uploads/';
        $destPath = $uploadDir . $fileName;

        // Validate file type
        if (mime_content_type($fileTmpPath) !== 'application/pdf') {
            $_SESSION['ERROR'] = "Only PDF files are allowed.";
            header("Location: BranchChange1.php");
            exit();
        }

        // Move uploaded file
        if (!move_uploaded_file($fileTmpPath, $destPath)) {
            $_SESSION['ERROR'] = "Failed to upload the order file.";
            header("Location: BranchChange1.php");
            exit();
        }
    }

    // Insert new admission record
    $sql3 = "INSERT INTO admissions (
        AdmissionNumber, MobieNumber, StudentName, ParentContactNmber, Parentage,
        BranchCode, CategoryCode, Gender, DOB, Marks, Email, AadhaarNumber, AbcID, DateOfAdmission,
        AdmissionStatus, Remarks, SelectedBy, NotificationNumber, NotificationDate,
        UploadedNotice, SerialNoInNotification, RankInTheList, PreviousBranchCode,
        PreviousBranchRollNo, BranchChangeStatus, BranchChangeNoticeFile, BranchChangeNoticeNumber,
        BranchChangeNoticeDate, UtState, District, Tehsil, VillageStreet, Pincode
    ) SELECT
        ?, MobieNumber, StudentName, ParentContactNmber, Parentage,
        ?, CategoryCode, Gender, DOB, Marks, Email, AadhaarNumber, AbcID, DateOfAdmission, 
        'Active', Remarks, SelectedBy, NotificationNumber, NotificationDate,
        UploadedNotice, SerialNoInNotification, RankInTheList, BranchCode, AdmissionNumber, 'YES', ?, ?,?, 
        UtState, District, Tehsil, VillageStreet, Pincode
    FROM admissions
    WHERE AdmissionNumber = ?";

    $statement = $con->prepare($sql3);
    if (!$statement) {
        $_SESSION['ERROR'] = "Failed to prepare the SQL statement.";
        header("Location: BranchChange1.php");
        exit();
    }

    $statement->bind_param(
        'ssssss',
        $NewRollNumber,
        $NewBranchCode,
        $fileName,
        $BranchChangeNoticeNumber,
        $NoticeDate,
        $OldRollNumber
    );

    if ($statement->execute()) {
        // Cancel old admission
        $ChangedStatus = "Cancelled";
        $AdmissionCancellationReason = "Branch Change";
        $sql4 = "UPDATE admissions SET AdmissionStatus = ?, AdmissionCancellationReason=? WHERE AdmissionNumber = ?";
        $statement1 = $con->prepare($sql4);
        $statement1->bind_param('sss', $ChangedStatus, $AdmissionCancellationReason, $OldRollNumber);
        $statement1->execute();
        $_SESSION['RollNumber'] = $NewRollNumber;
        $_SESSION['Success'] = "Branch changed successfully. The new Roll Number alloted is : <span class='text-danger'>" . $NewRollNumber . '</span>';
        header("Location: BranchChangeSuccess.php");
        exit();
    } else {
        $_SESSION['ERROR'] = "Failed to change the branch.";
        header("Location: BranchChange1.php");
        exit();
    }

    $statement->close();
}
