<?php
include 'CheckLogIn.php';
$_SESSION['PreviousURL'] = basename($_SERVER['PHP_SELF']); //used in menu.php to go back to this page when Redirect page from SeachRedirect.php
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-icons/1.10.5/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <!-- Navigation Bar -->
    <?php
    include "riban.php";
    include "menu.php";
    $_SESSION['PreviousURL'] = basename($_SERVER['PHP_SELF']); //used in menu.php to go back to this page when Redirect page from SeachRedirect.php
    ?>
    <?php
    // Get and sanitize input
    include '../connection.php';
    $input = $_POST['searchInput'];
    $input = trim($input); // Ensure there are no leading/trailing spaces

    // Set values for admission number, mobile number, and name search
    $admissionNumber = ctype_digit($input) && strlen($input) == 6 ? $input : null;
    $mobileNumber = ctype_digit($input) && strlen($input) == 10 ? $input : null;
    $nameSearch = preg_match('/^[a-zA-Z\s]+$/', $input) ? '%' . $input . '%' : null;

    /* Debug: Display the input values
echo "Input: " . htmlspecialchars($input) . "<br>";
echo "Admission Number: " . ($admissionNumber ? $admissionNumber : 'null') . "<br>";
echo "Mobile Number: " . ($mobileNumber ? $mobileNumber : 'null') . "<br>";
echo "Name Search: " . $nameSearch . "<br>";
*/

    // SQL query
    $sql = "
SELECT A.*, B.BranchName, C.CategoryName 
FROM admissions AS A 
JOIN branches AS B ON A.BranchCode = B.BranchCode 
JOIN categories AS C ON A.CategoryCode = C.CategoryCode 
WHERE 
    (A.AdmissionNumber = ? OR A.MobieNumber = ? OR A.StudentName LIKE ?)
    AND A.AdmissionStatus = 'Active'
";

    // Prepare the statement
    $stmt = $con->prepare($sql);

    // Debug: Check if the statement is prepared successfully
    if (!$stmt) {
        die("SQL Prepare Error: " . $con->error);
    }

    // Bind parameters
    $stmt->bind_param('sss', $admissionNumber, $mobileNumber, $nameSearch);

    // Debug: Check bound parameters
    //echo "Binding parameters: " . $admissionNumber . ", " . $mobileNumber . ", " . $nameSearch . "<br>";

    // Execute the statement
    if (!$stmt->execute()) {
        die("SQL Execution Error: " . $stmt->error);
    }

    // Get the result
    $result = $stmt->get_result();

    // Debug: Check the number of rows returned
    //echo "Number of rows: " . $result->num_rows . "<br>";

    if ($result->num_rows > 0) {
        // Display the result in an HTML table
        echo '
    <div class="alert alert-success" role="alert">
        <h5 class="text-center">Following Candidates are Found</h5>
    </div>
    <table class="table table-bordered table-striped">
        <thead>
            <tr>
                <th>#</th>
                <th>Roll Number</th>
                <th>Condidate Name</th>
                
                <th>Mobile Number</th>
                <th>Branch</th>
                <th>Date Of Admission</th>
                 <th>Expected Semester</th>
                <th class="text-center">Actions</th>
            </tr>
        </thead>
        <tbody>';
        $index = 1; // Row index
        while ($row = $result->fetch_assoc()) {
            echo '
        <tr>
            <td>' . $index++ . '</td>
             <td>' . htmlspecialchars($row['AdmissionNumber']) . '</td>
            <td>' . htmlspecialchars($row['StudentName']) . '</td>
           
            <td>' . htmlspecialchars($row['MobieNumber']) . '</td>
            <td>' . htmlspecialchars($row['BranchName']) . '</td>
            <td>' . htmlspecialchars($row['DateOfAdmission']) . '</td>
            <td>';

            $yearofadmission = $row['DateOfAdmission'];  // Example input in the format DD-MM-YYYY

            // Parse the admission year and month
            list($admission_day, $admission_month, $admission_year) = explode('-', $yearofadmission);

            // Convert the extracted values into integers
            $admission_year = (int)$admission_year;
            $admission_month = (int)$admission_month;

            // Get the current year and month
            $current_year = (int)date('Y');
            $current_month = (int)date('m');
           

            // Calculate how many months have passed since admission
            $months_since_admission = (($current_year - $admission_year) * 12) + ($current_month - $admission_month);

            // Determine the expected semester
            if ($months_since_admission < 7) {
                echo "<font color='red'>1st Semester</font>";
            } elseif ($months_since_admission < 12) {
               
                echo "<font color='red'>2nd Semester</font>";
            } elseif ($months_since_admission < 18) {
                
                echo "<font color='red'>3rd Semester</font>";
            } elseif ($months_since_admission < 24) {
               
                echo "<font color='red'>4th Semester</font>";
            } elseif ($months_since_admission < 30) {
               
                echo "<font color='red'>5th Semester</font>";
            } elseif ($months_since_admission < 36) {
               
                echo "<font color='red'>6th Semester</font>";
            } else {
                
                echo "Passout";
            }



            echo '</td>
           <td class="text-center">
    <!-- View Button Form -->
    <form method="POST" action="SearchRedirect.php" style="display:inline;">
        <input type="hidden" name="RollNumber" value="' . $row['AdmissionNumber'] . '">
        <input type="hidden" name="Action" value="View">
        <button type="submit" class="btn btn-info btn-sm">
            <i class="bi bi-eye"></i> View 
        </button>
    </form>';
    $yearofadmission = date('y');
    //echo $yearofadmission;
    $admission_year_part = substr($row['AdmissionNumber'], 0, 2);
    //echo $admission_year_part;
     if ($yearofadmission ==$admission_year_part) {
                echo '
    <form method="POST" action="SearchRedirect.php" style="display:inline;">
        <input type="hidden" name="RollNumber" value="' . $row['AdmissionNumber'] . '">
        <input type="hidden" name="Action" value="update">
        <button type="submit" class="btn btn-warning btn-sm">
            <i class="bi bi-pencil"></i> Update
        </button>
    </form>
    
    <!-- Delete Button Form -->
    <form method="POST" action="SearchRedirect.php" style="display:inline;">
        <input type="hidden" name="RollNumber" value="' . $row['AdmissionNumber'] . '">
        <input type="hidden" name="Action" value="CancelAdmission">
        <button type="submit" class="btn btn-danger btn-sm">
            <i class="bi bi-trash"></i> Cancel Admission
        </button>
    </form>';
            }
            echo '
</td>

        </tr>';
        }
        echo '
        </tbody>
    </table>';
    } else {
        // Display message when no candidate is found
        echo '
    <div class="alert alert-danger text-center" role="alert">
        No Candidate Found for the given input: ' . htmlspecialchars($input) . '
    </div>';
    }
    ?>
    <?php include '../footer.php'; ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>