<?php
include 'CheckLogIn.php';
include '../connection.php';

if (isset($_SESSION['RollNumber'])) {
    unset($_SESSION['RollNumber']);
}
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (!isset($_POST['form_token']) || !isset($_SESSION['form_token']) || $_POST['form_token'] !== $_SESSION['form_token']) {
        unset($_SESSION['form_token']);
        $_SESSION['ERROR'] = "Something went wrong";
        header("Location:AddStudentForm.php");
        exit;
    }
    date_default_timezone_set("Asia/Kolkata");
    $today = date("d-m-Y");

    // Initialize variables and sanitize inputs
    $MobileNumber = mysqli_real_escape_string($con, $_POST['MobileNumber']);
    $StudentName = mysqli_real_escape_string($con, $_POST['FullName']);
    $ParentContactNumber = mysqli_real_escape_string($con, $_POST['ParentMobileNumber']);
    $Parentage = mysqli_real_escape_string($con, $_POST['Parentage']);
    $BranchCode = mysqli_real_escape_string($con, $_POST['Branch']);
    $CategoryCode = mysqli_real_escape_string($con, $_POST['Category']);
    $Gender = mysqli_real_escape_string($con, $_POST['Gender']);
    $DOB = mysqli_real_escape_string($con, $_POST['DOB']);
    $Marks = mysqli_real_escape_string($con, $_POST['marks']);
    $Email = mysqli_real_escape_string($con, $_POST['emailid']);
    $AbcID = isset($_POST['AbcID']) ? mysqli_real_escape_string($con, $_POST['AbcID']) : "NA";
    $AdharNumber = isset($_POST['AadhaarNumber']) ? mysqli_real_escape_string($con, $_POST['AadhaarNumber']) : "NA";
    $Remarks = isset($_POST['Remarks']) ? mysqli_real_escape_string($con, $_POST['Remarks']) : null;
    $SelectedBy = mysqli_real_escape_string($con, $_POST['selectedBy']);
    $UT = mysqli_real_escape_string($con, $_POST['UT']);
    $District = mysqli_real_escape_string($con, $_POST['District']);
    $Tehsil = mysqli_real_escape_string($con, $_POST['Tehsil']);
    $VillageStreet = mysqli_real_escape_string($con, $_POST['Village']);
    $Pincode = mysqli_real_escape_string($con, $_POST['pincode']);

    // Roll number logic
    $year = date('y');
    $RollNumberPart = $year . $BranchCode;
    $likeRollNumber = $RollNumberPart . '%';

    // Check for cancelled roll numbers
    /* $sql_cancelled = "SELECT AdmissionNumber,UploadedNotice FROM admissions 
                      WHERE AdmissionNumber LIKE ? AND AdmissionStatus = 'Cancelled' 
                      ORDER BY AdmissionNumber ASC LIMIT 1";
    $likeRollNumber = $RollNumberPart . '%';
    $stmt_cancelled = $con->prepare($sql_cancelled);
    $stmt_cancelled->bind_param('s', $likeRollNumber);
    $stmt_cancelled->execute();
    $result = $stmt_cancelled->get_result();
    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        $AdmissionNumber = $row['AdmissionNumber'];
        //-----Code to Delete the Uploaded Notice from the folder uploads------//
        $fileName = $row['UploadedNotice'];
        $folder_path = 'uploads/';
        $file_path = $folder_path . $fileName;
        // Check if the file exists in the folder
        if ($fileName != "") {
            if (file_exists($file_path)) {
                // Attempt to delete the file
                unlink($file_path);
            }
        }
        //---------------Delete File code ends--------------//
        $_SESSION['RollNumber'] = $AdmissionNumber;
        // Remove the cancelled record
        $sql_delete = "DELETE FROM admissions WHERE AdmissionNumber = ?";
        $stmt_delete = $con->prepare($sql_delete);
        $stmt_delete->bind_param('s', $AdmissionNumber);
        $stmt_delete->execute();
    } else {*/
    // Generate new roll number
    $sql_new = "SELECT MAX(RIGHT(AdmissionNumber, 2)) AS MaxRoll 
                    FROM admissions WHERE AdmissionNumber LIKE ? AND AdmissionStatus = 'Active'";
    $stmt_new = $con->prepare($sql_new);
    $stmt_new->bind_param('s', $likeRollNumber);
    $stmt_new->execute();
    $result_new = $stmt_new->get_result();
    $row_new = $result_new->fetch_assoc();

    $maxRoll = (int)$row_new['MaxRoll'] + 1;
    $AdmissionNumber = $RollNumberPart . sprintf("%02d", $maxRoll);
    $_SESSION['RollNumber'] = $AdmissionNumber;
    //}

    $NotificationNumber = $NotificationDate = $SerialNoInNotification = null;
    $UploadedNotice = "";
    $RankInTheList = "";

    // Handle fields based on SelectedBy
    if ($SelectedBy == 'JKBOTE') {
        $NotificationNumber = mysqli_real_escape_string($con, $_POST['boteNotificationNumber']);
        $NotificationDate = mysqli_real_escape_string($con, $_POST['dateOfNotification']);
        $RankInTheList = mysqli_real_escape_string($con, $_POST['rank']);
        $SerialNoInNotification = mysqli_real_escape_string($con, $_POST['serialNo']);
    } elseif ($SelectedBy == 'COLLEGE') {
        $NotificationNumber = mysqli_real_escape_string($con, $_POST['collegeNotificationNumber']);
        $NotificationDate = mysqli_real_escape_string($con, $_POST['collegeNotificationDate']);
        $SerialNoInNotification = mysqli_real_escape_string($con, $_POST['serialNoCollege']);

        // Handle file upload
        if (isset($_FILES['uploadNotice']) && $_FILES['uploadNotice']['error'] == 0) {
            $targetDir = "uploads/";
            $fileName = "AdmLtr" . $AdmissionNumber . ".pdf";
            $targetFilePath = $targetDir . $fileName;

            // Validate file type
            $fileType = pathinfo($targetFilePath, PATHINFO_EXTENSION);
            if (strtolower($fileType) != 'pdf') {
                $_SESSION['ERROR'] = "Only PDF files are allowed.";
                header("Location:AddStudentForm.php");
                die();
            }

            if (!move_uploaded_file($_FILES['uploadNotice']['tmp_name'], $targetFilePath)) {
                $_SESSION['ERROR'] = "File upload failed.";
                header("Location:AddStudentForm.php");
                die();
            }
            $UploadedNotice = $fileName; // Save the file name for database storage
        }
    }

    $AdmissionStatus = "Active";

    // Insert data into the database
    $sql = "INSERT INTO admissions (
        MobieNumber, StudentName, ParentContactNmber, Parentage, BranchCode, 
        CategoryCode, Gender, DOB, Marks, Email, AadhaarNumber, AbcID, DateOfAdmission, AdmissionStatus, Remarks, SelectedBy, 
        NotificationNumber, NotificationDate, UploadedNotice, SerialNoInNotification, 
        RankInTheList, UtState, District, Tehsil, VillageStreet, Pincode, AdmissionNumber
    ) VALUES (
        ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?,?,?
    )";

    $stmt = $con->prepare($sql);
    if (!$stmt) {
        $_SESSION['ERROR'] = "Error in SQL statement: " . $con->error;
        header("Location:AddStudentForm.php");
        die();
    }

    $stmt->bind_param(
        "sssssssssssssssssssssssssss",
        $MobileNumber,
        $StudentName,
        $ParentContactNumber,
        $Parentage,
        $BranchCode,
        $CategoryCode,
        $Gender,
        $DOB,
        $Marks,
        $Email,
        $AdharNumber,
        $AbcID,
        $today,
        $AdmissionStatus,
        $Remarks,
        $SelectedBy,
        $NotificationNumber,
        $NotificationDate,
        $UploadedNotice,
        $SerialNoInNotification,
        $RankInTheList,
        $UT,
        $District,
        $Tehsil,
        $VillageStreet,
        $Pincode,
        $AdmissionNumber
    );

    if ($stmt->execute()) {
        $_SESSION['Success'] = "Student Registered Successfully";
        header("Location:AddStudentFormSuccess.php");
        exit();
    } else {
        $_SESSION['ERROR'] = "Error: " . $stmt->error;
        header("Location:AddStudentForm.php");
        die();
    }

    $stmt->close();
    $con->close();
}
