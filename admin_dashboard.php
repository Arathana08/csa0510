<?php
include 'db.php';

$result = mysqli_query($conn,"SELECT * FROM complaints");

while ($row = mysqli_fetch_assoc($result)) {
    echo "<b>".$row['complaint']."</b><br>";
    echo "Status: ".$row['status']." ";
    echo "<a href='update_status.php?id=".$row['id']."'>Resolve</a><hr>";
}
?>
