<?php
session_start();
include 'db.php';

$uid = $_SESSION['uid'];
$result = mysqli_query($conn,
"SELECT * FROM complaints WHERE user_id='$uid'");

while ($row = mysqli_fetch_assoc($result)) {
    echo "<b>Complaint:</b> ".$row['complaint']."<br>";
    echo "<b>Status:</b> ".$row['status']."<hr>";
}
?>
