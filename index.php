<?php
    session_start();
    include('db_config.php');
?>
<!DOCTYPE html>
<html>
<head>
    <title>MITE Granthalaya</title>
    <meta charset="utf-8" name="viewport" content="width=device-width,intial-scale=1">
    <link rel="stylesheet" type="text/css" href="bootstrap-4.4.1/css/bootstrap.min.css">
      <script type="text/javascript" src="bootstrap-4.4.1/js/juqery_latest.js"></script>
      <script type="text/javascript" src="bootstrap-4.4.1/js/bootstrap.min.js"></script>
    <link rel="icon" type="image/png" href="logo.png">
</head>
<style type="text/css">
    #main_content{
        background: rgba(245, 245, 245, 0.9);
        padding: 50px;
    }
    #side_bar{
        background: rgba(245, 245, 245, 0.9);
        padding: 50px;
    }
    body{
      background: rgba(245, 245, 245, 0.4);
      background-image: url("https://img.freepik.com/free-photo/abundant-collection-antique-books-wooden-shelves-generated-by-ai_188544-29660.jpg?size=626&amp;ext=jpg&amp;ga=GA1.1.1546980028.1704240000&amp;semt=sph");
   }
</style>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container-fluid">
            <div class="navbar-header">
                <a class="navbar-brand" href="index.php">
			<img src="logo.png" alt="Logo" style="width:30px; height:30px; margin-right:10px;"> MITE Granthalaya</a>
            </div>
            <ul class="nav navbar-nav navbar-right">
                <li class="nav-item">
                  <a class="nav-link" href="index.php">User Login</a>
                </li>
              <li class="nav-item">
                <a class="nav-link" href="admin/indexad.php">Admin Login</a>
              </li>
              <li class="nav-item">
                <a class="nav-link" href="signup.php"></span>Signup</a>
              </li>
            </ul>
        </div>
    </nav>
    <div class="row">
        <div class="col-md-4" id="side_bar">
            <h5>Today's Quote</h5>
            <h6>“There is more treasure in books than in all the pirate's loot on Treasure Island"</h6>
            <p>~ Walt Disney</p>
            <h5>Library Timing</h5>
            <ul>
                <li>Opening: 9:00 AM</li>
                <li>Closing: 12:00 PM</li>
            </ul>
            <h5>What We provide ?</h5>
            <ul>
                <li>AC Rooms</li>
                <li>Free Wi-fi</li>
                <li>Learning Environment</li>
                <li>Discussion Room</li>
                <li>Free Electricity</li>
            </ul>
        </div>
        <div class="col-md-8" id="main_content">
            <center><h3>User Login Form</h3></center>
            <form action="" method="post">
                <div class="form-group">
                    <label for="email">Email ID:</label>
                    <input type="text" name="email" class="form-control" required>
                </div>
                <div class="form-group">
                    <label for="password">Password:</label>
                    <input type="password" name="password" class="form-control" required>
                </div>
                <button type="submit" name="login" class="btn btn-primary">Login</button> |
                <a href="signup.php"> Signup now !!</a>    
            </form>
            <?php 
                if(isset($_POST['login'])){
                    $email = mysqli_real_escape_string($connection, trim($_POST['email']));
                    $password = trim($_POST['password']);
                    
                    $query = "SELECT * FROM users WHERE email = '$email' LIMIT 1";
                    $query_run = mysqli_query($connection, $query);
                    
                    if(!$query_run){
                        echo "<br><br><center><span class=\"alert-danger\">Database error. Please try again.</span></center>";
                    } else if(mysqli_num_rows($query_run) == 0){
                        echo "<br><br><center><span class=\"alert-danger\">Email not found !!</span></center>";
                    } else {
                        $row = mysqli_fetch_assoc($query_run);
                        if($row['password'] === $password){
                            $_SESSION['name'] =  $row['name'];
                            $_SESSION['email'] =  $row['email'];
                            $_SESSION['id'] =  $row['id'];
                            $_SESSION['usn'] =  $row['usn'];
                            header("Location: user_dashboard.php");
                            exit;
                        } else {
                            echo "<br><br><center><span class=\"alert-danger\">Wrong Password !!</span></center>";
                        }
                    }
                }
            ?>
	<div class="text-center mt-4">
            <img src="logo.png" alt="Larger Logo" style="width:150px; height:150px;">
        </div>
        </div>
    </div>
</body>
</html>