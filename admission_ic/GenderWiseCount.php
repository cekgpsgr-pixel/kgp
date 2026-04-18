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
    <div class="container mt-4">
        <?php
        include "riban.php";
        include "menu.php";
        ?>
    </div>

    <div class="row mt-4">
        <div class="col-12">
            <div class="card shadow-sm">
                <div class="card-header text-center bg-success text-white">
                    <h4>Branch Wise Gender Count Year : <Font color="red"><?php echo $Year; ?></Font></h4>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                    <table class="table table-bordered table-striped">
                                <thead class="table-success">
                                    <tr>
                                        <th>#</th>
                                        <th>Branch</th>
                                        <th class="text-center">Male</th>
                                        <th class="text-center">Female</th>
                                        <th class="text-center">Total</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $i = 1;
                                    $totalAdmissions = 0;
                                    $totalMale = 0;
                                    $totalFemale = 0;
                                    $sql = "SELECT * FROM branches";
                                    $stmt = $con->prepare($sql);
                                    $stmt->execute();
                                    $result = $stmt->get_result();

                                    while ($row = $result->fetch_assoc()) {
                                        $BranchCode = $row['BranchCode'];

                                        $sqlMale = "SELECT count(*) FROM admissions WHERE BranchCode=? AND AdmissionStatus='Active' AND Gender='Male' AND DateOfAdmission LIKE ?";
                                        $statementMale = $con->prepare($sqlMale);
                                        $statementMale->bind_param('ss', $BranchCode, $datePattern);
                                        $statementMale->execute();
                                        $resultMale = $statementMale->get_result();
                                        $TotalMale = (int)$resultMale->fetch_row()[0];

                                        $sqlFemale = "SELECT count(*) FROM admissions WHERE BranchCode=? AND AdmissionStatus='Active' AND Gender='Female' AND DateOfAdmission LIKE ?";
                                        $statementFemale = $con->prepare($sqlFemale);
                                        $statementFemale->bind_param('ss', $BranchCode, $datePattern);
                                        $statementFemale->execute();
                                        $resultFemale = $statementFemale->get_result();
                                        $TotalFemale = (int)$resultFemale->fetch_row()[0];

                                        $branchTotal = $TotalMale + $TotalFemale;
                                        $totalAdmissions += $branchTotal;
                                        $totalMale += $TotalMale;
                                        $totalFemale += $TotalFemale;

                                        echo '<tr>
                                            <td>' . $i . '</td>
                                            <td>' . $row['BranchName'] . '</td>
                                            <td class="text-center">' . $TotalMale . '</td>
                                            <td class="text-center">' . $TotalFemale . '</td>
                                            <td class="text-center">' . $branchTotal . '</td>
                                        </tr>';
                                        $i++;
                                    }
                                    ?>
                                    <tr class="fw-bold">
                                        <td colspan="2" class="text-center">Total Admissions</td>
                                        <td class="text-center"><?php echo $totalMale; ?></td>
                                        <td class="text-center"><?php echo $totalFemale; ?></td>
                                        <td class="text-center"><?php echo $totalAdmissions; ?></td>
                                    </tr>
                                </tbody>
                            </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
    </div>

    <?php include '../footer.php'; ?>
</body>

</html>