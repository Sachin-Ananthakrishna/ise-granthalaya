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
            $this->Line(10, 60, 200, 60);

            // "List of Books" Title
            $this->Ln(5);
            $this->SetFont('dejavusans', 'B', 14);
            $this->Cell(0, 10, 'List of Books', 0, 1, 'C');
            $this->Ln(10); // Extra space before table

            $this->firstPage = false;
        }
    }
}

// Create PDF
$pdf = new PDF();
$pdf->SetMargins(5, 80, 10);
$pdf->SetAutoPageBreak(true, 20);
$pdf->AddPage();
$pdf->SetFont('dejavusans', '', 9);

// Connect to database
global $connection;

$query = "SELECT books.book_name, books.book_no, books.book_price, 
                 authors.author_name, books.edition, 
                 publishers.publisher_name 
          FROM books 
          LEFT JOIN authors ON books.author_id = authors.author_id 
          LEFT JOIN publishers ON books.publisher_id = publishers.publisher_id";

$result = mysqli_query($connection, $query);

// Table Header
$pdf->SetFillColor(230, 230, 230);
$pdf->SetFont('dejavusans', 'B', 9);
$pdf->Cell(20, 10, 'Book No.', 1, 0, 'C', true);
$pdf->Cell(65, 10, 'Book Name', 1, 0, 'C', true);
$pdf->Cell(35, 10, 'Author', 1, 0, 'C', true);
$pdf->Cell(15, 10, 'Edition', 1, 0, 'C', true);
$pdf->Cell(35, 10, 'Publisher', 1, 0, 'C', true);
$pdf->Cell(20, 10, 'Price (₹)', 1, 1, 'C', true);

// Table Content
$pdf->SetFont('dejavusans', '', 9);
while ($row = mysqli_fetch_assoc($result)) {
    $book_name = $row['book_name'];
    $author_name = $row['author_name'];
    $edition = $row['edition'];
    $publisher_name = $row['publisher_name'];
    $book_price = '₹ ' . $row['book_price'];
    $book_no = $row['book_no'];

    // 🛠 Find the tallest column (for consistent row height)
    $maxLines = max(
        $pdf->getNumLines($book_name, 65),
        $pdf->getNumLines($author_name, 35),
        $pdf->getNumLines($publisher_name, 35)
    );

    $rowHeight = $maxLines * 5; 

    $pdf->MultiCell(20, $rowHeight, $book_no, 1, 'C', false, 0);
    $pdf->MultiCell(65, $rowHeight, $book_name, 1, 'L', false, 0);
    $pdf->MultiCell(35, $rowHeight, $author_name, 1, 'L', false, 0);
    $pdf->MultiCell(15, $rowHeight, $edition, 1, 'C', false, 0);
    $pdf->MultiCell(35, $rowHeight, $publisher_name, 1, 'L', false, 0);
    $pdf->MultiCell(20, $rowHeight, $book_price, 1, 'C', false, 1);
}

mysqli_close($connection);


$pdf->Output('books_list.pdf', 'I');
?>
