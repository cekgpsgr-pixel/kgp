<?php
session_start();
include '../connection.php';

// Retrieve SQL query from session
if (!isset($_SESSION['SQL_QUERY_FOR_EXCEL']) || empty($_SESSION['SQL_QUERY_FOR_EXCEL'])) {
    die("No SQL query found.");
}
$sql = $_SESSION['SQL_QUERY_FOR_EXCEL'];

// Check database connection
if (!$con) {
    die("Database connection failed: " . mysqli_connect_error());
}

// Ensure yearofadmission is set
if (!isset($_SESSION['yearofadmission'])) {
    die("Year of admission not set in session.");
}
$Year = $_SESSION['yearofadmission'];
unset($_SESSION['yearofadmission']);

// Execute the query
$stmt = $con->prepare($sql);
if (!$stmt) {
    die("SQL prepare error: " . $con->error);
}
$stmt->bind_param('s', $Year);
$stmt->execute();
$result = $stmt->get_result();
if (!$result) {
    die("SQL get_result error: " . $stmt->error);
}

// Check for empty result set
if ($result->num_rows === 0) {
    die("No data found.");
}

// Set headers for Excel file download
$filename = "Admission_Report_" . date('Y-m-d_H-i-s') . ".xls";
header('Content-Type: application/vnd.ms-excel');
header('Content-Disposition: attachment; filename="' . $filename . '"');
header('Cache-Control: max-age=0');

// Start Excel output
echo "<html><head>";
echo "<meta http-equiv='Content-Type' content='text/html; charset=utf-8'>";
echo "<style>
        table { border-collapse: collapse; width: 100%; }
        th, td { border: 1px solid black; padding: 5px; text-align: left; }
        th { background-color: #f2f2f2; font-weight: bold; }
      </style>";
echo "</head><body>";

echo "<table>";

// Table title
$num_columns = $result->field_count;
echo "<tr><th colspan='$num_columns' style='text-align:center; font-size:16px; font-weight:bold; background:#d9edf7;'>"
    . htmlspecialchars($_SESSION['SelectedBY']) . "</th></tr>";

// Table headers
$fields = $result->fetch_fields();
echo "<tr>";
foreach ($fields as $field) {
    echo "<th>" . ucfirst(str_replace('Nmber', 'Number', $field->name)) . "</th>";
}
echo "</tr>";

// Table rows
while ($row = $result->fetch_assoc()) {
    echo "<tr>";
    foreach ($fields as $field) {
        echo "<td>" . htmlspecialchars($row[$field->name]) . "</td>";
    }
    echo "</tr>";
}

echo "</table>";
echo "</body></html>";

// Close resources
$stmt->close();
$con->close();
exit();
?>
