<?php
session_start();
include 'db.php';

if (isset($_POST['login'])) {
    $q = mysqli_query($conn,
    "SELECT * FROM users WHERE email='$_POST[email]' AND password='$_POST[password]'");

    if (mysqli_num_rows($q) > 0) {
        $row = mysqli_fetch_assoc($q);
        $_SESSION['uid'] = $row['id'];
        header("location:dashboard.php");
    } else {
        echo "Invalid Login";
    }
}
?>
<html>
<head><link rel="stylesheet" href="style.css"></head>
<body>
<div class="container">
<h3>User Login</h3>
<form method="post">
<input name="email" placeholder="Email">
<input type="password" name="password" placeholder="Password">
<button name="login">Login</button>
</form>
</div>
</body>
</html>
