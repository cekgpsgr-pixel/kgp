<?php
include 'CheckLogIn.php';
include '../connection.php';

$Year = $_SESSION['Year'];

// Fetch form data
$selectionMode = $_POST['selectionMode'];
$admissionTypes = isset($_POST['admissionType']) ? $_POST['admissionType'] : [];

// Initialize WHERE clause
$whereClause = "";

// Handle admission types (if multiple types are selected, include them in the WHERE clause)
if (!empty($admissionTypes)) {
    $admissionTypesString = "'" . implode("', '", $admissionTypes) . "'";
    $whereClause .= "WHERE SelectedBy IN ($admissionTypesString)";
}

// Handle Single Date Selection
if ($selectionMode === "single" && !empty($_POST['singleDate'])) {
    $singleDate = date('d-m-Y', strtotime($_POST['singleDate'])); // Convert to DD-MM-YYYY
    $whereClause .= (empty($whereClause) ? "WHERE " : " AND ") . "DateOfAdmission = '$singleDate'";
}

// Handle Date Range Selection
if ($selectionMode === "range" && !empty($_POST['fromDate']) && !empty($_POST['toDate'])) {
    $fromDate = date('d-m-Y', strtotime($_POST['fromDate'])); // Convert to DD-MM-YYYY
    $toDate = date('d-m-Y', strtotime($_POST['toDate']));     // Convert to DD-MM-YYYY
    $whereClause .= (empty($whereClause) ? "WHERE " : " AND ") . "STR_TO_DATE(DateOfAdmission, '%d-%m-%Y') BETWEEN STR_TO_DATE('$fromDate', '%d-%m-%Y') AND STR_TO_DATE('$toDate', '%d-%m-%Y')";
}

// SQL Query to Fetch Admissions
$sql = "SELECT 
            a.AdmissionNumber, 
            a.StudentName, 
            a.MobieNumber, 
            a.BranchCode, 
            a.CategoryCode, 
            a.Gender, 
            a.DOB, 
            a.DateOfAdmission, 
            a.SelectedBy, 
            b.BranchName, 
            c.CategoryName
        FROM admissions a
        LEFT JOIN branches b ON a.BranchCode = b.BranchCode
        LEFT JOIN categories c ON a.CategoryCode = c.CategoryCode
        $whereClause 
        AND a.AdmissionStatus = 'Active'
        ORDER BY STR_TO_DATE(a.DateOfAdmission, '%d-%m-%Y') DESC";
        $_SESSION['SQLQUERY']=$sql;


$result = mysqli_query($con, $sql); // Ensure correct connection variable
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Admission List</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <?php include "riban.php";
    include "menu.php"; ?>
    <div class="container mt-4">
        <h3 class="text-center text-primary">Date Wise Admissions of Year :<Font color="red"> <?php echo $Year;?> </Font><a href="Download_pdf_ADWL.php" class="btn btn-success btn-sm">
                                        <i class="bi bi-download"></i> Download in PDF
                                    </a></h3>

        <?php if (mysqli_num_rows($result) > 0) { ?>
            <div class="table-responsive">
                <table class="table table-bordered table-hover">
                    <thead class="table-dark">
                        <tr>
                            <th>#</th>
                            <th>Admission Date</th>
                            <th>Selected By</th>
                            <th>Roll Number</th>
                            <th>Condidate Name</th>
                            <th>Branch Alloted</th>
                            <th>Category</th>
                            <th>Gender</th>
                            <th>DOB</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        $i=1;
                        while ($row = mysqli_fetch_assoc($result)) { ?>
                            <tr>
                            <td><?php echo $i; ?></td>
                                <td><?php echo $row['DateOfAdmission']; ?></td>
                                <td><?php echo $row['SelectedBy']; ?></td>
                                <td><?php echo $row['AdmissionNumber']; ?></td>
                                <td><?php echo $row['StudentName']; ?></td>
                                <td><?php echo $row['BranchName']; ?></td>
                                <td><?php echo $row['CategoryName']; ?></td>
                                <td><?php echo $row['Gender']; ?></td>
                                <td><?php echo $row['DOB']; 
                                $i++;
                                ?></td>
                            </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        <?php } else { ?>
            <div class="alert alert-warning text-center">No records found for the selected criteria.</div>
        <?php } ?>

        <div class="text-center mt-3">
            <a href="AdmissionDateWiseListForm.php" class="btn btn-secondary"><i class="bi bi-arrow-left"></i> Go Back</a>
        </div>
    </div>

    <?php include '../footer.php'; ?>
</body>

</html>

<?php mysqli_close($con); ?>