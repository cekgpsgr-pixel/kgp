<?php
include 'CheckLogIn.php';
include '../connection.php';
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Success Admission Details</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-icons/1.10.5/font/bootstrap-icons.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">

</head>

<body>
    <!-- Navigation Bar -->
    <?php
    include "riban.php";
    include "menu.php";
    ?>

    <div class="container mt-4">
        <div class="alert alert-success" role="alert">
            <h2 class="text-center"><?php if (isset($_SESSION['Success'])) {
                                        echo $_SESSION['Success'];
                                    }
                                    // unset($_SESSION['Success']); 
                                    ?></h2>
        </div>
        <?php
        if (isset($_SESSION['ACTION_ERROR'])) {
            echo '<div class="alert alert-danger text-center" role="alert">' . $_SESSION['ACTION_ERROR'] .
                '</div>';
            unset($_SESSION['ACTION_ERROR']);
        }
        ?>
        <?php
        $AdmissionNumber = $_SESSION['RollNumber'];
        $sql = "
    SELECT A.*, B.BranchName, C.CategoryName 
    FROM admissions AS A 
    JOIN branches AS B ON A.BranchCode = B.BranchCode 
    JOIN categories AS C ON A.CategoryCode = C.CategoryCode 
    WHERE A.AdmissionNumber = ? AND A.AdmissionStatus = 'Active'
