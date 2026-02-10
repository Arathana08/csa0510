<?php
session_start();
include 'db.php';

if (isset($_POST['submit'])) {
    $uid = $_SESSION['uid'];
    mysqli_query($conn,
    "INSERT INTO complaints (user_id,complaint)
     VALUES ('$uid','$_POST[complaint]')");
    echo "Complaint Submitted";
}
?>
<html>
<head><link rel="stylesheet" href="style.css"></head>
<body>
<div class="container">
<h3>Register Complaint</h3>
<form method="post">
<textarea name="complaint" placeholder="Enter your complaint"></textarea>
<button name="submit">Submit</button>
</form>
</div>
</body>
</html>
