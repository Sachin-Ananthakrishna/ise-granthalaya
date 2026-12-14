<?php
require_once('tcpdf/tcpdf.php'); 
require("../db_config.php");

class PDF extends TCPDF {
    private $firstPage = true; 

    public function Header() {
        if ($this->firstPage) { 
            // Logo (Centered)
            
            $this->Image('logo_pdf.jpg', 90, 10, 30); // Adjusted width to 30

            // Move down to create space below logo
            $this->Ln(40);
            $this->SetFont('dejavusans', 'B', 18);
            $this->Cell(0, 10, 'MITE Granthalaya', 0, 1, 'C');

            // Horizontal Line
            $this->Ln(2);
            $this->Line(15, 60, 195, 60); // Adjusted to match new margins

            // "Issue History" Title
            $this->Ln(5);
            $this->SetFont('dejavusans', 'B', 14);
            $this->Cell(0, 10, 'Issue History Report', 0, 1, 'C');
            $this->Ln(10); // Extra space before table

            $this->firstPage = false;
        }
    }
}

// Create PDF
$pdf = new PDF();
$pdf->SetMargins(5, 80, 10); // Reduced left margin to move table left
$pdf->SetAutoPageBreak(true, 20);
$pdf->AddPage();
$pdf->SetFont('dejavusans', '', 8);

// Connect to database
global $connection;

$query = "SELECT issue_history.*, users.name as student_name 
          FROM issue_history 
          LEFT JOIN users ON issue_history.student_usn = users.usn 
          ORDER BY issue_history.actual_return_date DESC";

$result = mysqli_query($connection, $query);

// Table Header
$pdf->SetFillColor(230, 230, 230);
$pdf->SetFont('dejavusans', 'B', 8);
$pdf->MultiCell(18, 10, 'Book No.', 1, 'C', true, 0);
$pdf->MultiCell(30, 10, 'Book Name', 1, 'C', true, 0);
$pdf->MultiCell(25, 10, 'Student Name', 1, 'C', true, 0);
$pdf->MultiCell(22, 10, 'USN', 1, 'C', true, 0);
$pdf->MultiCell(22, 10, 'Issue Date', 1, 'C', true, 0);
$pdf->MultiCell(22, 10, 'Return Date', 1, 'C', true, 0);
$pdf->MultiCell(22, 10, 'Actual Return', 1, 'C', true, 0);
$pdf->MultiCell(16, 10, 'Days Late', 1, 'C', true, 0);
$pdf->MultiCell(30, 10, 'Remark', 1, 'C', true, 1);

// Table Content
$pdf->SetFont('dejavusans', '', 8);
while ($row = mysqli_fetch_assoc($result)) {
    $book_no = $row['book_no'];
    $book_name = $row['book_name'];
    $student_name = $row['student_name'] ?? 'Unknown';
    $student_usn = $row['student_usn'];
    
    // Format dates to dd/mm/yyyy
    $issue_date = date('d/m/Y', strtotime($row['issue_date']));
    $return_date = date('d/m/Y', strtotime($row['return_date']));
    $actual_return_date = date('d/m/Y', strtotime($row['actual_return_date']));
    
    $remark = $row['remark'] ?? 'No remarks';
    
    // Calculate days late
    $days_late = 0;
    if (strtotime($row['actual_return_date']) > strtotime($row['return_date'])) {
        $diff = (strtotime($row['actual_return_date']) - strtotime($row['return_date'])) / (60 * 60 * 24);
        $days_late = floor($diff);
    }
    $days_late_text = $days_late > 0 ? $days_late . " days" : "On time";

    // Find the tallest column (for consistent row height) - like in generate_pdf.php
    $maxLines = max(
        $pdf->getNumLines($book_name, 30),
        $pdf->getNumLines($student_name, 25),
        $pdf->getNumLines($remark, 30)
    );

    $rowHeight = $maxLines * 5; // Same calculation as generate_pdf.php

    $pdf->MultiCell(18, $rowHeight, $book_no, 1, 'C', false, 0);
    $pdf->MultiCell(30, $rowHeight, $book_name, 1, 'L', false, 0);
    $pdf->MultiCell(25, $rowHeight, $student_name, 1, 'L', false, 0);
    $pdf->MultiCell(22, $rowHeight, $student_usn, 1, 'C', false, 0);
    $pdf->MultiCell(22, $rowHeight, $issue_date, 1, 'C', false, 0);
    $pdf->MultiCell(22, $rowHeight, $return_date, 1, 'C', false, 0);
    $pdf->MultiCell(22, $rowHeight, $actual_return_date, 1, 'C', false, 0);
    $pdf->MultiCell(16, $rowHeight, $days_late_text, 1, 'C', false, 0);
    $pdf->MultiCell(30, $rowHeight, $remark, 1, 'L', false, 1);
}

mysqli_close($connection);

$pdf->Output('issue_history_report.pdf', 'I');
?>
