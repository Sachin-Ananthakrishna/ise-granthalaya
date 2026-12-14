<?php
session_start();
require("../db_config.php");

$search_keyword = "";
if (isset($_POST['search'])) {
    $search_keyword = $_POST['search_keyword'];
}

# Fetch books with author, publisher, source, and edition details
$query = "SELECT books.book_name, books.book_no, books.book_price, books.edition, 
                 authors.author_name, publishers.publisher_name, source.source_name
          FROM books
          LEFT JOIN authors ON books.author_id = authors.author_id
          LEFT JOIN publishers ON books.publisher_id = publishers.publisher_id
          LEFT JOIN source ON books.source_id = source.source_id";

if (!empty($search_keyword)) {
    $query .= " WHERE books.book_name LIKE '%$search_keyword%' 
                OR authors.author_name LIKE '%$search_keyword%' 
                OR publishers.publisher_name LIKE '%$search_keyword%' 
                OR source.source_name LIKE '%$search_keyword%' 
                OR books.edition LIKE '%$search_keyword%' 
                OR books.book_no LIKE '%$search_keyword%'";
}

$query_run = mysqli_query($connection, $query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>All Reg Books</title>
    <meta charset="utf-8" name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" type="text/css" href="../bootstrap-4.4.1/css/bootstrap.min.css">
    <script type="text/javascript" src="../bootstrap-4.4.1/js/jquery_latest.js"></script>
    <script type="text/javascript" src="../bootstrap-4.4.1/js/bootstrap.min.js"></script>
    <link rel="icon" type="image/png" href="logo.png">
    <style>
        .search-bar {
            width: 500px;
            margin-bottom: 20px;
        }
        table {
            font-size: 18px;
        }
        th, td {
            padding: 10px;
        }
    </style>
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
                    <a class="nav-link dropdown-toggle" data-toggle="dropdown">My Profile </a>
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
    
    <center>
        <h4>Registered Book's Detail</h4><br>
        <div style="position: absolute; top: 100px; right: 50px;">
            <a href="generate_pdf.php" class="btn btn-danger">Download PDF</a>
        </div>
        <form method="POST" action="">
            <input type="text" name="search_keyword" placeholder="Search by book name, author, publisher, source, edition, or book number" 
                   value="<?php echo $search_keyword; ?>" class="form-control search-bar">
            <button type="submit" name="search" class="btn btn-primary">Search</button>
        </form><br>
    </center>
    
    <div class="row">
        <div class="col-md-2"></div>
        <div class="col-md-8">
            <form>
                <table class="table table-bordered" width="100%" style="text-align: center">
                    <tr>
                        <th>Book No</th>
                        <th>Name</th>
                        <th>Author</th>
                        <th>Publisher</th>
                        <th>Source</th>
                        <th>Edition</th>
                        <th>Price</th>                        
                    </tr>
                
                    <?php
                    while ($row = mysqli_fetch_assoc($query_run)) {
                        ?>
                        <tr>
                            <td><?php echo $row['book_no']; ?></td>
                            <td><?php echo $row['book_name']; ?></td>
                            <td><?php echo $row['author_name']; ?></td>
                            <td><?php echo $row['publisher_name']; ?></td>
                            <td><?php echo $row['source_name']; ?></td>
                            <td><?php echo $row['edition']; ?></td>
                            <td><?php echo $row['book_price']; ?></td>
                        </tr>
                        <?php
                    }
                    ?>    
                </table>
            </form>
        </div>
        <div class="col-md-2"></div>
    </div>
</body>
</html>