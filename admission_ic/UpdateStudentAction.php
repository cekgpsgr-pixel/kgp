<?php
include 'CheckLogIn.php';
include '../connection.php'; // Include database connection

// Capture AdmissionNumber
$AdmissionNumber = $_SESSION['RollNumber'] ?? '';
echo $AdmissionNumber;

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Capture form data
    $SelectedBy = $_POST['SelectedBy'] ?? '';

    $NotificationNumber = $_POST['boteNotificationNumber'] ?? $_POST['collegeNotificationNumber'] ?? '';
    $NotificationDate = $_POST['dateOfNotification'] ?? $_POST['collegeNotificationDate'] ?? '';
    $rank = $_POST['rank'] ?? 'NA';
    $SerialNo = $_POST['serialNo'] ?? $_POST['serialNoCollege'] ?? '';


   /* if ($SelectedBy == "JKBOTE") {
        $NotificationNumber = $_POST['boteNotificationNumber'] ?? '';
        $NotificationDate = $_POST['dateOfNotification'] ?? '';
        $SerialNo = $_POST['serialNo'] ?? '';
    } else {
        $NotificationNumber = $_POST['collegeNotificationNumber'] ?? '';
        $NotificationDate = $_POST['collegeNotificationDate'] ?? '';
        $SerialNo = $_POST['serialNoCollege'] ?? '';
    }
    $rank = $_POST['rank'] ?? '';*/
    $MobileNumber = htmlspecialchars($_POST['MobileNumber'] ?? '', ENT_QUOTES, 'UTF-8');
    $FullName = htmlspecialchars($_POST['FullName'] ?? '', ENT_QUOTES, 'UTF-8');
    $ParentMobileNumber = htmlspecialchars($_POST['ParentMobileNumber'] ?? '', ENT_QUOTES, 'UTF-8');
    $Parentage = htmlspecialchars($_POST['Parentage'] ?? '', ENT_QUOTES, 'UTF-8');
    $Email = htmlspecialchars($_POST['Email'] ?? '', ENT_QUOTES, 'UTF-8');
    $DOB = $_POST['DOB'] ?? '';
    $Gender = $_POST['Gender'] ?? '';
    $Category = $_POST['Category'] ?? '';
    $Marks = $_POST['Marks'] ?? '';
    $UTState = $_POST['UTState'] ?? '';
    $District = $_POST['District'] ?? '';
    $Tehsil = $_POST['Tehsil'] ?? '';
    $VillageStreet = $_POST['VillageStreet'] ?? '';
    $Pincode = $_POST['Pincode'] ?? '';
    $AbcID = $_POST['AbcID'] ?? '';
    $AadhaarNumber = $_POST['AadhaarNumber'] ?? '';
    $Remarks = $_POST['Remarks'] ?? '';
    $AdmissionStatus = "Active";

    // Handle file upload only when $SelectedBy != "JKBOTE"
    $uploadNotice = '';
    if ($SelectedBy != "JKBOTE" && isset($_FILES['uploadNotice']) && $_FILES['uploadNotice']['error'] === UPLOAD_ERR_OK) {
        $uploadDir = __DIR__ . '/uploads/'; // Upload folder
        $uploadNotice = "AdmLtr" . $AdmissionNumber . ".pdf"; // Renamed file
        $targetFile = $uploadDir . $uploadNotice;
    
        // Ensure the upload directory exists and is writable
        if (!is_dir($uploadDir) || !is_writable($uploadDir)) {
            $_SESSION['Success']="------------ERROR--------!.";
            $_SESSION['ACTION_ERROR']="Error: Upload directory does not exist or is not writable.";
        header("Location:AddStudentFormSuccess.php");
        exit();
        }
    
        // Check if the file is a valid PDF
        $fileType = mime_content_type($_FILES['uploadNotice']['tmp_name']);
        if ($fileType !== 'application/pdf') {
            $_SESSION['Success']="------------ERROR--------!.";
            $_SESSION['ACTION_ERROR']="Error: Only PDF files are allowed.";
            header("Location:AddStudentFormSuccess.php");
            exit();
        }
    
        // Delete existing file if it exists
        if (file_exists($targetFile)) {
            if (!unlink($targetFile)) {
                $_SESSION['Success']="------------ERROR--------!.";
                $_SESSION['ACTION_ERROR']="Error: Unable to delete the existing file.";
                header("Location:AddStudentFormSuccess.php");
                exit();
            }
        }
    
        // Move the uploaded file to the uploads directory
        if (!move_uploaded_file($_FILES['uploadNotice']['tmp_name'], $targetFile)) {
            $_SESSION['Success']="------------ERROR--------!.";
            $_SESSION['ACTION_ERROR']="Error uploading the file.";
                header("Location:AddStudentFormSuccess.php");
                exit();
        }
    }
    
    // Update the database
    $sql = "UPDATE admissions 
            SET NotificationNumber = ?, NotificationDate = ?, SerialNoInNotification = ?, 
                RankInTheList = ?, MobieNumber = ?, StudentName = ?, 
                ParentContactNmber = ?, Parentage = ?, Email = ?, AadhaarNumber=?, AbcID=?, DOB = ?, 
                Gender = ?, CategoryCode = ?, Marks = ?, UTState = ?, District = ?, 
                Tehsil = ?, VillageStreet = ?, Pincode = ?, Remarks = ?, 
                AdmissionStatus = ?
            WHERE AdmissionNumber = ?";

    $stmt = $con->prepare($sql);
    if (!$stmt) {
        $_SESSION['Success']="------------ERROR--------!.";
        $_SESSION['ACTION_ERROR']="SQL Error: " . $con->error;
        header("Location:AddStudentFormSuccess.php");
        exit();
    }
    
    $stmt->bind_param(
        "sssssssssssssssssssssss", 
        $NotificationNumber, $NotificationDate, $SerialNo, $rank, 
        $MobileNumber, $FullName, $ParentMobileNumber, 
        $Parentage, $Email, $AadhaarNumber, $AbcID, $DOB, $Gender, $Category, $Marks, 
        $UTState, $District, $Tehsil, $VillageStreet, $Pincode, 
        $Remarks, $AdmissionStatus, $AdmissionNumber
    );

    if ($stmt->execute()) {
        $_SESSION['Success']="Admission record updated successfully.";
        header("Location:AddStudentFormSuccess.php");
        exit();
    } else {
        $_SESSION['Success']="------------ERROR--------!.";
        $_SESSION['ACTION_ERROR']="Error updating record: " . $stmt->error;
        header("Location:AddStudentFormSuccess.php");
        exit();
    }

    $stmt->close();
    $con->close();
}
?>
