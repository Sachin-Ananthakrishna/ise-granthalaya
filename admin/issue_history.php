<?php
session_start();
require("../db_config.php");

$query = "SELECT issue_history.*, users.name as student_name 
          FROM issue_history 
          LEFT JOIN users ON issue_history.student_usn = users.usn 
          ORDER BY issue_history.actual_return_date DESC";
?>
<!DOCTYPE html>
<html>
<head>
    <title>Issue History</title>
    <meta charset="utf-8" name="viewport" content="width=device-width, initial-scale=1">
    
    <link rel="stylesheet" type="text/css" href="../bootstrap-4.4.1/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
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
            <font style="color: white"><strong>Welcome: <?php echo $_SESSION['name']; ?></strong></font>
            <font style="color: white"><strong>Email: <?php echo $_SESSION['email']; ?></strong></font>
            
            <ul class="nav navbar-nav navbar-right">
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" id="profileDropdown" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                        My Profile
                    </a>
                    <div class="dropdown-menu" aria-labelledby="profileDropdown">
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
                <li class="nav-item"><a class="nav-link" href="view_issued_book.php">Issued Books</a></li>
                <li class="nav-item"><a class="nav-link active" href="issue_history.php">Issue History</a></li>
            </ul>
        </div>
    </nav><br>
    
    <center>
        <h4>Issue History</h4>
        <div class="mb-3">
            <a href="generate_issue_history_pdf.php" class="btn btn-primary" target="_blank">
                <i class="fa fa-download"></i> Download PDF Report
            </a>
        </div>
    </center>
    
    <div class="container-fluid">
        <table class="table table-bordered table-striped">
            <thead class="thead-dark">
                <tr>
                    <th>Book No</th>
                    <th>Book Name</th>
                    <th>Student Name</th>
                    <th>Student USN</th>
                    <th>Issue Date</th>
                    <th>Expected Return</th>
                    <th>Actual Return</th>
                    <th>Days Late</th>
                    <th>Remark</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $query_run = mysqli_query($connection, $query);
                if(mysqli_num_rows($query_run) > 0) {
                    while ($row = mysqli_fetch_assoc($query_run)) {
                        $issue_date = $row['issue_date'];
                        $expected_return = $row['return_date'];
                        $actual_return = $row['actual_return_date'];
                        
                        // Calculate days late
                        $days_late = 0;
                        if (strtotime($actual_return) > strtotime($expected_return)) {
                            $diff = (strtotime($actual_return) - strtotime($expected_return)) / (60 * 60 * 24);
                            $days_late = floor($diff);
                        }
                        
                        $late_class = $days_late > 0 ? "text-danger" : "text-success";
                ?>
                    <tr>
                        <td><?php echo htmlspecialchars($row['book_no']); ?></td>
                        <td><?php echo htmlspecialchars($row['book_name']); ?></td>
                        <td><?php echo htmlspecialchars($row['student_name'] ?? 'Unknown'); ?></td>
                        <td><?php echo htmlspecialchars($row['student_usn']); ?></td>
                        <td><?php echo htmlspecialchars($row['issue_date']); ?></td>
                        <td><?php echo htmlspecialchars($row['return_date']); ?></td>
                        <td><?php echo htmlspecialchars($row['actual_return_date']); ?></td>
                        <td class="<?php echo $late_class; ?>">
                            <?php echo $days_late > 0 ? $days_late . " days late" : "On time"; ?>
                        </td>
                        <td><?php echo htmlspecialchars($row['remark'] ?? 'No remarks'); ?></td>
                    </tr>
                <?php
                    }
                } else {
                    echo "<tr><td colspan='9' class='text-center'>No issue history found</td></tr>";
                }
                ?>    
            </tbody>
        </table>
    </div>

<script>
$(document).ready(function(){
    // Enable Bootstrap dropdown manually
    $('.dropdown-toggle').dropdown();
});
</script>
</body>
</html>
