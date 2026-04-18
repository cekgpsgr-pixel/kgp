<?php
session_start();
include '../connection.php';
$RollNumber = $_GET['q'];
$date = date('y'); // Get last two digits of the year

if (!isset($RollNumber) || strlen($RollNumber) !== 6 || substr($RollNumber, 0, 2) !== $date) {
    echo '
    <div class="alert alert-danger text-center" role="alert">
        Invalid Roll Number/ Branch Change Not Allowed For The Roll Number :'.$RollNumber.'.
    </div>';
} else {
    $_SESSION['RollNumber'] = $RollNumber; // used in BranchChange3.php
    $sql = "SELECT A.*,B.BranchName,C.CategoryName FROM admissions AS A JOIN branches AS B ON A.BranchCode = B.BranchCode
        JOIN categories AS C ON A.CategoryCode = C.CategoryCode WHERE A.AdmissionNumber = ? AND A.AdmissionStatus = 'Active';
";
    $statement = $con->prepare($sql);
    $statement->bind_param('s', $RollNumber);
    $statement->execute();
    $result = $statement->get_result();
    $Count = $result->num_rows;
    if ($Count == 0) {
        echo '<div class="alert alert-danger text-center">No Candidate Found Against The Roll Number ' . htmlspecialchars($RollNumber) . '</div>';
    } else {
        $row = $result->fetch_assoc();
        $AdmissionNumber = $row['AdmissionNumber'];
        $FullName = $row['StudentName'];
        $Parentage = $row['Parentage'];
        $BranchCode = $row['BranchCode'];
        $BranchName = $row['BranchName'];
        $_SESSION['OldBranchCode'] = $BranchCode;
        $CategoryCode = $row['CategoryCode'];
        $CategoryName = $row['CategoryName'];
        $Gender = $row['Gender'];
        $DOB = $row['DOB'];
        $Marks = $row['Marks'];
        $Email = $row['Email'];
        $Remarks = $row['Remarks'];
?>


        <div class="container mt-4">

            <div class="card">
                <div class="card-header bg-teal text-white">
                    <h5 class="card-title text-center mb-0">Student Details</h5>
                </div>

                <div class="card-body">
                    <div class="mb-3 p-2 bg-info text-white fw-bold text-center">Academic and Admission Details</div>
                    <div class="row border-bottom py-2">
                        <div class="col-md-3 fw-bold">Roll Number</div>
                        <div class="col-md-3 fw-bold"><span class="bg-warning text-dark"><?php echo htmlspecialchars($row['AdmissionNumber']); ?></span></div>
                        <div class="col-md-3 fw-bold">Current Branch</div>
                        <div class="col-md-3 fw-bold"><span class="bg-warning text-dark"><?php echo htmlspecialchars($row['BranchName']); ?></span></div>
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
                        <div class="col-md-3 fw-bold">Admission Notice</div>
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
                    <div class="mb-3 p-2 bg-info text-white fw-bold text-center">Personal Details</div>

                    <div class="row border-bottom py-2">
                        <div class="col-md-2 fw-bold">Student Name</div>
                        <div class="col-md-2 border-end"><?php echo htmlspecialchars($row['StudentName']); ?></div>
                        <div class="col-md-2 fw-bold">Parentage</div>
                        <div class="col-md-2 border-end"><?php echo htmlspecialchars($row['Parentage']); ?></div>
                        <div class="col-md-2 fw-bold">Mobile Number</div>
                        <div class="col-md-2 border-end"><?php echo htmlspecialchars($row['MobieNumber']); ?></div>
                    </div>
                    <div class="row border-bottom py-2">
                        <div class="col-md-1 fw-bold">Email</div>
                        <div class="col-md-2 border-end"><?php echo htmlspecialchars($row['Email']); ?></div>
                        <div class="col-md-2 fw-bold">DOB</div>
                        <div class="col-md-2 border-end"><?php echo htmlspecialchars(date('d-m-Y', strtotime($row['DOB']))); ?></div>
                        <div class="col-md-1 fw-bold">Category</div>
                        <div class="col-md-1 border-end"><?php echo htmlspecialchars($row['CategoryName']); ?></div>
                        <div class="col-md-1 fw-bold">Gender</div>
                        <div class="col-md-2 border-end"><?php echo htmlspecialchars($row['Gender']); ?></div>
                    </div>
                    <div class="mb-3 p-2 bg-warning-subtle text-black fw-bold text-center">Requirement for Branch change </div>
                    <div class="row mb-3 border rounded p-3 bg-danger-subtle">
                        <div class="col-3 fw-bold text-end border-end">Current Branch:</div>
                        <div class="col-3 text-start"><?php echo htmlspecialchars($BranchName); ?></div>
                        <input type="hidden" name="AlredyAllotedBranch" value="<?php echo $BranchCode; ?>" />
                        <?php
                        if (!isset($_SESSION['form_token'])) {
                            $_SESSION['form_token'] = bin2hex(random_bytes(32));
                        }
                        ?>
                        <input type="hidden" name="form_token" value="<?php echo $_SESSION['form_token']; ?>">
                        <div class="col-3 fw-bold text-end border-end">Select New Branch:</div>
                        <div class="col-3 text-start">
                            <select class="form-select bg-warning-subtle" name="NewBranchCode" required>
                                <option value="" selected disabled>Please Select</option>
                                <?php
                                $sql3 = "SELECT * FROM branches WHERE BranchCode != ?";
                                $stmt3 = $con->prepare($sql3);
                                $stmt3->bind_param('s', $BranchCode);
                                $stmt3->execute();
                                $result = $stmt3->get_result();
                                while ($row1 = $result->fetch_assoc()) {
                                    echo '<option value="' . $row1['BranchCode'] . '">' . htmlspecialchars($row1['BranchName']) . '</option>';
                                }
                                ?>
                            </select>
                        </div>
                    </div>

                    <div class="row mb-3 border rounded p-3 bg-danger-subtle">
                        <div class="col-md-4">
                            <label for="BranchchangeOrderNumber" class="form-label">Branch Change Notification No.:</label>
                            <input type="text" name="BranchchangeOrderNumber" class="form-control bg-warning-subtle" id="BranchchangeOrderNumber" placeholder="Order Number">
                        </div>
                        <div class="col-md-4">
                            <label for="OrderDate" class="form-label">Notificationr Date:</label>
                            <input type="date" name="OrderDate" class="form-control bg-warning-subtle" id="OrderDate" placeholder="Order Date">
                        </div>
                        <div class="col-md-4">
                            <label for="UploadOrder" class="form-label">Notification File (pdf only):</label>
                            <input type="file" name="UploadOrder" class="form-control bg-warning-subtle" id="UploadOrder" accept=".pdf">
                        </div>
                    </div>

                    <!-- Basic Details Section -->


                    <div class="row border-bottom py-2">


                    </div>
                </div>


        <?php
    }
}
        ?>