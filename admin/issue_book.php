<?php
session_start();
require("../db_config.php");
?>
<!DOCTYPE html>
<html>

<head>
    <title>Issue Book</title>
    <meta charset="utf-8" name="viewport" content="width=device-width,initial-scale=1">
    <link rel="stylesheet" type="text/css" href="../bootstrap-4.4.1/css/bootstrap.min.css">
    <script type="text/javascript" src="../bootstrap-4.4.1/js/juqery_latest.js"></script>
    <script type="text/javascript" src="../bootstrap-4.4.1/js/bootstrap.min.js"></script>
    <link rel="icon" type="image/png" href="logo.png">
</head>

<body>
    <!-- Navigation Bar -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container-fluid">
            <a class="navbar-brand" href="admin_dashboard.php">
                <img src="logo.png" alt="Logo" style="width:30px; height:30px; margin-right:10px;"> MITE Granthalaya
            </a>
            <span style="color: white;"><strong>Welcome: <?php echo $_SESSION['name']; ?></strong></span>
            <span style="color: white;"><strong>Email: <?php echo $_SESSION['email']; ?></strong></span>
            <ul class="nav navbar-nav navbar-right">
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" data-toggle="dropdown">My Profile</a>
                    <div class="dropdown-menu">
                        <a class="dropdown-item" href="view_profile.php">View Profile</a>
                        <div class="dropdown-divider"></div>
                        <a class="dropdown-item" href="edit_profile.php">Edit Profile</a>
                        <div class="dropdown-divider"></div>
                        <a class="dropdown-item" href="change_password.php">Change Password</a>
                    </div>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="../logout.php">Logout</a>
                </li>
            </ul>
        </div>
    </nav><br>

    <!-- Secondary Navbar -->
    <nav class="navbar navbar-expand-lg navbar-light" style="background-color: #e3f2fd;">
        <div class="container-fluid">
            <ul class="nav navbar-nav navbar-center">
                <li class="nav-item"><a class="nav-link" href="admin_dashboard.php">Dashboard</a></li>
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" data-toggle="dropdown">Books</a>
                    <div class="dropdown-menu">
                        <a class="dropdown-item" href="add_book.php">Add New Book</a>
                        <div class="dropdown-divider"></div>
                        <a class="dropdown-item" href="manage_book.php">Manage Books</a>
                    </div>
                </li>
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" data-toggle="dropdown">Authors</a>
                    <div class="dropdown-menu">
                        <a class="dropdown-item" href="add_author.php">Add New Author</a>
                        <div class="dropdown-divider"></div>
                        <a class="dropdown-item" href="manage_author.php">Manage Author</a>
                    </div>
                </li>
                <li class="nav-item"><a class="nav-link" href="issue_book.php">Issue Book</a></li>
            </ul>
        </div>
    </nav><br>

    <center>
        <h4>Issue Book</h4><br>
    </center>

    <div class="row">
        <div class="col-md-4"></div>
        <div class="col-md-4">
            <form action="" method="post">
                <!-- Book Number First -->
                <div class="form-group">
                    <label for="book_no">Book Number:</label>
                    <select class="form-control" name="book_no" id="book_no" required>
                        <option value="">-Select Book Number-</option>
                        <?php
                        $query = "SELECT book_no FROM books";
                        $query_run = mysqli_query($connection, $query);
                        while ($row = mysqli_fetch_assoc($query_run)) {
                            echo "<option value='{$row['book_no']}'>{$row['book_no']}</option>";
                        }
                        ?>
                    </select>
                </div>

                <!-- Book Name (auto-fill) -->
                <div class="form-group">
                    <label for="book_name">Book Name:</label>
                    <input type="text" name="book_name" id="book_name" class="form-control" readonly required>
                </div>

                <!-- Edition (auto-fill) -->
                <div class="form-group">
                    <label for="edition">Edition:</label>
                    <input type="text" name="edition" id="edition" class="form-control" readonly required>
                </div>

                <!-- Student USN -->
                <div class="form-group">
                    <label for="usn">Student USN:</label>
                    <select class="form-control" name="usn" required>
                        <option value="">-Select USN-</option>
                        <?php
                        $query = "SELECT usn FROM users";
                        $query_run = mysqli_query($connection, $query);
                        while ($row = mysqli_fetch_assoc($query_run)) {
                            echo "<option>{$row['usn']}</option>";
                        }
                        ?>
                    </select>
                </div>

                <!-- Issue Date -->
                <div class="form-group">
                    <label for="issue_date">Issue Date:</label>
                    <input type="text" name="issue_date" class="form-control" value="<?php echo date('d-m-Y'); ?>"
                        readonly>
                </div>

                <!-- Return Date -->
                <div class="form-group">
                    <label for="return_date">Return Date:</label>
                    <input type="text" name="return_date" class="form-control" value="<?php
                    $issue_date = date('Y-m-d');
                    $return_date = date('Y-m-d', strtotime($issue_date . ' + 7 days'));
                    echo date('d-m-Y', strtotime($return_date));
                    ?>" readonly>
                </div>

                <button type="submit" name="issue_book" class="btn btn-primary">Issue Book</button>
            </form>
        </div>
        <div class="col-md-4"></div>
    </div>
    <script>
