<?php
require("functions.php");
session_start();

# Connect to the database
require("../db_config.php");

# Fetch Admin Data
$name = $email = $mobile = "";
if (isset($_SESSION['email'])) {
    $query = "SELECT * FROM admins WHERE email = '{$_SESSION['email']}'";
    $query_run = mysqli_query($connection, $query);
    if ($row = mysqli_fetch_assoc($query_run)) {
        $name = $row['name'];
        $email = $row['email'];
        $mobile = $row['mobile'];
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Manage Books</title>
    <meta charset="utf-8" name="viewport" content="width=device-width,initial-scale=1">
    <link rel="stylesheet" type="text/css" href="../bootstrap-4.4.1/css/bootstrap.min.css">
    <script type="text/javascript" src="../bootstrap-4.4.1/js/juqery_latest.js"></script>
    <script type="text/javascript" src="../bootstrap-4.4.1/js/bootstrap.min.js"></script>
    <link rel="icon" type="image/png" href="logo.png">
    <script type="text/javascript">
        function alertMsg(){
            alert("Book added successfully...");
            window.location.href = "admin_dashboard.php";
        }
    </script>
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


    <!-- Manage Books Section -->
    <div class="container">
        <h4 class="text-center">Manage Books</h4><br>
        <div class="row">
            <div class="col-md-12">
                <table class="table table-bordered table-hover">
                    <thead class="thead-dark">
                        <tr>
                            <th>Book Name</th>
                            <th>Author</th>
                            <th>Edition</th>
                            <th>Publisher</th>
                            <th>Source</th>
                            <th>ISBN No.</th>
                            <th>Price</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                            # Fetch updated book data
                            $query = "SELECT 
                                        books.book_no, books.book_price, books.book_name, books.edition, 
                                        authors.author_name, publishers.publisher_name, source.source_name 
                                      FROM books
                                      LEFT JOIN authors ON books.author_id = authors.author_id
                                      LEFT JOIN publishers ON books.publisher_id = publishers.publisher_id
                                      LEFT JOIN source ON books.source_id = source.source_id";
                            $query_run = mysqli_query($connection, $query);
                            while ($row = mysqli_fetch_assoc($query_run)) {
                        ?>
                        <tr>
                            <td><?php echo $row['book_name']; ?></td>
                            <td><?php echo $row['author_name']; ?></td>
                            <td><?php echo $row['edition']; ?></td>
                            <td><?php echo $row['publisher_name']; ?></td>
                            <td><?php echo $row['source_name']; ?></td>
                            <td><?php echo $row['book_no']; ?></td>
                            <td><?php echo $row['book_price']; ?></td>
                            <td>
                                <a href="edit_book.php?bn=<?php echo $row['book_no']; ?>" class="btn btn-warning btn-sm">Edit</a>
                                <a href="delete_book.php?bn=<?php echo $row['book_no']; ?>" class="btn btn-danger btn-sm">Delete</a>
                            </td>
                        </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</body>
</html>