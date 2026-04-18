<?php
include 'CheckLogIn.php';
include '../connection.php';
$Year = $_SESSION['Year'];
$datePattern = '%-' . $Year;
$SelectionType=$_POST['SelectionType'];
$_SESSION['SelectionType']=$SelectionType;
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
                            <th colspan="7">
                                <h4>Selection Mode Branch wise: <font color="red"><?php echo $Year; ?></font></h4>
                                <a href="Download_pdf_SelectionMode.php" class="btn btn-success btn-sm">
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
                            <th colspan="7">Branch: ' . $BranchName . '</th>
                        </tr>';

                        $sql1 = "SELECT AdmissionNumber, StudentName, SelectedBy, NotificationNumber,NotificationDate, UploadedNotice
                                 FROM admissions 
                                 WHERE BranchCode = ? AND SelectedBy=? AND AdmissionStatus = 'Active' 
                                 AND DateOfAdmission LIKE ? 
                                 ORDER BY FIELD(SelectedBy, 'JKBOTE', 'COLLEGE'), AdmissionNumber ASC";
                        $stmt1 = $con->prepare($sql1);
                        $stmt1->bind_param('sss', $BranchCode,$SelectionType,$datePattern);
                        $stmt1->execute();
                        $result1 = $stmt1->get_result();

                        if ($result1->num_rows == 0) {
                            echo '<tr>
                                <td colspan="7" class="text-center text-danger">No candidates admitted in ' . $BranchName . '</td>
                            </tr>';
                        } else {
                            echo '<tr class="table-light text-center">
                                <th>#</th>
                                <th>Roll No</th>
                                <th>Candidate Name</th>
                                <th>Selected By</th>
                                <th>Notification No</th>
                                <th>Notification Date</th>
                                <th>Notification File</th>
                            </tr>';

                            $i = 1;
                            while ($row1 = $result1->fetch_assoc()) {
                                echo '<tr>
                                    <td class="text-center">' . $i . '</td>
                                    <td class="text-center">' . $row1['AdmissionNumber'] . '</td>
                                    <td>' . $row1['StudentName'] . '</td>
                                    <td class="text-center">' . $row1['SelectedBy'] . '</td>
                                    <td class="text-center">' . $row1['NotificationNumber'] . '</td>
                                    <td class="text-center">' .date("d-m-Y", strtotime($row1['NotificationDate'])). '</td>
                                    <td class="text-center">';
                                
                                if ($row1['SelectedBy'] == 'COLLEGE' && !empty($row1['UploadedNotice'])) {
                                    echo '<a href="uploads/' . $row1['UploadedNotice'] . '" target="_blank">
                                        <i class="bi bi-file-earmark-text"></i> View File
                                    </a>';
                                } else {
                                    echo 'N/A';
                                }

                                echo '</td></tr>';
                                $i++;
                            }
                        }
                    }
                    ?>
                </table>
            </div>
        </div>
    </div>

    <?php include '../footer.php'; ?>
</body>
</html>