$(document).ready(function(){
    $('#book_no').change(function(){
        var book_no = $(this).val();
        if (book_no !== '') {
            $.ajax({
                url: "get_book_details.php",
                method: "POST",
                data: {book_no: book_no},
                dataType: "json",
                success: function(data) {
                    $('#book_name').val(data.book_name);
                    $('#edition').val(data.edition);
                },
                error: function() {
                    alert('Error fetching book details.');
                }
            });
        } else {
            $('#book_name').val('');
            $('#edition').val('');
        }
    });
});
</script>
</body>

</html>

<?php
if (isset($_POST['issue_book'])) {

    // Get form data
    $book_no = mysqli_real_escape_string($connection, $_POST['book_no']);
    $book_name = mysqli_real_escape_string($connection, $_POST['book_name']);
    $edition = mysqli_real_escape_string($connection, $_POST['edition']);
    $usn = mysqli_real_escape_string($connection, $_POST['usn']);
    $issue_date = date('Y-m-d');
    $return_date = date('Y-m-d', strtotime($issue_date . ' + 7 days'));

    // Validate if book details exist in the books table (match by book_no and book_name)
    $book_check_query = "SELECT * FROM books WHERE book_no = '$book_no' AND book_name = '$book_name' LIMIT 1";
    $book_check_result = mysqli_query($connection, $book_check_query);

    if (mysqli_num_rows($book_check_result) == 0) {
        echo "<script>alert('Error: Incorrect book details! Please check book name and book number.');</script>";
        exit();
    }

    // Check if the book is already issued to any student
    $check_query = "SELECT * FROM issued_books WHERE book_no = '$book_no' AND status = 1";
    $check_query_run = mysqli_query($connection, $check_query);

    if (mysqli_num_rows($check_query_run) > 0) {
        echo "<script>alert('This book has already been issued and is not available!');</script>";
    } else {
        // Get author details from books table
        $author_query = "SELECT author_id, authors.author_name FROM books 
                        LEFT JOIN authors ON books.author_id = authors.author_id 
                        WHERE books.book_no = '$book_no' LIMIT 1";
        $author_result = mysqli_query($connection, $author_query);
        $author_row = mysqli_fetch_assoc($author_result);
        
        $author_id = $author_row['author_id'];
        $book_author = $author_row['author_name'];
        
        // Insert into issued_books with complete data
        $query = "INSERT INTO issued_books (book_no, book_name, author_id, book_author, status, student_usn, issue_date, return_date) 
                  VALUES ('$book_no', '$book_name', '$author_id', '$book_author', 1, '$usn', '$issue_date', '$return_date')";
        $query_run = mysqli_query($connection, $query);        if ($query_run) {
            echo "<script>alert('Book issued successfully!'); window.location.href = 'admin_dashboard.php';</script>";
        } else {
            echo "<script>alert('Error issuing book: " . mysqli_error($connection) . "');</script>";
        }
    }

    mysqli_close($connection);
}
?>