<?php
    session_start();
    # Connect to the database
    include 'db_config.php';

    $query = "SELECT issued_books.book_name, books.edition, issued_books.book_no, issued_books.issue_date, issued_books.return_date 
              FROM issued_books 
              LEFT JOIN books ON issued_books.book_no = books.book_no
              WHERE issued_books.student_usn = '$_SESSION[usn]' AND issued_books.status = 1";
?>
<!DOCTYPE html>
<html>
<head>
    <title>Issued Books</title>
    <meta charset="utf-8" name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" type="text/css" href="bootstrap-4.4.1/css/bootstrap.min.css">
    <script type="text/javascript" src="bootstrap-4.4.1/js/juqery_latest.js"></script>
    <script type="text/javascript" src="bootstrap-4.4.1/js/bootstrap.min.js"></script>
    <link rel="icon" type="image/png" href="logo.png">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container-fluid">
            <div class="navbar-header">
                <a class="navbar-brand" href="user_dashboard.php">
                    <img src="logo.png" alt="Logo" style="width:30px; height:30px; margin-right:10px;"> MITE Granthalaya
                </a>
            </div>
            <font style="color: white"><strong>Welcome: <?php echo $_SESSION['name']; ?></strong></font>
            <font style="color: white"><strong>Email: <?php echo $_SESSION['email']; ?></strong></font>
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
                    <a class="nav-link" href="logout.php">Logout</a>
                </li>
            </ul>
        </div>
    </nav><br>
    
    <span><marquee>MITE Granthalaya. Library opens at 8:00 AM and closes at 8:00 PM</marquee></span><br><br>
    
    <center><h4>Issued Book's Detail</h4><br></center>
    
    <div class="row">
        <div class="col-md-2"></div>
        <div class="col-md-8">
            <form>
                <table class="table-bordered" width="900px" style="text-align: center">
                    <tr>
                        <th>Name</th>
                        <th>Edition</th>
                        <th>Number</th>
                        <th>Issue Date</th>
                        <th>Return Date</th>
                        <th>Fine (₹)</th>
                    </tr>

                    <?php
                        $query_run = mysqli_query($connection, $query);
                        while ($row = mysqli_fetch_assoc($query_run)) {
                            $today = date("d-m-Y"); // Format today’s date to match return_date
                            $return_date = $row['return_date']; // Already in "d-m-Y" format
                            $fine = 0;

                            // Calculate fine if return date has passed
                            if (strtotime($return_date) < strtotime($today)) {
                                $diff = (strtotime($today) - strtotime($return_date)) / (60 * 60 * 24);
                                $fine = $diff * 2; // ₹2 per day
                            }
                    ?>
                        <tr>
                            <td><?php echo $row['book_name']; ?></td>
                            <td><?php echo $row['edition']; ?></td>
                            <td><?php echo $row['book_no']; ?></td>
                            <td><?php echo $row['issue_date']; ?></td>
                            <td><?php echo $row['return_date']; ?></td>
                            <td>₹<?php echo $fine; ?></td>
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
