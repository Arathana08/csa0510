<?php
include 'db.php';
mysqli_query($conn,
"UPDATE complaints SET status='Resolved' WHERE id=$_GET[id]");
header("location:admin_dashboard.php");
?>
