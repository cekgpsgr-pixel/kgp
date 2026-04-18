<?php
include '../connection.php';
if(isset($_GET['q']))
{
    $AdmissionNumber=trim($_GET['q']);
}
$AdmissionNumber = !empty($AdmissionNumber) ? $AdmissionNumber : $_SESSION['RollNumber'];

if (!isset($AdmissionNumber) || strlen($AdmissionNumber) !== 6) {
    echo '
    <div class="alert alert-danger text-center" role="alert">
        Invalid roll number.
    </div>';
}
else{
$_SESSION['RollNumber'] = $AdmissionNumber; // To be Used in UpdateStudentForm.php  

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
        No Candidate Found Against The Roll Number ' . htmlspecialchars($AdmissionNumber) . '
    </div>';
} else {
    $row = $result->fetch_assoc();
?>

    <div class="container mt-4">
        <div class="card">
            <div class="card-header bg-success text-white text-center position-relative">
                <h4 class="mb-0">Student Details</h4>
                <a href="UpdateStudentForm.php" class="btn btn-warning btn-sm position-absolute" style="right: 10px; top: 50%; transform: translateY(-50%);">
                    <i class="bi bi-pencil-square"></i> Edit these details
                </a>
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
                </div>

                <!-- Remarks Section -->
                <div class="mb-3 p-2 bg-info text-white fw-bold text-center">Remarks</div>
                <div class="row border-bottom py-2">
                    <div class="col-12 text-center"><?php echo !empty($row['Remarks']) ? htmlspecialchars($row['Remarks']) : 'NA'; ?></div>
                </div>
            </div>
        </div>
    </div>


<?php
}
}
?>