";
        $stmt = $con->prepare($sql);
        $stmt->bind_param('s', $AdmissionNumber);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result && $result->num_rows === 0) {
            echo '
    <div class="alert alert-danger text-center" role="alert">
        No Candidate Found Against The Admission Number ' . htmlspecialchars($AdmissionNumber) . '
    </div>';
        } else {
            $row = $result->fetch_assoc();
        ?>
            <div class="card">
                <div class="card-header bg-teal text-white">
                    <h5 class="card-title text-center mb-0">Student Details</h5>
                </div>

                <div class="card-body">
                    <!-- Basic Details Section -->
                    <div class="mb-3 p-2 bg-success text-white fw-bold text-center">Basic Details</div>
                    <div class="row border-bottom py-2">
                        <div class="col-md-3 fw-bold">Roll Number</div>
                        <div class="col-md-3 fw-bold text-bg-warning"><?php echo htmlspecialchars($row['AdmissionNumber']); ?></div>
                        <div class="col-md-3 fw-bold">Branch</div>
                        <div class="col-md-3"><?php echo htmlspecialchars($row['BranchName']); ?></div>
                    </div>
                    <div class="row border-bottom py-2">
                        <div class="col-md-2 fw-bold">Student Name</div>
                        <div class="col-md-2"><?php echo htmlspecialchars($row['StudentName']); ?></div>
                        <div class="col-md-2 fw-bold">Aadhaar Number</div>
                        <div class="col-md-2"><?php echo htmlspecialchars($row['AadhaarNumber']); ?></div>
                        <div class="col-md-2 fw-bold">ABC-ID</div>
                        <div class="col-md-2"><?php echo htmlspecialchars($row['AbcID']); ?></div>
                    </div>
                    <div class="row border-bottom py-2">
                        <div class="col-md-3 fw-bold">Parentage</div>
                        <div class="col-md-3"><?php echo htmlspecialchars($row['Parentage']); ?></div>
                        <div class="col-md-3 fw-bold">Mobile Number</div>
                        <div class="col-md-3"><?php echo htmlspecialchars($row['MobieNumber']); ?></div>
                    </div>
                    <div class="row border-bottom py-2">
                        <div class="col-md-3 fw-bold">Parent Contact</div>
                        <div class="col-md-3"><?php echo htmlspecialchars($row['ParentContactNmber']); ?></div>
                        <div class="col-md-3 fw-bold">Email</div>
                        <div class="col-md-3"><?php echo htmlspecialchars($row['Email']); ?></div>
                    </div>

                    <div class="row border-bottom py-2">
                        <div class="col-md-2 fw-bold">DOB</div>
                        <div class="col-md-2"><?php echo htmlspecialchars(date('d-m-Y', strtotime($row['DOB']))); ?></div>
                        <div class="col-md-2 fw-bold">Category</div>
                        <div class="col-md-2"><?php echo htmlspecialchars($row['CategoryName']); ?></div>
                        <div class="col-md-2 fw-bold">Gender</div>
                        <div class="col-md-2"><?php echo htmlspecialchars($row['Gender']); ?></div>
                    </div>

                    <!-- Address Details Section -->
                    <div class="mb-3 p-2 bg-info text-white fw-bold text-center">Address Details</div>
                    <div class="row border-bottom py-2">
                        <div class="col-md-3 fw-bold">UT/State</div>
                        <div class="col-md-3"><?php echo htmlspecialchars($row['UtState']); ?></div>
                        <div class="col-md-3 fw-bold">District</div>
                        <div class="col-md-3"><?php echo htmlspecialchars($row['District']); ?></div>
                    </div>
                    <div class="row border-bottom py-2">
                        <div class="col-md-3 fw-bold">Tehsil</div>
                        <div class="col-md-3"><?php echo htmlspecialchars($row['Tehsil']); ?></div>
                        <div class="col-md-3 fw-bold">Pincode</div>
                        <div class="col-md-3"><?php echo htmlspecialchars($row['Pincode']); ?></div>
                    </div>
                    <div class="row border-bottom py-2">
                        <div class="col-md-3 fw-bold">Village/Street</div>
                        <div class="col-md-9"><?php echo htmlspecialchars($row['VillageStreet']); ?></div>
                    </div>

                    <!-- Academic and Admission Details Section -->
                    <div class="mb-3 p-2 bg-info text-white fw-bold text-center">Academic and Admission Details</div>
                    <div class="row border-bottom py-2">

                    </div>
                    <div class="row border-bottom py-2">
                        <div class="col-md-3 fw-bold">Date of Admission</div>
                        <div class="col-md-3"><?php echo htmlspecialchars($row['DateOfAdmission']); ?></div>
                        <div class="col-md-3 fw-bold">Selected By</div>
                        <div class="col-md-3"><?php echo htmlspecialchars($row['SelectedBy']); ?></div>
                    </div>
                    <div class="row border-bottom py-2">
                        <div class="col-md-3 fw-bold">Notification Number</div>
                        <div class="col-md-3"><?php echo htmlspecialchars($row['NotificationNumber']); ?></div>
                        <div class="col-md-3 fw-bold">Notification Date</div>
                        <div class="col-md-3"><?php echo htmlspecialchars(date('d-m-Y', strtotime($row['NotificationDate']))); ?></div>
                    </div>
                    <div class="row border-bottom py-2">
                        <div class="col-md-3 fw-bold">Admission Letter</div>
                        <div class="col-md-9">
                            <?php
                            if (!empty($row['UploadedNotice'])) {
                                echo '<a href="uploads/' . htmlspecialchars($row['UploadedNotice']) . '" target="_blank"><i class="bi bi-file-earmark-pdf"></i> View Notice</a>';
                            } else {
                                echo 'N/A';
                            }
                            ?>
                        </div>
                    </div>
                    <div class="row border-bottom py-2">
                        <div class="col-md-2 fw-bold">Rank in the list</div>
                        <div class="col-md-2"><?php echo !empty($row['RankInTheList']) ? htmlspecialchars($row['RankInTheList']) : 'NA'; ?></div>
                        <div class="col-md-2 fw-bold">Serial No. in the list </div>
                        <div class="col-md-2"><?php echo htmlspecialchars($row['SerialNoInNotification']); ?></div>
                        <div class="col-md-2 fw-bold">Obtained Marks (10th) </div>
                        <div class="col-md-2"><?php echo htmlspecialchars($row['Marks']); ?></div>
                        <?php
                        if ($row['BranchChangeStatus'] == "YES") {
                        ?>

                            <div class="col-md-12 fw-bold bg-body-secondary text-center">Branch Change Details </div>
                            <div class="col-md-2 fw-bold">Branch Change Notice No.</div>
                            <div class="col-md-2"><?php echo !empty($row['BranchChangeNoticeNumber'])
                                                        ? htmlspecialchars($row['BranchChangeNoticeNumber'])
                                                        : "N/A"; ?></div>
                            <div class="col-md-2 fw-bold">Notice Date</div>
                            <div class="col-md-2"><?php if (!empty($row['BranchChangeNoticeDate'])) {
                                                        echo htmlspecialchars(date('d-m-Y', strtotime($row['BranchChangeNoticeDate'])));
                                                    } else {
                                                        echo "N/A";
                                                    } ?></div>
                            <div class="col-md-2 fw-bold">Notification</div>
                            <div class="col-md-2">
                                <?php
                                if (!empty($row['BranchChangeNoticeFile'])) {
                                    echo '<a href="uploads/' . htmlspecialchars($row['BranchChangeNoticeFile']) . '" target="_blank"><i class="bi bi-file-earmark-pdf"></i> View Notice</a>';
                                } else {
                                    echo 'N/A';
                                }
                                ?>
                            </div>
                        <?php
                        }
                        ?>

                    </div>

                    <!-- Remarks Section -->
                    <div class="mb-3 p-2 bg-info text-white fw-bold text-center">Remarks</div>
                    <div class="row border-bottom py-2">
                        <div class="col-12 text-center"><?php echo !empty($row['Remarks']) ? htmlspecialchars($row['Remarks']) : 'NA'; ?></div>
                    </div>

                    <?php

                    $yearofadmission = date('y');  // Example input in the format DD-MM-YYYY
                    $admission_year_part = substr($AdmissionNumber, 0, 2);
                    
                  
                    if ($yearofadmission ==$admission_year_part) {

                        echo '<div class="mb-3 p-2 bg-body-secondary text-white fw-bold text-center"><a href="UpdateStudentForm.php" class="btn btn-sm btn-primary">Click to update these details</a></div>';
                    }
                    ?>
                </div>


            <?php

        }

        $stmt->close();
        $con->close();
            ?>

            </div>
    </div>

    <?php include '../footer.php'; ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>