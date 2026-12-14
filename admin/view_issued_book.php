<?php
session_start();
require("../db_config.php");

$query = "SELECT issued_books.book_name, books.edition, issued_books.book_no, issued_books.student_usn, 
           issued_books.issue_date, issued_books.return_date, users.name, users.usn 
       FROM issued_books 
       LEFT JOIN users ON issued_books.student_usn = users.usn 
       LEFT JOIN books ON issued_books.book_no = books.book_no
       WHERE issued_books.status = 1";
?>
<!DOCTYPE html>
<html>
<head>
    <title>Issued Books</title>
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
                <li class="nav-item"><a class="nav-link active" href="view_issued_book.php">Issued Books</a></li>
                <li class="nav-item"><a class="nav-link" href="issue_history.php">Issue History</a></li>
            </ul>
        </div>
    </nav><br>
    
    <center><h4>Issued Book's Detail</h4><br></center>
    
    <div class="container">
        <table class="table table-bordered" style="width: 1200px; text-align: center; margin-left: -50px;">
            <tr>
                <th>Name</th>
                <th>Edition</th>
                <th>Number</th>
                <th>Student Name</th>
                <th>Student USN</th>
                <th>Issue Date</th>
                <th>Return Date</th>
                <th>Fine (₹)</th>
                <th>Paid</th>
                <th>Action</th>
            </tr>

            <?php
            $query_run = mysqli_query($connection, $query);
            while ($row = mysqli_fetch_assoc($query_run)) {
                $today = date("d-m-Y");
                $return_date = $row['return_date'];
                $fine = 0;

                if (strtotime($return_date) < strtotime($today)) {
                    $diff = (strtotime($today) - strtotime($return_date)) / (60 * 60 * 24);
                    $fine = $diff * 2; // ₹2 per day
                }

                // Sanitize book_no to create a valid button ID
                $book_no_safe = preg_replace('/[^a-zA-Z0-9]/', '_', $row['book_no']);
                $return_button_id = "return_btn_" . $book_no_safe;
            ?>
                <tr>
                    <td><?php echo htmlspecialchars($row['book_name']); ?></td>
                    <td><?php echo htmlspecialchars($row['edition']); ?></td>
                    <td><?php echo htmlspecialchars($row['book_no']); ?></td>
                    <td><?php echo htmlspecialchars($row['name']); ?></td>
                    <td><?php echo htmlspecialchars($row['usn']); ?></td>
                    <td><?php echo htmlspecialchars($row['issue_date']); ?></td>
                    <td><?php echo htmlspecialchars($row['return_date']); ?></td>
                    <td>₹<?php echo $fine; ?></td>
                    <td>
                        <input type="checkbox" class="fine-checkbox" data-button="<?php echo $return_button_id; ?>">
                    </td>
                    <td>
                        <button class="btn btn-danger btn-sm return-btn" 
                                id="<?php echo $return_button_id; ?>"
                                onclick="returnBook('<?php echo htmlspecialchars($row['book_no']); ?>', '<?php echo htmlspecialchars($row['usn']); ?>', '<?php echo htmlspecialchars($row['book_name']); ?>')"
                                style="pointer-events: none; opacity: 0.5;">
                           Return Book
                        </button>
                    </td>
                </tr>
            <?php
            }
            ?>    
        </table>
    </div>

<script>
$(document).ready(function(){
    $(".fine-checkbox").on("change", function(){
        var buttonId = $(this).data("button").trim();
        if ($(this).prop("checked")) {
            $("#" + buttonId).css({"pointer-events": "auto", "opacity": "1"});
        } else {
            $("#" + buttonId).css({"pointer-events": "none", "opacity": "0.5"});
        }
    });

    // Enable Bootstrap dropdown manually
    $('.dropdown-toggle').dropdown();
});

function returnBook(bookNo, usn, bookName) {
    var remark = prompt("Enter remarks for returning '" + bookName + "' (Optional):", "");
    
    // If user clicked Cancel, don't proceed
    if (remark === null) {
        return;
    }
    
    // If user clicked OK (remark can be empty string)
    if (confirm("Are you sure you want to return this book?")) {
        // Create a form and submit it
        var form = document.createElement('form');
        form.method = 'POST';
        form.action = 'return_book.php';
        
        var bookNoInput = document.createElement('input');
        bookNoInput.type = 'hidden';
        bookNoInput.name = 'book_no';
        bookNoInput.value = bookNo;
        form.appendChild(bookNoInput);
        
        var usnInput = document.createElement('input');
        usnInput.type = 'hidden';
        usnInput.name = 'usn';
        usnInput.value = usn;
        form.appendChild(usnInput);
        
        var remarkInput = document.createElement('input');
        remarkInput.type = 'hidden';
        remarkInput.name = 'remark';
        remarkInput.value = remark;
        form.appendChild(remarkInput);
        
        document.body.appendChild(form);
        form.submit();
    }
}
</script>
</body>
</html>
