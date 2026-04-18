<?php
include 'CheckLogIn.php';
include '../connection.php';
$Year=$_SESSION['Year'];
$datePattern = '%-' . $Year;
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-icons/1.10.5/font/bootstrap-icons.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <!-- Navigation Bar -->
    <?php
    include "riban.php";
    include "menu.php";
    ?>

    <div class="container">
        <div class="row">
            <div class="col-12">
                <div class="table-responsive">
                    <table class="table table-bordered table-striped">
                        <thead class="table-light text-center">
                            <tr>
                                <th colspan="8">
                                    <h4>Student List Grouped by Branch, District, Tehsil, and Roll Number Admission Year: <Font color="red"><?php echo $Year; ?></Font></h4>

                                    <a href="DownloadDWBW_pdf.php" class="btn btn-success btn-sm">
                                        <i class="bi bi-download"></i> Download in PDF
                                    </a>

                                </th>
                            </tr>
                            <tr class="table-info">
                                <th>Roll No</th>
                                <th>Candidate Name</th>
                                <th>Parentage</th>
                                <th>Phone Number</th>
                                <th>District</th>
                                <th>Tehsil</th>
                                <th>Village</th>
                                <th>Pincode</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            // SQL query to fetch branches
                            $sqlBranches = "SELECT BranchCode, BranchName FROM branches";
                            $stmtBranches = $con->prepare($sqlBranches);
                            $stmtBranches->execute();
                            $branches = $stmtBranches->get_result();

                            // Loop through each branch
                            while ($branch = $branches->fetch_assoc()) {
                                $branchCode = $branch['BranchCode'];
                                $branchName = $branch['BranchName'];

                                // Display the branch name
                                echo '<tr class="table-secondary"><td colspan="8" class="text-center"><strong>Branch: ' . $branchName . '</strong></td></tr>';

                                // SQL query to fetch student data for the current branch
                                $sqlStudents = "SELECT AdmissionNumber, StudentName, Parentage, MobieNumber, District, Tehsil, VillageStreet, Pincode
                                                FROM admissions
                                                WHERE BranchCode = ? AND AdmissionStatus = 'Active' AND DateOfAdmission LIKE ?
                                                ORDER BY District, Tehsil, AdmissionNumber ASC";
                                $stmtStudents = $con->prepare($sqlStudents);
                                $stmtStudents->bind_param('is', $branchCode,$datePattern);
                                $stmtStudents->execute();
                                $resultStudents = $stmtStudents->get_result();

                                // Initialize variables to track current district and tehsil
                                $currentDistrict = '';
                                $currentTehsil = '';

                                // Loop through students for the current branch
                                if ($resultStudents->num_rows == 0) {
                                  echo'<tr><td colspan="8" class="text-danger text-center">No Condidate found</td></tr>';
                                } else {
                                while ($row = $resultStudents->fetch_assoc()) {
                                    // Check if the district has changed


                                    // Display student information
                                    echo '<tr>
                                        <td>' . $row['AdmissionNumber'] . '</td>
                                        <td>' . $row['StudentName'] . '</td>
                                        <td>' . $row['Parentage'] . '</td>
                                        <td>' . $row['MobieNumber'] . '</td>
                                        <td>' . $row['District'] . '</td>
                                        <td>' . $row['Tehsil'] . '</td>
                                        <td>' . $row['VillageStreet'] . '</td>
                                        <td>' . $row['Pincode'] . '</td>
                                    </tr>';
                                }
                            }
                        }
                            ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <?php include '../footer.php'; ?>
</body>

</html>