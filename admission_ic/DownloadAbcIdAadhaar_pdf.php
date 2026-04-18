<?php
include 'CheckLogIn.php';
include '../connection.php';
require('lib/fpdf/fpdf.php');

$Year = $_SESSION['Year'];
$datePattern = '%-' . $Year;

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
            $this->Cell(0, 10, 'Branch Wise Student List ' . $this->Year, 0, 1, 'C');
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
        $this->Cell(7, 10, '#', 1, 0, 'C', true);
        $this->Cell(20, 10, 'Roll No', 1, 0, 'C', true);
        $this->Cell(47, 10, 'Candidate Name', 1, 0, 'L', true);
        $this->Cell(47, 10, 'Parentage', 1, 0, 'L', true);
        $this->Cell(35, 10, 'ABC-ID', 1, 0, 'C', true);
        $this->Cell(35, 10, 'AADHAR NO.', 1, 0, 'C', true);
        $this->Ln();
    }

    function TableRow($i, $row)
    {
        $this->SetFont('Arial', '', 10);
        $this->Cell(7, 10, $i, 1, 0, 'C');
        $this->Cell(20, 10, $row['AdmissionNumber'], 1, 0, 'C');
        $this->Cell(47, 10, $row['StudentName'], 1, 0, 'L');
        $this->Cell(47, 10, $row['Parentage'], 1, 0, 'L');
        $this->Cell(35, 10, $row['AbcID'], 1, 0, 'C');
        $this->Cell(35, 10, $row['AadhaarNumber'], 1, 0, 'C');
        $this->Ln();
    }

    function NoCandidatesMessage($branchName)
    {
        $this->SetFont('Arial', 'B', 12);
        $this->SetTextColor(255, 0, 0);
        $this->Cell(0, 10, 'No Candidate Admitted in ' . $branchName, 1, 1, 'C');
        $this->SetTextColor(0);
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
    $pdf->Cell(0, 10, 'Branch: ' . $branch['BranchName'], 0, 1, 'L');
    $pdf->Ln(5);
    $pdf->TableHeader();

    $sql1 = "SELECT * FROM admissions WHERE BranchCode=? AND AdmissionStatus='Active' AND DateOfAdmission LIKE ? ORDER BY AdmissionNumber ASC";
    $stmt1 = $con->prepare($sql1);
    $stmt1->bind_param('is', $branch['BranchCode'], $datePattern);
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
    $pdf->Ln(10);
    $pdf->AddPage();
}

$pdf->Output('D', 'admission_list.pdf');
?>
