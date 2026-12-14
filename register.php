<?php
    session_start();
    include('db_config.php'); // Use centralized DB connection

    // Escape inputs to prevent SQL injection
    $name = mysqli_real_escape_string($connection, $_POST['name']);
    $email = mysqli_real_escape_string($connection, $_POST['email']);
    $password = mysqli_real_escape_string($connection, $_POST['password']);
    $mobile = mysqli_real_escape_string($connection, $_POST['mobile']);
    $usn = mysqli_real_escape_string($connection, $_POST['usn']);
    
    // Hash the password before storing
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    // Insert query with explicit column names
    $query = "INSERT INTO users (name, email, password, mobile, usn) 
              VALUES ('$name', '$email', '$hashed_password', '$mobile', '$usn')";

    $query_run = mysqli_query($connection, $query);
?>

<script type="text/javascript">
    alert("Registration successful...You may Login now !!");
    window.location.href = "index.php";
</script>
