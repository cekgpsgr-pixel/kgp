<?php
include 'CheckLogIn.php';
include '../connection.php';
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <div class="container">
    <?php
    include "riban.php";
    include "menu.php";
    ?>

        <div class="row text-center">
            <div class="col-12">
                <h4 class="text-center">Branch wise list of students with deficient documents</h4>
                <p class="text-danger">
                    <i>Note: This is a system-generated report. It contains all students with remarks filled in the database.</i>
                </p>
            </div>
        </div>

        <div class="row">
            <div class="table-responsive">
                <table class="table table-bordered table-striped">
                    <?php
                    $sql = "SELECT * FROM branches";
                    $stmt = $con->prepare($sql);
                    $stmt->execute();
                    $result = $stmt->get_result();

                    while ($row = $result->fetch_assoc()) {
                        $i = 1;
                        $BranchCode = $row['BranchCode'];
                        $BranchName = $row['BranchName'];

                        echo '<thead class="bg-info text-white">
                                <tr>
                                    <th colspan="5" class="text-center">Branch: ' . $BranchName . '</th>
                                </tr>
                              </thead>';

                        $sql1 = "SELECT * FROM admissions WHERE BranchCode=$BranchCode AND AdmissionStatus='Active' AND Remarks !=''";
                        $stmt1 = $con->prepare($sql1);
                        $stmt1->execute();
                        $result1 = $stmt1->get_result();

                        $NoOfAdmissions = $result1->num_rows;

                        if ($NoOfAdmissions == 0) {
                            echo '<tr>
                                    <td colspan="5" class="text-center text-danger"><i>No candidates found in ' . $BranchName . '</i></td>
                                  </tr>';
                        } else {
                            echo '<thead class="bg-light">
                                    <tr>
                                        <th class="text-center">#</th>
                                        <th class="text-center">Roll No</th>
                                        <th>Candidate Name <br>Parentage</th>
                                        <th class="text-center">Mobile Number</th>
                                        <th>Remarks</th>
                                    </tr>
                                  </thead>
                                  <tbody>';

                            while ($row1 = $result1->fetch_assoc()) {
                                echo '<tr>
                                        <td class="text-center">' . $i . '</td>
                                        <td class="text-center">' . $row1['AdmissionNumber'] . '</td>
                                        <td>' . $row1['StudentName'] . '<br>S/o-D/o: ' . $row1['Parentage'] . '</td>
                                        <td class="text-center">' . $row1['MobieNumber'] . '</td>
                                        <td>' . $row1['Remarks'] . '</td>
                                      </tr>';
                                $i++;
                            }
                            echo '</tbody>';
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
