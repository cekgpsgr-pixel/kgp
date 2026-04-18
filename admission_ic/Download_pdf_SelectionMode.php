<?php
// Turn off error reporting for production
ini_set('display_errors', 0);
ini_set('display_startup_errors', 0);
error_reporting(0);

// Include necessary files
include 'CheckLogIn.php';
include '../connection.php';
require('lib/fpdf/fpdf.php');

$Year = $_SESSION['Year'];
$datePattern = '%-' . $Year;
$SelectionType=$_SESSION['SelectionType'];

// Define PDF class extending FPDF
class PDF extends FPDF
{
    private $showCollegeName = true;
    public $Year;

    function Header()
    {
        if ($this->showCollegeName) {
            $this->SetFont('Arial', 'B', 14);
            $this->SetTextColor(0, 128, 0);
            $this->Cell(0, 10, 'KASHMIR GOVERNMENT POLYTECHNIC COLLEGE SRINAGAR', 0, 1, 'C');
            $this->SetTextColor(255, 0, 0);
            $this->SetFont('Arial', 'B', 12);
            $this->Cell(0, 10, 'Selection Mode of the students Branch wise for year : ' . $this->Year, 0, 1, 'C');
            $this->SetTextColor(0);
            $this->Ln(10);
            $this->showCollegeName = false;
        }
    }

    function Footer()
    {
        $this->SetY(-15);
        $this->SetFont('Arial', 'I', 9);
        $this->Cell(0, 10, 'Page ' . $this->PageNo(), 0, 1, 'C');
        $this->SetY(-10);
        $this->SetFont('Arial', 'I', 7);
        $this->MultiCell(0, 5, 'Design and developed by Er. Shabir Ahmad, Department of Computer Engineering, KGP', 0, 'C');
    }

    function TableHeader()
    {
        $this->SetFont('Arial', 'B', 10);
        $this->SetFillColor(180, 180, 180);
        $this->SetTextColor(0);

        // Set cell widths and align the table to the center
        $cellWidths = [10, 20, 60, 40, 40, 30]; // Adjusted widths
        $headers = ['#', 'Roll No', 'Candidate Name', 'Selected By', 'Notification No', 'Notification Date'];

        $this->SetX(($this->w - array_sum($cellWidths)) / 2); // Center the table
        for ($i = 0; $i < count($headers); $i++) {
            $this->Cell($cellWidths[$i], 10, $headers[$i], 1, 0, 'C', true);
        }
        $this->Ln();
    }

    function TableRow($i, $row)
    {
        $this->SetFont('Arial', '', 10);
        $this->SetFillColor($i % 2 == 0 ? 230 : 255, 230, 230);
        $this->SetTextColor(0);

        // Set column widths
        $cellWidths = [10, 20, 60, 40, 40, 30];

        $this->SetX(($this->w - array_sum($cellWidths)) / 2); // Center the table
        $this->Cell($cellWidths[0], 10, $i, 1, 0, 'C', true);
        $this->Cell($cellWidths[1], 10, $row['AdmissionNumber'], 1, 0, 'C', true);
        $this->Cell($cellWidths[2], 10, $row['StudentName'], 1, 0, 'L', true);
        $this->Cell($cellWidths[3], 10, $row['SelectedBy'], 1, 0, 'C', true);
        $this->Cell($cellWidths[4], 10, $row['NotificationNumber'], 1, 0, 'L', true);
        $this->Cell($cellWidths[5], 10, date("d-m-Y", strtotime($row['NotificationDate'])), 1, 0, 'C', true);
        $this->Ln();
    }
}

$pdf = new PDF('P', 'mm', 'A4');
$pdf->Year = $Year;
$pdf->AddPage();

$sql = "SELECT * FROM branches";
$stmt = $con->prepare($sql);
$stmt->execute();
$result = $stmt->get_result();

while ($branch = $result->fetch_assoc()) {
    $pdf->SetFont('Arial', 'B', 12);
    $pdf->Cell(0, 10, 'Branch: ' . $branch['BranchName'], 0, 1, 'C');
    $pdf->Ln(5);
    $pdf->TableHeader();

    $sql1 = "SELECT AdmissionNumber, StudentName, SelectedBy, NotificationNumber, NotificationDate FROM admissions 
             WHERE BranchCode=? AND SelectedBy=? AND AdmissionStatus='Active' 
             AND DateOfAdmission LIKE '$datePattern' 
             ORDER BY FIELD(SelectedBy, 'JKBOTE', 'COLLEGE'), AdmissionNumber ASC";
    
    $stmt1 = $con->prepare($sql1);
    $stmt1->bind_param('is', $branch['BranchCode'], $SelectionType);
    $stmt1->execute();
    $result1 = $stmt1->get_result();
    $i = 1;

    if ($result1->num_rows == 0) {
        $pdf->SetFont('Arial', 'B', 12);
        $pdf->SetTextColor(255, 0, 0);
        $pdf->Cell(0, 10, 'No Candidate Admitted in ' . $branch['BranchName'], 1, 1, 'C');
        $pdf->SetTextColor(0);
    } else {
        while ($row1 = $result1->fetch_assoc()) {
            $pdf->TableRow($i, $row1);
            $i++;
        }
    }
    $pdf->Ln(10);
    $pdf->AddPage();
}

$pdf->Output('D', 'selection_mode_branchwise.pdf');
?>
