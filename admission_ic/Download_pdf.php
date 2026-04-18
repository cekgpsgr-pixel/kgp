<?php
// Turn off error reporting for production
ini_set('display_errors', 0);
ini_set('display_startup_errors', 0);
error_reporting(0);

// Include necessary files
include 'CheckLogIn.php';
$Year = $_SESSION['Year']; // Retrieve the year from session
$datePattern = '%-' . $Year;
include '../connection.php';
require('lib/fpdf/fpdf.php');

// Define PDF class extending FPDF
class PDF extends FPDF
{
    private $showCollegeName = true; // Track if the college name should be shown
    public $Year; // Define a public property to hold the year

    // Page header
    function Header()
    {
        // Show college name and branch-wise admission list on the first page
        if ($this->showCollegeName) {
            // College name
            $this->SetFont('Arial', 'B', 14);
            $this->SetTextColor(0, 128, 0); // Green color
            $this->Cell(0, 10, 'KASHMIR GOVERNMENT POLYTECHNIC COLLEGE SRINAGAR', 0, 1, 'C');
            $this->SetTextColor(0); // Reset color to black

            // Admission list title
            $this->SetFont('Arial', 'B', 12);
            $this->SetTextColor(255, 0, 0); // Red color
            $this->Cell(0, 10, 'Branch Wise Student List ' . $this->Year, 0, 1, 'C'); // Use $this->Year correctly
            $this->SetTextColor(0); // Reset color to black

            $this->Ln(10); // Add some space after header
            $this->showCollegeName = false; // Set to false after first page
        }
    }

    // Page footer
  // Page footer
// Page footer
function Footer()
{
    // Position at 1.5 cm from bottom
    $this->SetY(-15);

    // Set font for page number
    $this->SetFont('Arial', 'I', 9);
    $this->Cell(0, 10, 'Page ' . $this->PageNo(), 0, 1, 'C'); // Move to next line with 1 as line break

    // Set position for the copyright text
    $this->SetY(-10); // Adjust this value if needed

    // Set font for additional text
    $this->SetFont('Arial', 'I', 7);
    $this->MultiCell(0, 5, 'Design and developed by Er. Shabir Ahmad, Department of Computer Engineering, KGP', 0, 'C');
}



    // Table header
    function TableHeader()
    {
        $this->SetFont('Arial', 'B', 10);
        $this->SetFillColor(180, 180, 180); // Header background color (gray)
        $this->SetTextColor(0); // Text color
        $this->Cell(7, 10, '#', 1, 0, 'C', true); // 'true' for filling cell with color
        $this->Cell(15, 10, 'Roll No', 1, 0, 'C', true);
        $this->Cell(60, 10, 'Candidate Name', 1, 0, 'C', true);
        $this->Cell(60, 10, 'Parentage', 1, 0, 'C', true);
        $this->Cell(30, 10, 'Mobile Number', 1, 0, 'C', true);
        $this->Cell(20, 10, 'Marks', 1, 0, 'C', true);
        $this->Ln();
    }

    // Table row
    function TableRow($i, $row)
    {
        // Check if array keys exist to avoid warnings
        $admissionNumber = isset($row['AdmissionNumber']) ? $row['AdmissionNumber'] : '';
        $studentName = isset($row['StudentName']) ? $row['StudentName'] : '';
        $parentage = isset($row['Parentage']) ? $row['Parentage'] : '';
        $mobileNumber = isset($row['MobieNumber']) ? $row['MobieNumber'] : '';
        $marks = isset($row['Marks']) ? $row['Marks'] : '';

        // Alternate row colors
        if ($i % 2 == 0) {
            $this->SetFillColor(230, 230, 230); // Light gray
        } else {
            $this->SetFillColor(255, 255, 255); // White
        }
        $this->SetFont('Arial', '', 10);
        $this->SetTextColor(0); // Reset text color to black
        $this->Cell(7, 10, $i, 1, 0, 'C', true); // 'true' for filling cell with color
        $this->Cell(15, 10, $admissionNumber, 1, 0, 'C', true);
        $this->Cell(60, 10, $studentName, 1, 0, '', true);
        $this->Cell(60, 10, $parentage, 1, 0, '', true);
        $this->Cell(30, 10, $mobileNumber, 1, 0, 'C', true);
        $this->Cell(20, 10, $marks, 1, 0, 'C', true);
        $this->Ln();
    }

    // Custom method for displaying no candidates message
    function NoCandidatesMessage($branchName)
    {
        $this->SetFont('Arial', 'B', 12);
        $this->SetTextColor(255, 0, 0); // Red color
        $this->Cell(0, 10, 'No Candidate Admitted in ' . $branchName, 1, 1, 'C');
        $this->SetTextColor(0); // Reset color to black
    }
}

// Create new PDF instance with A4 page size
$pdf = new PDF('P', 'mm', 'A4');
$pdf->Year = $Year;
$pdf->AddPage();

// Fetch branch data
$sql = "SELECT * FROM branches";
$stmt = $con->prepare($sql);
if (!$stmt) {
    die('Prepare failed: ' . htmlspecialchars($con->error));
}
$stmt->execute();
$result = $stmt->get_result();
if (!$result) {
    die('Execute failed: ' . htmlspecialchars($stmt->error));
}

while ($branch = $result->fetch_assoc()) {
    $pdf->SetFont('Arial', 'B', 12);
    $pdf->Cell(0, 10, 'Branch: ' . $branch['BranchName'], 0, 1, 'L');
    $pdf->Ln(5);

    $pdf->TableHeader();

    // Fetch admissions data
    $sql1 = "SELECT * FROM admissions WHERE BranchCode=? AND AdmissionStatus='Active' AND DateOfAdmission LIKE '$datePattern' ORDER BY AdmissionNumber ASC";
    $stmt1 = $con->prepare($sql1);
    if (!$stmt1) {
        die('Prepare failed: ' . htmlspecialchars($con->error));
    }
    $stmt1->bind_param('i', $branch['BranchCode']);
    $stmt1->execute();
    $result1 = $stmt1->get_result();
    if (!$result1) {
        die('Execute failed: ' . htmlspecialchars($stmt1->error));
    }
    $i = 1;

    if ($result1->num_rows == 0) {
        $pdf->NoCandidatesMessage($branch['BranchName']);
    } else {
        while ($row1 = $result1->fetch_assoc()) {
            $pdf->TableRow($i, $row1);
            $i++;
        }
    }
    $pdf->Ln(10); // Add some spacing before moving to the next branch
    $pdf->AddPage(); // Add a new page after each branch list
}


// Output the PDF
$pdf->Output('D', 'admission_list.pdf');
?>
