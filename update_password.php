<?php
    session_start();
    require_once 'db_config.php';
    
    if(isset($_POST['current_password']) && isset($_POST['new_password'])){
        $email = mysqli_real_escape_string($connection, $_SESSION['email']);
        $current_password = trim($_POST['current_password']);
        $new_password = trim($_POST['new_password']);
        
        // Get current password from database
        $query = "SELECT password FROM users WHERE email = '$email' LIMIT 1";
        $query_run = mysqli_query($connection, $query);
        
        if($query_run && mysqli_num_rows($query_run) > 0) {
            $row = mysqli_fetch_assoc($query_run);
            
            // Check current password
            if($row['password'] === $current_password){
                $escaped_password = mysqli_real_escape_string($connection, $new_password);
                $update_query = "UPDATE users SET password = '$escaped_password' WHERE email = '$email'";
                $update_result = mysqli_query($connection, $update_query);
                
                if($update_result) {
                    ?>
                    <script type="text/javascript">
                        alert("Password updated successfully...");
                        window.location.href = "user_dashboard.php";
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
                    alert("Current password is incorrect...");
                    window.location.href = "change_password.php";
                </script>
                <?php
            }
        } else {
            ?>
            <script type="text/javascript">
                alert("User not found...");
                window.location.href = "change_password.php";
            </script>
            <?php
        }
    }
?>