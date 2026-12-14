<?php
    require("../db_config.php");
    $query = "delete from books where book_no = '" . mysqli_real_escape_string($connection, $_GET['bn']) . "'";
    $query_run = mysqli_query($connection,$query);
?>
<script type="text/javascript">
    alert("Book Deleted successfully...");
    window.location.href = "manage_book.php";
</script>