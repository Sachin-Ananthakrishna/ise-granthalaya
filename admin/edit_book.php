<?php
session_start();
# Connect to database
require("../db_config.php");

# Fetch book details
$book_name = "";
$book_no = "";
$author_id = "";
$edition = "";
$book_price = "";
$publisher_id = "";
$source_id = "";

if (isset($_GET['bn'])) {
    $book_no = mysqli_real_escape_string($connection, $_GET['bn']);
    $query = "SELECT * FROM books WHERE book_no = '$book_no'";
    $query_run = mysqli_query($connection, $query);

    if ($row = mysqli_fetch_assoc($query_run)) {
        $book_name = $row['book_name'];
        $author_id = $row['author_id'];
        $edition = $row['edition'];
        $book_price = $row['book_price'];
        $publisher_id = $row['publisher_id'];
        $source_id = $row['source_id'];
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>
    <meta charset="utf-8" name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" type="text/css" href="../bootstrap-4.4.1/css/bootstrap.min.css">
    <script type="text/javascript" src="../bootstrap-4.4.1/js/juqery_latest.js"></script>
    <script type="text/javascript" src="../bootstrap-4.4.1/js/bootstrap.min.js"></script>
    <link rel="icon" type="image/png" href="logo.png">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container-fluid">
            <div class="navbar-header">
                <a class="navbar-brand" href="admin_dashboard.php">
                    <img src="logo.png" alt="Logo" style="width:30px; height:30px; margin-right:10px;"> MITE Granthalaya
                </a>
            </div>
            <font style="color: white"><span><strong>Welcome: <?php echo $_SESSION['name']; ?></strong></span></font>
            <font style="color: white"><span><strong>Email: <?php echo $_SESSION['email']; ?></strong></span></font>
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

    <center><h4>Edit Book</h4><br></center>
    <div class="row">
        <div class="col-md-4"></div>
        <div class="col-md-4">
            <form action="" method="post">
                <div class="form-group">
                    <label>Book Number:</label>
                    <input type="text" name="book_no" value="<?php echo $book_no; ?>" class="form-control" disabled required>
                </div>
                <div class="form-group">
                    <label>Book Name:</label>
                    <input type="text" name="book_name" value="<?php echo $book_name; ?>" class="form-control" required>
                </div>
                <div class="form-group">
                    <label>Author ID:</label>
                    <input type="text" name="author_id" value="<?php echo $author_id; ?>" class="form-control" required>
                </div>
                <div class="form-group">
                    <label>Edition:</label>
                    <input type="text" name="edition" value="<?php echo $edition; ?>" class="form-control" required>
                </div>
                <div class="form-group">
                    <label>Publisher ID:</label>
                    <input type="text" name="publisher_id" value="<?php echo $publisher_id; ?>" class="form-control" required>
                </div>
                <div class="form-group">
                    <label>Source ID:</label>
                    <input type="text" name="source_id" value="<?php echo $source_id; ?>" class="form-control" required>
                </div>
                <div class="form-group">
                    <label>Book Price:</label>
                    <input type="text" name="book_price" value="<?php echo $book_price; ?>" class="form-control" required>
                </div>
                <button type="submit" name="update" class="btn btn-primary">Update Book</button>
            </form>
        </div>
        <div class="col-md-4"></div>
    </div>
</body>
</html>

<?php
if (isset($_POST['update'])) {
    $book_name = mysqli_real_escape_string($connection, $_POST['book_name']);
    $author_id = mysqli_real_escape_string($connection, $_POST['author_id']);
    $edition = mysqli_real_escape_string($connection, $_POST['edition']);
    $publisher_id = mysqli_real_escape_string($connection, $_POST['publisher_id']);
    $source_id = mysqli_real_escape_string($connection, $_POST['source_id']);
    $book_price = mysqli_real_escape_string($connection, $_POST['book_price']);

    $query = "UPDATE books SET 
                book_name = '$book_name',
                author_id = '$author_id',
                edition = '$edition',
                book_price = '$book_price',
                publisher_id = '$publisher_id',
                source_id = '$source_id'
              WHERE book_no = '$book_no'";

    if (mysqli_query($connection, $query)) {
        echo "<script>alert('Book details updated successfully!'); window.location.href='manage_book.php';</script>";
    } else {
        echo "<script>alert('Error updating book details: " . mysqli_error($connection) . "');</script>";
    }
}
?>
