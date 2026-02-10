<?php
include 'db.php';

if (isset($_POST['login'])) {
    $q = mysqli_query($conn,
    "SELECT * FROM admin WHERE username='$_POST[user]' AND password='$_POST[pass]'");
    if (mysqli_num_rows($q) > 0) {
        header("location:admin_dashboard.php");
    } else {
        echo "Invalid Admin Login";
    }
}
?>
<form method="post">
<input name="user" placeholder="Admin Username">
<input type="password" name="pass" placeholder="Password">
<button name="login">Login</button>
</form>
