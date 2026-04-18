<?php
include 'CheckLogIn.php';
include '../connection.php';

// Get the year entered in the form
$yearofadmission = $_POST['yearofadmission'];
$_SESSION['yearofadmission'] = $yearofadmission;

// Create an array of selected columns
$selected_columns = isset($_POST['columns']) ? $_POST['columns'] : [];
$BranchCode = isset($_POST['BranchCode']) ? $_POST['BranchCode'] : '';
$CategoryCode = isset($_POST['CategoryCode']) ? $_POST['CategoryCode'] : '';
$COLLEGE= isset($_POST['COLLEGE']) ? $_POST['COLLEGE'] : '';
$JKBOTE = isset($_POST['JKBOTE']) ? $_POST['JKBOTE'] : '';

// Validate the year
if (empty($yearofadmission) || !is_numeric($yearofadmission) || $yearofadmission < 2024) {
    die("Invalid year of admission.");
}

// Create SQL query dynamically based on selected columns
$columns = ['AdmissionNumber', 'MobieNumber', 'StudentName', 'ParentContactNmber', 'Parentage', 'Gender', 'DOB', 'Marks', 'Email', 'AadhaarNumber', 'AbcID'];
$select_columns = [];

foreach ($columns as $column) {
    if (in_array($column, $selected_columns)) {
        $select_columns[] = $column;
    }
}

if (empty($select_columns)) {
    die("Please select at least one column for the report.");
}
if ($BranchCode != '' && $CategoryCode != '') {
    $sql = "
    SELECT " . implode(', ', $select_columns) . ", b.BranchName, c.CategoryName
    FROM admissions a
    LEFT JOIN branches b ON a.BranchCode = b.BranchCode
    LEFT JOIN categories c ON a.CategoryCode = c.CategoryCode
    WHERE YEAR(STR_TO_DATE(a.DateOfAdmission, '%d-%m-%Y')) = ? AND AdmissionStatus='Active'";
} elseif ($BranchCode != '' && $CategoryCode == '') {
    $sql = "
    SELECT " . implode(', ', $select_columns) . ", b.BranchName
    FROM admissions a
    LEFT JOIN branches b ON a.BranchCode = b.BranchCode
    WHERE YEAR(STR_TO_DATE(a.DateOfAdmission, '%d-%m-%Y')) = ? AND AdmissionStatus='Active'";
} elseif ($BranchCode == '' && $CategoryCode != '') {
    $sql = "
    SELECT " . implode(', ', $select_columns) . ", c.CategoryName
    FROM admissions a
    LEFT JOIN categories c ON a.CategoryCode = c.CategoryCode
    WHERE YEAR(STR_TO_DATE(a.DateOfAdmission, '%d-%m-%Y')) = ? AND AdmissionStatus='Active'";
} else {
    $sql = "
    SELECT " . implode(', ', $select_columns) . "
    FROM admissions a
    WHERE YEAR(STR_TO_DATE(a.DateOfAdmission, '%d-%m-%Y')) = ? AND AdmissionStatus='Active'";
}

// Add COLLEGE/JKBOTE filters
if ($COLLEGE != '' && $JKBOTE == '') {
    $sql .= " AND SelectedBy='COLLEGE'";
} elseif ($COLLEGE == '' && $JKBOTE != '') {
    $sql .= " AND SelectedBy='JKBOTE'";
}

// Ensure ORDER BY is appended correctly
$sql .= " ORDER BY a.AdmissionNumber";
$_SESSION['SQL_QUERY_FOR_EXCEL'] = $sql;
// Prepare and execute the query
$stmt = $con->prepare($sql);
$stmt->bind_param('i', $yearofadmission);
$stmt->execute();
$result = $stmt->get_result();

// HTML structure with Bootstrap styling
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
    <?php include "riban.php"; ?>
    <?php include "menu.php"; ?>

    <div class="row">
        <div class="col-12">
            <div class="table-responsive">
                <table class="table table-bordered table-striped">
                    <thead class="table-light text-center">
                        <tr>
                            <th colspan="15">
                                <h4>Admission Report for the Year: <Font color="red"><?php echo $yearofadmission; ?></Font>
                                </h4>
                                <a href="MasterReport_Excel.php" class="btn btn-success btn-sm">
                                    <i class="bi bi-download"></i> Download in Excel
                                </a>
                            </th>
                        </tr>
                        <tr>
                            <?php
                            $_SESSION['SelectedBY']="";
                        if($COLLEGE!='' && $JKBOTE==''){
                           echo' <th colspan="15">
                                <strong>This list contains students whose admissions were processed by College only
                                </strong>
                            </th>';
                            $_SESSION['SelectedBY']="This list contains students whose admissions were processed by College only";
                        }
                        elseif($COLLEGE=='' && $JKBOTE!=''){
                            echo' <th colspan="15">
                                 <strong>This list contains students whose admissions were processed by JKBOTE only
                                 </strong>
                             </th>';
                             $_SESSION['SelectedBY']="This list contains students whose admissions were processed by JKBOTE only";
                         }else{
                            echo' <th colspan="15">
                                 <strong>This list contains students whose admissions were processed by both JKBOTE and College
                                 </strong>
                             </th>';
                             $_SESSION['SelectedBY']="This list contains students whose admissions were processed by both JKBOTE and College";

                         }
                         ?>
                        </tr>
                        <tr class="table-light text-start">

                            <?php
                            // Dynamically generate table headers based on selected columns

                            foreach ($select_columns as $column) {

                                echo "<th>" . ucfirst(str_replace('Nmber', 'Number', $column)) . "</th>";
                            }
                            if ($BranchCode == 'Branch') {
                                echo "<th>Branch Name</th>";
                            }
                            if ($CategoryCode == 'Category') {
                                echo "<th>Category Name</th>";
                            }
                            ?>
                            
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        // Check if there are any results
                        if ($result->num_rows > 0) {
                            while ($row = $result->fetch_assoc()) {
                                echo "<tr>";

                                foreach ($select_columns as $column) {

                                    echo "<td>" . $row[$column] . "</td>";
                                }
                                
                                if ($BranchCode == 'Branch') {
                                    echo "<td>" . $row['BranchName'] . "</td>";
                                }
                                if ($CategoryCode == 'Category') {
                                    echo "<td>" . $row['CategoryName'] . "</td>";
                                }
                                echo "</tr>";
                            }
                        } else {
                            echo "<tr><td colspan='10' class='text-center text-danger'>No records found for the year $yearofadmission.</td></tr>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <?php include '../footer.php'; ?>
</body>

</html>
<?php
// Close database connection
$stmt->close();
$con->close();
?>