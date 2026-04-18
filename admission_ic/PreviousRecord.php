<?php
include 'CheckLogIn.php';
include '../connection.php';
if (isset($_SESSION['RollNumber'])) {
    unset($_SESSION['RollNumber']);
}
unset($_SESSION['Success']);
unset($_SESSION['PreviousURL']);
unset($_SESSION['Update']);
$yearofadmission = isset($_SESSION['Year1']) ? $_SESSION['Year1'] : $_POST['yearofadmission'];
$_SESSION['PreviousRecord']="PreviousRecord";
$_SESSION['Year'] = $yearofadmission;
$_SESSION['Year1'] = $yearofadmission;
$Year = $_SESSION['Year']; // Retrieve the year from session
$datePattern = '%-' . $Year;
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admission Portal</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-icons/1.10.5/font/bootstrap-icons.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <!-- Navigation Bar -->
    <?php
    include "riban.php";
    include "menu.php";
    ?>


    <!-- Responsive Table Section -->
    <div class="card mb-4">
        <div class="card-header bg-teal text-white">
            <h5 class="card-title text-center mb-0">Admission Status of Year: <i class="text-danger"><?php echo $yearofadmission; ?></i>
                <?php
                // Sample admission year (you can fetch it from your database)
                $admission_year = $yearofadmission;  // This is the year the student was admitted
                $admission_month = 7;    // Assuming admission month is always July

                // Get the current year and month
                $current_year = date('Y');
                $current_month = date('m');

                // Calculate how many months have passed since admission
                $months_since_admission = (($current_year - $admission_year) * 12) + ($current_month - $admission_month);

                // Determine the expected semester

                if ($months_since_admission < 7) {
                    echo " Expected Semester of students is :<font color='red'> 1st Semester</font>";
                } elseif ($months_since_admission < 12) {
                    echo " Expected Semester of students is :<font color='red'> 2nd Semester</font>";
                } elseif ($months_since_admission < 18) {
                    echo " Expected Semester of students is :<font color='red'> 3rd Semester</font>";
                } elseif ($months_since_admission < 24) {
                    echo " Expected Semester of students is :<font color='red'> 4th Semester</font>";
                } elseif ($months_since_admission < 30) {
                    echo " Expected Semester of students is :<font color='red'> 5th Semester</font>";
                } elseif ($months_since_admission < 36) {
                    echo " Expected Semester of students is :<font color='red'> 6th Semester</font>";
                } else {
                    echo "Expected Semester: Passout";
                } ?>
            </h5>
        </div>
        <div class="table-responsive">
            <table class="table table-bordered table-striped">
                <thead class="table-success">
                    <tr>
                        <th>#</th>
                        <th>Branch</th>
                        <th class="text-center">Total Admitted</th>
                        <th class="text-center">Short Fall</th>
                        <th class="text-center">Total Intake</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $i = 1;
                    $t = 0;
                    $sf = 0;
                    $a = 0;
                    $branchNames = [];
                    $admittedData = [];

                    $sql = "SELECT * FROM branches b,intakebranchwise t WHERE t.BranchCode=b.BranchCode";
                    $stmt = $con->prepare($sql);
                    $stmt->execute();
                    $result = $stmt->get_result();
                    while ($row = $result->fetch_assoc()) {
                        $BranchCode = $row['BranchCode'];
                        $sql = "SELECT count(*) FROM admissions WHERE BranchCode=? AND AdmissionStatus='Active' AND DateOfAdmission LIKE ?";
                        $statement = $con->prepare($sql);

                        // Bind both parameters: 's' for both BranchCode and datePattern
                        $statement->bind_param('ss', $BranchCode, $datePattern);

                        $statement->execute();
                        $result1 = $statement->get_result();
                        $row1 = $result1->fetch_row();
                        $TotalAdmitted = (int)$row1[0];
                        $a += $TotalAdmitted;
                        $BT = ((int)$row['Totalitake'] - $TotalAdmitted);

                        echo '<tr>';
                        echo '<td>' . $i . '</td>';

                        if ($BT <= 0) {
                            echo '<td>' . $row['BranchName'] . ' <span class="badge bg-danger">Admission Full</span></td>';
                        } else {
                            echo '<td>' . $row['BranchName'] . '</td>';
                        }

                        if ($BT < 0) {
                            $Extra = - ($BT);
                            echo '<td class="text-center">' . $row['Totalitake'] . ' <span class="text-danger">+' . $Extra . '</span></td>';
                        } else {
                            echo '<td class="text-center">' . $TotalAdmitted . '</td>';
                        }

                        echo '<td class="text-center">' . max(0, $BT) . '</td>';
                        echo '<td class="text-center">' . $row['Totalitake'] . '</td>';
                        echo '</tr>';

                        $branchNames[] = $row['BranchName'];
                        $admittedData[] = $TotalAdmitted;
                        $Totalintake[] = $row['Totalitake'];

                        $i++;
                        $t += (int)$row['Totalitake'];
                        $sf += max(0, $BT);
                    }
                    ?>
                    <tr class="fw-bold">
                        <td colspan="2" class="text-center">Total</td>
                        <td class="text-center"><?php echo $a; ?></td>
                        <td class="text-center"><?php echo $sf > 0 ? $sf : '<span class="text-success">00</span>'; ?></td>
                        <td class="text-center"><?php echo $t; ?></td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Chart Section -->
    <div class="card mb-4">
        <div class="card-header bg-primary text-white">


            <h5 class="card-title text-center mb-0">Admission Overview of Year: <?php echo $yearofadmission; ?></h5>
        </div>
        <div class="card-body">
            <div class="chart-container">
                <div class="chart-box col-md-3">
                    <canvas id="admissionChart"></canvas>
                </div>
                <div class="chart-box col-md-3">
                    <canvas id="admissionPieChart"></canvas>
                </div>
            </div>
        </div>
    </div>

    <?php include '../footer.php'; ?>

    <script>
        // Bar Chart Data
        const ctxBar = document.getElementById('admissionChart');
        const admissionChart = new Chart(ctxBar, {
            type: 'bar',
            data: {
                labels: <?php echo json_encode($branchNames); ?>,
                datasets: [{
                        label: 'Total Admitted',
                        data: <?php echo json_encode($admittedData); ?>,
                        backgroundColor: 'rgba(76, 175, 80, 0.7)',
                        borderColor: 'rgba(76, 175, 80, 1)',
                        borderWidth: 1
                    },
                    {
                        label: 'Total Intake',
                        data: <?php echo json_encode($Totalintake); ?>,
                        backgroundColor: 'rgba(33, 150, 243, 0.7)',
                        borderColor: 'rgba(33, 150, 243, 1)',
                        borderWidth: 1
                    }
                ]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        position: 'top',
                    },
                },
                scales: {
                    x: {
                        beginAtZero: true,
                    },
                    y: {
                        beginAtZero: true,
                    }
                }
            }
        });

        // Pie Chart Data
        const ctxPie = document.getElementById('admissionPieChart');
        const admissionPieChart = new Chart(ctxPie, {
            type: 'pie',
            data: {
                labels: <?php echo json_encode($branchNames); ?>,
                datasets: [{
                    label: 'Admissions by Branch',
                    data: <?php echo json_encode($admittedData); ?>,
                    backgroundColor: [
                        'rgba(255, 99, 132, 0.7)',
                        'rgba(54, 162, 235, 0.7)',
                        'rgba(255, 206, 86, 0.7)',
                        'rgba(75, 192, 192, 0.7)',
                        'rgba(153, 102, 255, 0.7)',
                        'rgba(255, 159, 64, 0.7)',
                        'rgba(0, 128, 128, 0.7)',
                        'rgba(255, 105, 180, 0.7)',
                        'rgba(255, 165, 0, 0.7)',
                        'rgba(123, 104, 238, 0.7)'
                    ],
                    borderColor: [
                        'rgba(255, 99, 132, 1)',
                        'rgba(54, 162, 235, 1)',
                        'rgba(255, 206, 86, 1)',
                        'rgba(75, 192, 192, 1)',
                        'rgba(153, 102, 255, 1)',
                        'rgba(255, 159, 64, 1)',
                        'rgba(0, 128, 128, 1)',
                        'rgba(255, 105, 180, 1)',
                        'rgba(255, 165, 0, 1)',
                        'rgba(123, 104, 238, 1)'
                    ],
                    borderWidth: 1
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: {
                            fontSize: 8,
                            boxWidth: 15,
                            padding: 10,
                            filter: function(legendItem, chartData) {
                                return true;
                            },
                            generateLabels: function(chart) {
                                let labels = Chart.defaults.plugins.legend.labels.generateLabels(chart);
                                let rows = [];
                                for (let i = 0; i < labels.length; i += 5) {
                                    rows.push(labels.slice(i, i + 5));
                                }
                                return rows.flat();
                            }
                        }
                    }
                }
            }
        });
    </script>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>