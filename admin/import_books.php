<?php
require 'vendor/autoload.php'; // Ensure PhpSpreadsheet is installed via Composer
require("../db_config.php");

use PhpOffice\PhpSpreadsheet\IOFactory;

session_start();
global $connection;

if (isset($_POST['import'])) {
    $fileName = $_FILES['excel_file']['tmp_name'];

    if ($_FILES['excel_file']['size'] > 0) {
        $spreadsheet = IOFactory::load($fileName);
        $worksheet = $spreadsheet->getActiveSheet();
        $rows = $worksheet->toArray();

        // Skip the first row if it's a header
        array_shift($rows);

        foreach ($rows as $row) {
            $book_name = mysqli_real_escape_string($connection, $row[0]); // Book Name
            $author_name = mysqli_real_escape_string($connection, $row[1]); // Author Name
            $edition = mysqli_real_escape_string($connection, $row[2]); // Edition
            $book_no = mysqli_real_escape_string($connection, $row[3]); // Book Number (VARCHAR)
            $book_price = (float)$row[4]; // Book Price
            $publisher_name = mysqli_real_escape_string($connection, $row[5]); // Publisher Name
            $source_name = mysqli_real_escape_string($connection, $row[6]); // Source Name

            // 1️⃣ Check if the author exists
            $author_id = NULL; // Reset variable
            $author_query = "SELECT author_id FROM authors WHERE author_name = ?";
            $stmt = mysqli_prepare($connection, $author_query);
            mysqli_stmt_bind_param($stmt, "s", $author_name);
            mysqli_stmt_execute($stmt);
            mysqli_stmt_bind_result($stmt, $author_id);
            mysqli_stmt_fetch($stmt);
            mysqli_stmt_close($stmt);

            if (!$author_id) {
                $insert_author = "INSERT INTO authors (author_name) VALUES (?)";
                $stmt = mysqli_prepare($connection, $insert_author);
                mysqli_stmt_bind_param($stmt, "s", $author_name);
                mysqli_stmt_execute($stmt);
                $author_id = mysqli_insert_id($connection);
                mysqli_stmt_close($stmt);
            }

            // 2️⃣ Check if the publisher exists
            $publisher_id = NULL; // Reset variable
            $publisher_query = "SELECT publisher_id FROM publishers WHERE publisher_name = ?";
            $stmt = mysqli_prepare($connection, $publisher_query);
            mysqli_stmt_bind_param($stmt, "s", $publisher_name);
            mysqli_stmt_execute($stmt);
            mysqli_stmt_bind_result($stmt, $publisher_id);
            mysqli_stmt_fetch($stmt);
            mysqli_stmt_close($stmt);

            if (!$publisher_id) {
                $insert_publisher = "INSERT INTO publishers (publisher_name) VALUES (?)";
                $stmt = mysqli_prepare($connection, $insert_publisher);
                mysqli_stmt_bind_param($stmt, "s", $publisher_name);
                mysqli_stmt_execute($stmt);
                $publisher_id = mysqli_insert_id($connection);
                mysqli_stmt_close($stmt);
            }

            // 3️⃣ Check if the source exists
            $source_id = NULL; // Reset variable
            $source_query = "SELECT source_id FROM source WHERE source_name = ?";
            $stmt = mysqli_prepare($connection, $source_query);
            mysqli_stmt_bind_param($stmt, "s", $source_name);
            mysqli_stmt_execute($stmt);
            mysqli_stmt_bind_result($stmt, $source_id);
            mysqli_stmt_fetch($stmt);
            mysqli_stmt_close($stmt);

            if (!$source_id) {
                $insert_source = "INSERT INTO source (source_name) VALUES (?)";
                $stmt = mysqli_prepare($connection, $insert_source);
                mysqli_stmt_bind_param($stmt, "s", $source_name);
                mysqli_stmt_execute($stmt);
                $source_id = mysqli_insert_id($connection);
                mysqli_stmt_close($stmt);
            }

            // 4️⃣ Insert the book into `books` table
            $insert_book = "INSERT INTO books (book_name, author_id, edition, book_no, book_price, publisher_id, source_id) 
                            VALUES (?, ?, ?, ?, ?, ?, ?)";
            $stmt = mysqli_prepare($connection, $insert_book);
            mysqli_stmt_bind_param($stmt, "sissdii", $book_name, $author_id, $edition, $book_no, $book_price, $publisher_id, $source_id);
            $execute = mysqli_stmt_execute($stmt);
            mysqli_stmt_close($stmt);
        }

        echo "<script>alert('Books imported successfully!'); window.location.href='add_book.php';</script>";
    } else {
        echo "<script>alert('Invalid file! Please upload a valid Excel file.'); window.location.href='add_book.php';</script>";
    }
}
?>
