<?php
    require("../db_config.php");

    $query = "DELETE FROM authors WHERE author_id = " . intval($_GET['aid']);
    $query_run = mysqli_query($connection, $query);
?>

<script type="text/javascript">
    alert("Author deleted successfully...");
    window.location.href = "manage_author.php";
</script>
