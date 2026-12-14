<?php
require("functions.php");
session_start();

# Connect to the database
require("../db_config.php");

# Function to check if a record exists and return its ID or create a new record
function getOrCreateId($connection, $table, $column, $value, $id_column) {
    $query = "SELECT $id_column FROM $table WHERE $column = '$value'";
    $result = mysqli_query($connection, $query);

    if ($row = mysqli_fetch_assoc($result)) {
        return $row[$id_column];
    } else {
        $insert_query = "INSERT INTO $table ($column) VALUES ('$value')";
        if (mysqli_query($connection, $insert_query)) {
            return mysqli_insert_id($connection);
        } else {
            die("Error inserting into $table: " . mysqli_error($connection));
        }
    }
}

# Handle form submission
if (isset($_POST['add_book'])) {
    $book_name = $_POST['book_name'];
    $author_name = $_POST['author_name'];
    $edition = $_POST['edition'];
    $book_no = $_POST['book_no'];
    $book_price = $_POST['book_price'];
    $publisher_name = $_POST['publisher_name'];
    $source_name = $_POST['source_name'];

    // Get or create author ID
    $author_id = getOrCreateId($connection, "authors", "author_name", $author_name, "author_id");

    // Get or create publisher ID
    $publisher_id = getOrCreateId($connection, "publishers", "publisher_name", $publisher_name, "publisher_id");

    // Get or create source ID (fixed table name)
    $source_id = getOrCreateId($connection, "source", "source_name", $source_name, "source_id");

    // Insert into books table
    $query = "INSERT INTO books (book_name, author_id, edition, book_no, book_price, publisher_id, source_id) 
              VALUES ('$book_name', $author_id, '$edition', '$book_no', $book_price, $publisher_id, $source_id)";

    if (mysqli_query($connection, $query)) {
        echo "<script>alert('Book added successfully!'); window.location.href='admin_dashboard.php';</script>";
    } else {
        die("Error inserting book: " . mysqli_error($connection));
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Add New Book</title>
    <meta charset="utf-8" name="viewport" content="width=device-width, initial-scale=1">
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

    <!-- Add New Book Section -->
    <div class="container mt-4">
        <h4 class="text-center">Add a New Book</h4><br>
        <div class="row">
            <div class="col-md-4"></div>
            <div class="col-md-4">
                <form action="" method="post">
                    <div class="form-group">
                        <label>Book Name:</label>
                        <input type="text" name="book_name" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label>Author Name:</label>
                        <input type="text" name="author_name" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label>Edition:</label>
                        <input type="text" name="edition" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label>Book Number:</label>
                        <input type="text" name="book_no" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label>Book Price:</label>
                        <input type="text" name="book_price" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label>Publisher Name:</label>
                        <input type="text" name="publisher_name" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label>Source Name:</label>
                        <input type="text" name="source_name" class="form-control" required>
                    </div>
                    <button type="submit" name="add_book" class="btn btn-primary">Add Book</button>
                </form>
                
                <hr>

                <!-- Import Books from Excel -->
                <h5 class="text-center">Import Books from Excel</h5>
                <form action="import_books.php" method="post" enctype="multipart/form-data">
                    <input type="file" name="excel_file" class="form-control" accept=".xls,.xlsx" required>
                    <br>
                    <button type="submit" name="import" class="btn btn-success">Import Excel</button>
                </form>
            </div>
            <div class="col-md-4"></div>
        </div>
    </div>
</body>
</html>