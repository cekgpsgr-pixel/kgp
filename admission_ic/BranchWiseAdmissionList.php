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

        <div class="row">
            <div class="col-12">
                <div class="table-responsive">
                    <table class="table table-bordered table-striped">
                        <thead class="table-light text-center">
                            <tr>
                                <th colspan="10">
                                    <h4>Branch Wise Student List of Admission Year: <Font color="red"><?php echo $Year; ?></Font></h4>
                                    <a href="Download_pdf.php" class="btn btn-success btn-sm">
                                        <i class="bi bi-download"></i> Download PDF
                                    </a>
                                </th>
                            </tr>
                        </thead>
                        <?php
                        $sql = "SELECT * FROM branches";
                        $stmt = $con->prepare($sql);
                        $stmt->execute();
                        $result = $stmt->get_result();

                        while ($row = $result->fetch_assoc()) {
                            $BranchCode = $row['BranchCode'];
                            $BranchName = $row['BranchName'];
                            echo '<tr class="table-info text-center">
                                <th colspan="10">Branch: ' . $BranchName . '</th>
                            </tr>';
                            $sql1 = "SELECT * FROM admissions WHERE BranchCode=$BranchCode AND AdmissionStatus='Active' AND DateOfAdmission LIKE ? ORDER BY AdmissionNumber ASC";
                            $stmt1 = $con->prepare($sql1);
                            
                            $stmt1->bind_param('s', $datePattern);
                            $stmt1->execute();
                            $result1 = $stmt1->get_result();

                            if ($result1->num_rows == 0) {
                                echo '<tr>
                                    <td colspan="10" class="text-center text-danger">No candidates admitted in ' . $BranchName . '</td>
                                </tr>';
                            } else {
                                echo '<tr class="table-light text-center">
                                    <th>#</th>
                                    <th>Roll No</th>
                                    <th>Candidate Name</th>
                                    <th>Parentage</th>
                                    <th>Date of Birth</th>
                                    <th>Mobile Number</th>
                                    <th>Parent Phone No</th>
                                    <th>Marks 10th/12th</th>
                                    <th>Category</th>
                                    <th>Email ID</th>
                                </tr>';

                                $i = 1;
                                while ($row1 = $result1->fetch_assoc()) {
                                    $date = date_create($row1['DOB']);
                                    $formattedDate = date_format($date, "d-m-Y");

                                    $CategoryCode = $row1['CategoryCode'];
                                    $sql3 = "SELECT * FROM categories WHERE CategoryCode=$CategoryCode";
                                    $stmt3 = $con->prepare($sql3);
                                    $stmt3->execute();
                                    $result3 = $stmt3->get_result();
                                    $row3 = $result3->fetch_assoc();
                                    $Category = $row3['CategoryName'];

                                    echo '<tr>
                                        <td class="text-center">' . $i . '</td>
                                        <td class="text-center">' . $row1['AdmissionNumber'] . '</td>
                                        <td>' . $row1['StudentName'] . '</td>
                                        <td>' . $row1['Parentage'] . '</td>
                                        <td class="text-center">' . $formattedDate . '</td>
                                        <td>' . $row1['MobieNumber'] . '</td>
                                        <td>' . $row1['ParentContactNmber'] . '</td>
                                        <td class="text-center">' . $row1['Marks'] . '</td>
                                        <td class="text-center">' . $Category . '</td>
                                        <td>' . $row1['Email'] . '</td>
                                    </tr>';
                                    $i++;
                                }
                            }
                        }
                        ?>
                    </table>
                </div>
            </div>
        </div>
    </div>
    
    <?php include '../footer.php'; ?>
</body>

</html>
