<?php
    require("../db_config.php");
    $query = "delete from category where cat_id = " . intval($_GET['cid']);
    $query_run = mysqli_query($connection,$query);
?>
<script type="text/javascript">
    alert("Category Deleted successfully...");
    window.location.href = "manage_cat.php";
</script>