<?php
include 'db.php';
if (isset($_POST['register'])) {
    mysqli_query($conn,
    "INSERT INTO users (name,email,password)
     VALUES ('$_POST[name]','$_POST[email]','$_POST[password]')");
    echo "Registered Successfully";
}
?>
<html>
<head><link rel="stylesheet" href="style.css"></head>
<body>
<div class="container">
<h3>User Registration</h3>
<form method="post">
<input name="name" placeholder="Name" required>
<input name="email" placeholder="Email" required>
<input type="password" name="password" placeholder="Password" required>
<button name="register">Register</button>
</form>
</div>
</body>
</html>
