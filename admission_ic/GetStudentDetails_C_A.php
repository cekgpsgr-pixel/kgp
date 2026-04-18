<?php
include '../connection.php';
// Check if the session variable for RollNumber is set
$isSessionSet = isset($_SESSION['RollNumber']) ? 'true' : 'false';

if (isset($_GET['q'])) {
    $q = trim($_GET['q']);
}
$RollNumber = !empty($q) ? $q : $_SESSION['RollNumber'];
$date = date('y'); // Get last two digits of the year
if (!isset($RollNumber) || strlen($RollNumber) !== 6 || substr($RollNumber, 0, 2) !== $date) {
    echo '
    <div class="alert alert-danger text-center" role="alert">
        Invalid Roll Number/ Admission Cencel Option Not Allowed For The Roll Number :' . $RollNumber . '.
    </div>';
} else {
    $_SESSION['RollNumber'] = $RollNumber; //used in CancelAdmissionAction.php 
    $sql = "SELECT * FROM  admissions WHERE AdmissionNumber=? AND AdmissionStatus='Active';";
    $statement = $con->prepare($sql);
    $statement->bind_param('s', $RollNumber);
    $statement->execute();
    $result = $statement->get_result();
    $Count = $result->num_rows;
    if ($Count == 0) {
        echo '
    <div class="row text-center">
        <div class="list-group">
            <div class="col-lg-12 col-md-12 col-sm-12 text-center">
                <div class="text-center">
                    <div class="alert alert-danger" role="alert">
                        No Candidate Found Against The Roll Number ' . $RollNumber . '
                    </div>
                </div>
            </div>
        </div>
    </div>';
    } else {
        $row = $result->fetch_assoc();
        $AdmissionNumber = $row['AdmissionNumber'];
        $MobileNumber = $row['MobieNumber'];
        $FullName = $row['StudentName'];
        $ParentMobileNumber = $row['ParentContactNmber'];
        $Parentage = $row['Parentage'];
        $BranchCode = $row['BranchCode'];
        $CategoryCode = $row['CategoryCode'];
        $Gender = $row['Gender'];
        $DOB = $row['DOB'];
        $Email = $row['Email'];
        $Remarks = $row['Remarks'];
?>

        <div class="container">
            <div class="row mb-3">
                <div class="col-12">
                    <div class="alert alert-primary d-flex justify-content-between align-items-center" role="alert">
                        <h4 class="text-danger mb-0">To cancel admission, click the cancel admission button</h4>
                        <button type="button" class="btn btn-sm btn-danger" data-bs-toggle="modal" data-bs-target="#cancelModal">
                            <i class="bi bi-trash"></i> Cancel Admission
                        </button>
                    </div>
                </div>
            </div>


            <div class="modal fade" id="cancelModal" tabindex="-1" aria-labelledby="cancelModalLabel" aria-hidden="true">
                <div class="modal-dialog modal-sm modal-dialog-centered">
                    <div class="modal-content">
                        <form id="branchChangeForm" action="CancelAdmissionAction.php" method="POST">
                            <div class="modal-header d-flex justify-content-between align-items-center w-100">
                                <i class="bi bi-exclamation-triangle-fill text-warning" style="font-size: 2rem;"></i>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <div class="modal-body">
                                <input type="hidden" name="RollNumber" value="<?php echo $RollNumber; ?>">
                                <div class="mb-3">
                                    <label for="reason" class="form-label text-danger">
                                        <h5 class="modal-title text-danger" id="cancelModalLabel">
                                            Are You Sure You Want to Cancel Admission for Roll Number <?php echo $RollNumber; ?>?
                                            If Yes Please Enter The </h5><strong>Reason For Cancellation:</strong>
                                    </label>
                                    <textarea name="reason" id="reason" class="form-control" rows="3"></textarea>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Back</button>
                                <button type="submit" class="btn btn-danger">Yes, Cancel Admission</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>




            <div class="row">
                <div class="col-md-6">
                    <div class="p-3 border bg-light">
                        <strong>Roll Number:</strong>
                        <span class="bg-warning text-dark"><strong><?php echo $AdmissionNumber; ?></strong></span>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="p-3 border bg-light">
                        <strong>Candidate Name:</strong>
                        <span><?php echo $FullName; ?></span>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-md-6">
                    <div class="p-3 border bg-light">
                        <strong>Parentage:</strong>
                        <span><?php echo $Parentage; ?></span>
                    </div>
                </div>
                <div class="col-md-6">
                    <?php
                    $sql1 = "SELECT * FROM branches WHERE BranchCode=?";
                    $stmt1 = $con->prepare($sql1);
                    $stmt1->bind_param('s', $BranchCode);
                    $stmt1->execute();
                    $result1 = $stmt1->get_result();
                    $row1 = $result1->fetch_assoc();
                    $Branch = $row1['BranchName'];

                    $sql2 = "SELECT * FROM categories WHERE CategoryCode=?";
                    $stmt2 = $con->prepare($sql2);
                    $stmt2->bind_param('s', $CategoryCode);
                    $stmt2->execute();
                    $result2 = $stmt2->get_result();
                    $row2 = $result2->fetch_assoc();
                    $Category = $row2['CategoryName'];
                    ?>
                    <div class="p-3 border bg-light">
                        <strong>Branch Allotted:</strong>
                        <span><?php echo $Branch; ?></span>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-md-6">
                    <div class="p-3 border bg-light">

                        <strong>Mobile No.:</strong>
                        <span><?php echo $MobileNumber; ?></span>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="p-3 border bg-light">
                        <strong>Parent Contact No.:</strong>
                        <span><?php echo $ParentMobileNumber; ?></span>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-md-6">
                    <div class="p-3 border bg-light">
                        <strong>Category:</strong>
                        <span><?php echo $Category; ?></span>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="p-3 border bg-light">
                        <strong>Gender:</strong>
                        <span><?php echo $Gender; ?></span>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-md-6">
                    <div class="p-3 border bg-light">
                        <strong>Date of Birth:</strong>
                        <span><?php echo date_format(date_create($DOB), "d-m-Y"); ?></span>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="p-3 border bg-light">
                        <strong>Email:</strong>
                        <span><?php echo $Email; ?></span>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-12">
                    <div class="p-3 border bg-light">
                        <strong>Remarks:</strong>
                        <span><?php echo $Remarks; ?></span>
                    </div>
                </div>
            </div>
        </div>
<?php
    }
}
?>
<!-- Bootstrap JS and dependencies -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<?php

// Check if RollNumber session variable is set
$isSessionSet = isset($_SESSION['RollNumber']) ? 'true' : 'false';

// Check if ERROR1 is set and not equal to 'CancelThroughSearch'
$shouldShowModal = ($isSessionSet === 'true' && isset($_SESSION['ERROR1']) && $_SESSION['ERROR1'] !== 'CancelThroughSearch') ? 'true' : 'false';

// Debugging: Uncomment these lines to verify the session values
// echo "RollNumber is set: " . $isSessionSet . "<br>";
// echo "ERROR1 value: " . ($_SESSION['ERROR1'] ?? 'Not set') . "<br>";
// echo "Should show modal: " . $shouldShowModal . "<br>";
?>

<script>
    // Check if the modal should be shown (passed from PHP)
    const shouldShowModal = <?php echo $shouldShowModal === 'true' ? 'true' : 'false'; ?>;

    // Debugging: Uncomment this line to verify the condition in the browser console
    // console.log("Should show modal:", shouldShowModal);

    // Automatically open the modal if conditions are met
    if (shouldShowModal) {
        const cancelModal = new bootstrap.Modal(document.getElementById('cancelModal'));
        cancelModal.show();
    }
</script>