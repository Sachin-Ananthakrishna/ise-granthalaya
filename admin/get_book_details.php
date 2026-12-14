<?php
require("../db_config.php");

if (isset($_POST['book_no'])) {
    $book_no = mysqli_real_escape_string($connection, $_POST['book_no']);
    $query = "SELECT book_name, edition FROM books WHERE book_no = '$book_no' LIMIT 1";
    $result = mysqli_query($connection, $query);
    
    if ($row = mysqli_fetch_assoc($result)) {
        echo json_encode([
            'book_name' => $row['book_name'],
            'edition' => $row['edition']
        ]);
    } else {
        echo json_encode(['book_name' => '', 'edition' => '']);
    }
}
?>
