<?php
// Connect to the database
require("../db_config.php");

if (isset($_POST['book_no']) && isset($_POST['usn'])) {
    $book_no = mysqli_real_escape_string($connection, $_POST['book_no']);
    $student_usn = mysqli_real_escape_string($connection, $_POST['usn']);
    $remark = mysqli_real_escape_string($connection, $_POST['remark']);
    
    // First, get the issue details before deleting
    $get_issue_query = "SELECT issued_books.*, users.name as student_name 
                        FROM issued_books 
                        LEFT JOIN users ON issued_books.student_usn = users.usn 
                        WHERE book_no = '$book_no' AND student_usn = '$student_usn' AND status = 1";
    $issue_result = mysqli_query($connection, $get_issue_query);
    
    if (mysqli_num_rows($issue_result) > 0) {
        $issue_data = mysqli_fetch_assoc($issue_result);
        
        // Save to issue history
        $actual_return_date = date('Y-m-d');
        $insert_history = "INSERT INTO issue_history (book_no, book_name, student_usn, issue_date, return_date, actual_return_date, remark) 
                          VALUES ('$book_no', '{$issue_data['book_name']}', '$student_usn', '{$issue_data['issue_date']}', '{$issue_data['return_date']}', '$actual_return_date', '$remark')";
        
        $history_result = mysqli_query($connection, $insert_history);
        
        if ($history_result) {
            // Now delete from issued_books
            $delete_query = "DELETE FROM issued_books WHERE book_no = '$book_no' AND student_usn = '$student_usn' AND status = 1";
            $delete_result = mysqli_query($connection, $delete_query);
            
            if ($delete_result) {
                echo "<script>alert('Book returned successfully and saved to history!'); window.location.href = 'view_issued_book.php';</script>";
            } else {
                echo "<script>alert('Book history saved but failed to remove from issued books. Please contact admin.'); window.location.href = 'view_issued_book.php';</script>";
            }
        } else {
            echo "<script>alert('Failed to save to history: " . mysqli_error($connection) . "'); window.location.href = 'view_issued_book.php';</script>";
        }
    } else {
        echo "<script>alert('Book issue record not found!'); window.location.href = 'view_issued_book.php';</script>";
    }
} else {
    echo "<script>alert('Invalid request. Missing book number or USN.'); window.location.href = 'view_issued_book.php';</script>";
}
?>
