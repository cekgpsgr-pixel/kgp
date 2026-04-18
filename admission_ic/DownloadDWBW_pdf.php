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

    // Page header
    function Header()
    {
        if ($this->showCollegeName) {
            $this->SetFont('Arial', 'B', 14);
            $this->SetTextColor(0, 128, 0); // Green color
            $this->Cell(0, 10, 'KASHMIR GOVERNMENT POLYTECHNIC COLLEGE SRINAGAR', 0, 1, 'C');
            $this->SetTextColor(0); // Reset color to black

            $this->SetFont('Arial', 'B', 12);
            $this->SetTextColor(255, 0, 0); // Red color
            $this->Cell(0, 10, 'Student List with Address District Wise Branch Wise Admission Year: ' . date('Y'), 0, 1, 'C');
            $this->SetTextColor(0); // Reset color to black

            $this->Ln(10); // Add space after header
            $this->showCollegeName = false; // Disable for subsequent pages
        }
    }

    // Page footer
    function Footer()
    {
        $this->SetY(-15); // Position at 1.5 cm from bottom
        $this->SetFont('Arial', 'I', 9);
        $this->Cell(0, 10, 'Page ' . $this->PageNo(), 0, 1, 'C'); // Page number

        $this->SetY(-10); // Adjust position
        $this->SetFont('Arial', 'I', 7);
        $this->MultiCell(0, 5, 'Design and developed by Er. Shabir Ahmad, Department of Computer Engineering, KGP', 0, 'C');
    }

    // Table header
    function TableHeader()
    {
        $this->SetFont('Arial', 'B', 10);
        $this->SetFillColor(180, 180, 180); // Header background color (gray)
        $this->SetTextColor(0); // Text color
        $this->SetX(($this->w - 280) / 2); // Center the table
        $this->Cell(20, 7, 'Roll No', 1, 0, 'C', true);
        $this->Cell(50, 7, 'Candidate Name', 1, 0, 'C', true);
        $this->Cell(50, 7, 'Parentage', 1, 0, 'C', true);
        $this->Cell(30, 7, 'Phone Number', 1, 0, 'C', true);
        $this->Cell(25, 7, 'District', 1, 0, 'C', true);
        $this->Cell(25, 7, 'Tehsil', 1, 0, 'C', true);
        $this->Cell(50, 7, 'Village', 1, 0, 'C', true);
        $this->Cell(30, 7, 'Pincode', 1, 1, 'C', true);
    }

    // Table row
    function TableRow($i, $row)
    {
        $this->SetFillColor($i % 2 == 0 ? 230 : 255); // Alternate row colors
        $this->SetFont('Arial', '', 10);
        $this->SetTextColor(0);

        // Center the row
        $this->SetX(($this->w - 280) / 2); // Adjust for table width
        $this->Cell(20, 7, $row['AdmissionNumber'], 1, 0, 'C', true);
        $this->Cell(50, 7, $row['StudentName'], 1, 0, 'L', true);
        $this->Cell(50, 7, $row['Parentage'], 1, 0, 'L', true);
        $this->Cell(30, 7, $row['MobieNumber'], 1, 0, 'C', true);
        $this->Cell(25, 7, $row['District'], 1, 0, 'C', true);
        $this->Cell(25, 7, $row['Tehsil'], 1, 0, 'C', true);
        $this->Cell(50, 7, $row['VillageStreet'], 1, 0, 'L', true);
        $this->Cell(30, 7, $row['Pincode'], 1, 1, 'L', true);
    }

    // Add branch name as a row
    function BranchHeader($branchName)
    {
        $this->SetFont('Arial', 'B', 12);
        $this->SetFillColor(182, 182, 182); // Light yellow background
        $this->SetTextColor(0); // Black text
        $this->Ln(5);
        $this->Cell(280, 10, 'Branch: ' . $branchName, 1, 1, 'C', true);
        
    }

    // Custom method for no candidates message
    function NoCandidatesMessage($branchName)
    {
        $this->SetFont('Arial', 'B', 12);
        $this->SetTextColor(255, 0, 0); // Red color
        $this->Cell(0, 10, 'No Candidate Admitted in ' . $branchName, 1, 1, 'C');
        $this->SetTextColor(0); // Reset color to black
    }
}

// Create new PDF instance with landscape orientation
$pdf = new PDF('L', 'mm', 'A4'); // 'L' for landscape
$pdf->AddPage();

// Fetch branch data
$sql = "SELECT * FROM branches";
$stmt = $con->prepare($sql);
$stmt->execute();
$result = $stmt->get_result();

while ($branch = $result->fetch_assoc()) {
    $pdf->BranchHeader($branch['BranchName']);
    $pdf->TableHeader();

    // Fetch admissions data
    $sql1 = "SELECT AdmissionNumber, StudentName, Parentage, MobieNumber, District, Tehsil, VillageStreet, Pincode FROM admissions WHERE BranchCode = ? AND AdmissionStatus = 'Active' AND DateOfAdmission LIKE '$datePattern' ORDER BY District, Tehsil, AdmissionNumber ASC";
    $stmt1 = $con->prepare($sql1);
    $stmt1->bind_param('i', $branch['BranchCode']);
    $stmt1->execute();
    $result1 = $stmt1->get_result();

    if ($result1->num_rows == 0) {
        $pdf->NoCandidatesMessage($branch['BranchName']);
    } else {
        $i = 1;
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
