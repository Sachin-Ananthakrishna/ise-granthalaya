<?php
    session_start();
    require("../db_config.php");
    
    if(isset($_POST['current_password']) && isset($_POST['new_password'])){
        $email = mysqli_real_escape_string($connection, $_SESSION['email']);
        $current_password = trim($_POST['current_password']);
        $new_password = trim($_POST['new_password']);
        
        $query = "SELECT password FROM admins WHERE email = '$email' LIMIT 1";
        $query_run = mysqli_query($connection,$query);
        $row = mysqli_fetch_assoc($query_run);
        
        // Check current password
        if($row['password'] === $current_password){
            $escaped_password = mysqli_real_escape_string($connection, $new_password);
            $update_query = "UPDATE admins SET password = '$escaped_password' WHERE email = '$email'";
            $result = mysqli_query($connection, $update_query);
            
            if($result) {
                ?>
                <script type="text/javascript">
                    alert("Password updated successfully...");
                    window.location.href = "admin_dashboard.php";
                </script>
                <?php
            } else {
                ?>
                <script type="text/javascript">
                    alert("Error updating password...");
                    window.location.href = "change_password.php";
                </script>
                <?php
            }
        } else {
            ?>
            <script type="text/javascript">
                alert("Wrong Admin Password...");
                window.location.href = "change_password.php";
            </script>
            <?php
        }
    }
?>