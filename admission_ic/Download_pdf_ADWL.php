<?php
// Turn off error reporting for production
ini_set('display_errors', 0);
ini_set('display_startup_errors', 0);
error_reporting(0);

// Include necessary files
include 'CheckLogIn.php';
include '../connection.php';
require('lib/fpdf/fpdf.php');

// Fetch the SQL query from session
$sql = $_SESSION['SQLQUERY']; 

// Define PDF class extending FPDF
class PDF extends FPDF
{
    private $showCollegeName = true; // Track if the college name should be shown
    public $Year; // Define a public property to hold the year

    // Page header
    function Header()
    {
        // Show college name and admission list title on the first page
        if ($this->showCollegeName) {
            // College name
            $this->SetFont('Arial', 'B', 14);
            $this->SetTextColor(0, 128, 0); // Green color
            $this->Cell(0, 10, 'KASHMIR GOVERNMENT POLYTECHNIC COLLEGE SRINAGAR', 0, 1, 'C');
            $this->SetTextColor(0); // Reset color to black

            // Admission list title
            $this->SetFont('Arial', 'B', 12);
            $this->SetTextColor(255, 0, 0); // Red color
            $this->Cell(0, 10, 'Date Wise Student Admission List', 0, 1, 'C');
            $this->SetTextColor(0); // Reset color to black

            $this->Ln(10); // Add some space after header
            $this->showCollegeName = false; // Set to false after first page
        }
    }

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
        $this->Cell(10, 10, '#', 1, 0, 'C', true);
        $this->Cell(30, 10, 'Admission Date', 1, 0, 'C', true);
        $this->Cell(25, 10, 'Selected By', 1, 0, 'C', true);
        $this->Cell(25, 10, 'Roll No', 1, 0, 'C', true);
        $this->Cell(55, 10, 'Candidate Name', 1, 0, 'C', true);
        $this->Cell(65, 10, 'Branch', 1, 0, 'C', true);
        $this->Cell(20, 10, 'Category', 1, 0, 'C', true);
        $this->Cell(15, 10, 'Gender', 1, 0, 'C', true);
        $this->Cell(20, 10, 'DOB', 1, 0, 'C', true);
        $this->Ln();
    }

    // Table row
    function TableRow($i, $row)
    {
        // Alternate row colors
        if ($i % 2 == 0) {
            $this->SetFillColor(230, 230, 230); // Light gray
        } else {
            $this->SetFillColor(255, 255, 255); // White
        }

        $this->SetFont('Arial', '', 10);
        $this->SetTextColor(0); // Reset text color to black

        // Fetching data
        $admissionDate = $row['DateOfAdmission'];
        $selectedBy = $row['SelectedBy'];
        $admissionNumber = $row['AdmissionNumber'];
        $studentName = $row['StudentName'];
        $branchName = $row['BranchName'];
        $categoryName = $row['CategoryName'];
        $gender = $row['Gender'];
        $dob = $row['DOB'];

        $this->Cell(10, 10, $i, 1, 0, 'C', true);
        $this->Cell(30, 10, $admissionDate, 1, 0, 'C', true);
        $this->Cell(25, 10, $selectedBy, 1, 0, 'C', true);
        $this->Cell(25, 10, $admissionNumber, 1, 0, 'C', true);
        $this->Cell(55, 10, $studentName, 1, 0, 'C', true);
        $this->Cell(65, 10, $branchName, 1, 0, 'C', true);
        $this->Cell(20, 10, $categoryName, 1, 0, 'C', true);
        $this->Cell(15, 10, $gender, 1, 0, 'C', true);
        $this->Cell(20, 10, $dob, 1, 0, 'C', true);
        $this->Ln();
    }

    // Custom method for displaying no records message
    function NoRecordsMessage()
    {
        $this->SetFont('Arial', 'B', 12);
        $this->SetTextColor(255, 0, 0); // Red color
        $this->Cell(0, 10, 'No Records Found for the Selected Criteria', 0, 1, 'C');
        $this->SetTextColor(0); // Reset color to black
    }
}

// Create new PDF instance with A4 page size in landscape orientation
$pdf = new PDF('L', 'mm', 'A4');
$pdf->AddPage();

// Fetch data using the SQL from the session
$result = mysqli_query($con, $sql);

// Check if there are records
if (mysqli_num_rows($result) > 0) {
    $pdf->TableHeader();
    $i = 1;

    // Loop through the rows and add them to the table
    while ($row = mysqli_fetch_assoc($result)) {
        $pdf->TableRow($i, $row);
        $i++;
    }
} else {
    $pdf->NoRecordsMessage();
}

// Output the PDF
$pdf->Output('D', 'admission_datewise_list.pdf');
?>
